<?php
/** Read-only regression checks using the installed WordPress stylesheet renderer. */
if ( PHP_SAPI !== 'cli' ) { http_response_code( 403 ); exit; }

define( 'DISABLE_WP_CRON', true );
$site = getenv( 'VOICEWEB_WC_SITE' ) ?: 'https://avanback.local';
$_SERVER['HTTP_HOST'] = parse_url( $site, PHP_URL_HOST );
$_SERVER['HTTPS'] = parse_url( $site, PHP_URL_SCHEME ) === 'https' ? 'on' : 'off';
$_SERVER['REQUEST_URI'] = '/';
require dirname( __DIR__, 4 ) . '/wp-load.php';
add_filter( 'pre_wp_mail', '__return_false' );
add_filter( 'pre_http_request', static fn() => new WP_Error( 'test_offline', 'External requests disabled.' ), PHP_INT_MAX );
wp();

$checks = array();
function voiceweb_launch_test_assert( $condition, string $message ): void {
	if ( ! $condition ) { throw new RuntimeException( $message ); }
	$GLOBALS['checks'][] = $message;
}

try {
	voiceweb_launch_test_assert( is_front_page(), 'The regression runs against the actual front page.' );
	$config = require get_template_directory() . '/config/fonts.php';
	$front = apply_filters( 'cn/font-config', $config );
	foreach ( $front['fa']['font_faces'] as $index => $face ) {
		voiceweb_launch_test_assert( $face['display'] === 'swap', 'Persian weight ' . $face['weight'] . ' swaps in on the first visit.' );
		voiceweb_launch_test_assert( is_file( get_theme_file_path( $face['path'] ) ), 'Persian weight ' . $face['weight'] . ' resolves to an existing font.' );
		$config['fa']['font_faces'][ $index ]['display'] = 'block';
	}
	$custom = apply_filters( 'cn/font-config', $config );
	voiceweb_launch_test_assert( count( array_filter( $custom['fa']['font_faces'], static fn( $face ) => $face['display'] === 'block' ) ) === 3, 'The optimizer preserves a custom configured font-display policy.' );
	$preloaded = array_column( array_filter( $front['fa']['font_faces'], static fn( $face ) => ! empty( $face['preload'] ) ), 'weight' );
	voiceweb_launch_test_assert( in_array( '400', $preloaded, true ) && in_array( '700', $preloaded, true ), 'Regular and Bold are both preloaded on the front page.' );
	voiceweb_launch_test_assert( empty( cn_font_settings( 'en' )['font_faces'] ), 'English does not load Persian font faces.' );
	ob_start(); cn_preload_fonts(); $preload = ob_get_clean();
	voiceweb_launch_test_assert( substr_count( $preload, 'as="font"' ) === 2 && substr_count( $preload, 'crossorigin' ) === 2, 'Both font preloads use anonymous CORS mode.' );

	$saved_styles = wp_styles();
	foreach ( array( 'rtl', 'ltr' ) as $direction ) {
		$GLOBALS['wp_styles'] = new WP_Styles();
		$styles = wp_styles();
		$styles->text_direction = $direction;
		wp_enqueue_style( 'admin-bar' );
		wp_register_style( 'voiceweb-test-rtl-addon', '/wp-includes/css/admin-bar.min.css' );
		wp_style_add_data( 'voiceweb-test-rtl-addon', 'rtl', true );
		wp_enqueue_style( 'voiceweb-test-rtl-addon' );
		wp_register_style( 'voiceweb-test-inline', get_template_directory_uri() . '/assets/css/pages/storefront-base.css' );
		wp_add_inline_style( 'voiceweb-test-inline', '.voiceweb-test{color:green}' );
		wp_enqueue_style( 'voiceweb-test-inline' );
		ob_start(); wp_print_styles(); $html = ob_get_clean();
		voiceweb_launch_test_assert( strpos( $html, 'admin-bar-inline-css' ) === false, $direction . ': the core toolbar stays under the WordPress renderer.' );
		voiceweb_launch_test_assert( ( strpos( $html, "id='admin-bar-rtl-css'" ) !== false ) === ( $direction === 'rtl' ), $direction . ': the toolbar selects the correct direction.' );
		voiceweb_launch_test_assert( ( strpos( $html, "id='admin-bar-css'" ) !== false ) === ( $direction === 'ltr' ), $direction . ': the RTL replacement omits the LTR toolbar.' );
		voiceweb_launch_test_assert( ( strpos( $html, "id='voiceweb-test-rtl-addon-rtl-css'" ) !== false ) === ( $direction === 'rtl' ) && strpos( $html, "id='voiceweb-test-rtl-addon-css'" ) !== false, $direction . ': additive RTL styles also retain core behavior.' );
		$base_position = strpos( $html, 'box-sizing:border-box' );
		$override_position = strpos( $html, '.voiceweb-test{color:green}' );
		voiceweb_launch_test_assert( strpos( $html, 'voiceweb-test-inline-inline-css' ) !== false && $base_position !== false && $override_position !== false && $override_position > $base_position, $direction . ': ordinary local CSS still inlines before its later overrides.' );
	}
	$GLOBALS['wp_styles'] = $saved_styles;

	echo wp_json_encode( array( 'pass' => true, 'checks' => $checks ), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ) . PHP_EOL;
} catch ( Throwable $error ) {
	fwrite( STDERR, $error->getMessage() . PHP_EOL );
	exit( 1 );
}
