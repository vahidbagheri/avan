# راهنمای اجرا، آزمون و ادامهٔ کار

[سند تحویل](./HANDOFF.fa.md) · [نمای کلی](./README.fa.md) ·
[ورود](./AUTH.fa.md) · [ووکامرس](./WOOCOMMERCE.fa.md) · [پرداخت](./PAYMENTS.fa.md)

## آزمون روش‌های ورود — ۲۲ نوامبر ۲۰۲۶

نسخهٔ Auth اکنون `1.2.1` است؛ نصب این مرحله در `C:/Users/123/Local Sites/avanback/app/public`
و MySQL آن روی پورت `10046` است. شمارهٔ پورت مثال‌های تاریخی پایین را به نصب دیگر تعمیم ندهید.
تنظیمات فعلی: پیامک، ایمیل و رمز فعال؛ گوگل بدون اعتبارنامه و غیرفعال است. WP Mail SMTP بارگذاری می‌شود.

از ریشهٔ وردپرس و به‌ترتیب اجرا کنید:

```powershell
php -d mysqli.default_port=10046 wp-content/plugins/voiceweb-auth/tests/regression.php
php -d mysqli.default_port=10046 wp-content/plugins/voiceweb-auth/tests/module-bootstrap.php
php -d mysqli.default_port=10046 wp-content/plugins/voiceweb-auth/tests/sms-gateways.php
php -d mysqli.default_port=10046 wp-content/plugins/voiceweb-auth/tests/login-methods.php
$env:VOICEWEB_MYSQL_PORT = '10046'
# در صورت نیاز مسیر بسته و مرورگر نصب‌شده را مشخص کنید:
# $env:VOICEWEB_PLAYWRIGHT_PATH = 'C:/path/to/node_modules/playwright'
# $env:VOICEWEB_BROWSER_EXECUTABLE = 'C:/path/to/chrome-headless-shell.exe'
node wp-content/plugins/voiceweb-auth/tests/login-methods-browser.cjs
$env:VOICEWEB_AUTH_SITE = 'https://avanback.local'
node wp-content/plugins/voiceweb-auth/tests/login-redirect-http.cjs
```

نتیجهٔ اجراشده: ۹۱ بررسی regression، بوت ماژول، ۳۲ بررسی SMS، ۸۱ بررسی ایمیل/گوگل/تنظیمات
و ۹ سناریوی مرورگر موفق؛ خطای JavaScript صفر. مرورگر از template و asset واقعی PHP در fixture
ایزوله استفاده می‌کند و اولویت، اعتبارسنجی، ورود ایمیلی، شروع OAuth، حالت فقط رمز، تأیید
صندوق برای گوگل، پنل و عرض‌های ۳۲۰/۳۹۰/۷۶۸/۱۴۴۰ را پوشش می‌دهد. بیرون‌زدگی مودال از viewport موبایل نیز رفع شد.

`login-redirect-http.cjs` فقط روی نصب محلی اجرا می‌شود و ۴ بررسی واقعی HTTP دارد: فرم مهمان
no-store، ورود ایمیلی و داشبورد در اولین GET، تشخیص کوکی در session و بازگشت گوگل با کوکی به داشبورد.
ارسال ایمیل و پاسخ token endpoint گوگل در یک محافظ MU موقت محدود به localhost و header تصادفی
شبیه‌سازی می‌شوند؛ محافظ و حساب‌های خودش در finally پاک می‌شوند. تنظیمات سرویس یا افزونهٔ امنیتی
ذخیره نمی‌شوند. این آزمون جای تست اتصال واقعی SMTP/Google را نمی‌گیرد.

ارسال ایمیل، SMS و HTTP گوگل در این تست‌ها شبیه‌سازی شده‌اند؛ Google/SMTP واقعی تأیید نشده‌اند.
کاربرهای موقت پاک و تنظیمات روش‌ها/اعتبارنامه‌های ذخیره‌شده حفظ می‌شوند. `tests/isolate.php`
فقط در پردازش CLI از lockout افزونهٔ امنیتی و ارسال واقعی جلوگیری می‌کند؛ فهرست فعال‌سازی
یا تنظیمات امنیتی نصب را تغییر نمی‌دهد. برای آزمون واقعی، OAuth Client/URI گوگل و SMTP مقصد
باید تکمیل شوند. راه‌اندازی و استثنای callback عمومی در [AUTH](./AUTH.fa.md) آمده است.

ابزار CUA این جلسه متصل نبود؛ تست تصویری فوق با Chromium نصب‌شده و Playwright محلی انجام شد.

## تحویل کاتالوگ آوان چرم — ۲۰ نوامبر ۲۰۲۶

### آماده‌سازی انتشار — ۲۱ نوامبر ۲۰۲۶

وضعیت جدید بر مثال‌های تاریخی پایین مقدم است: نشانی محلی اکنون `https://woo-charm-main.local` و `blog_public=1` است. ۵۹ محصول توضیحات اختصاصی و backup متن دارند؛ نوشته‌های قدیمی گردشگری noindex شده‌اند. کش فعال در یک MU-plugin مستقل قرار دارد و با تغییر نام همان فایل قطع می‌شود. راهنمای دقیق انتقال به **avancharm.ir / cPanel** و فرمان‌های بررسی/بازگشت در [LAUNCH.fa.md](LAUNCH.fa.md) و رفتار کش در [CACHE.fa.md](CACHE.fa.md) است. هنوز روی هاست عمومی انتشار انجام نشده است.

### تخفیف دلاری و تایم‌لاین — ۲۱ نوامبر ۲۰۲۶

جدول کاتالوگ ستون «تصویر» دارد و عکس کوچک هر محصول را کنار نامش نشان می‌دهد. تنوع‌ها عکس اختصاصی خودشان را دارند؛ در صورت نداشتن عکس، تصویر محصول اصلی و سپس تصویر پیش‌فرض ووکامرس نمایش داده می‌شود.

در **ووکامرس ← کاتالوگ و قیمت‌گذاری** کنار مبلغ پایه، «مبلغ با تخفیف (دلار)»، «شروع تخفیف» و «پایان تخفیف» برای محصول ساده و هر تنوع وجود دارد. مبلغ با تخفیف، قیمت نهایی دلاری است و باید کمتر از مبلغ پایه باشد. شروع خالی یعنی اعمال فوری؛ پایان خالی یعنی بدون پایان خودکار و بدون شمارش معکوس. با پاک‌کردن مبلغ با تخفیف، تخفیف و تاریخ‌های آن حذف می‌شوند. پاک‌کردن مبلغ پایه، قیمت‌ها و زمان‌بندی معمول پیش از فعال‌کردن قیمت دلاری را برمی‌گرداند.

تاریخ‌های ورودی **شمسی** و بر اساس منطقهٔ زمانی خود وردپرس‌اند؛ منطقهٔ زمانی بالای جدول نوشته شده است. با کلیک روی فیلد، تقویم شمسی همراه انتخاب ساعت، دقیقه و ثانیه باز می‌شود. ورود دستی مانند `1405/09/01 12:00:00` و ارقام فارسی نیز پشتیبانی می‌شود. پس از پایان بازه، تخفیف خودکار متوقف و قیمت پایه اعمال می‌شود؛ تغییر نرخ دلار تخفیف پایان‌یافته را دوباره آغاز نمی‌کند.

ستون **اولویت نمایش** ترتیب پیشنهادی `/shop/` و همهٔ دسته‌ها، برندها و آرشیوهای ویژگی محصول را مشخص می‌کند. عدد بزرگ‌تر زودتر می‌آید؛ مثلاً ۱۰ قبل از ۲. صفر یا فیلد خالی یعنی اولویت عادی. اولویت برای محصول اصلی ثبت می‌شود و تنوع‌ها تابع آن هستند. انتخاب مرتب‌سازی دیگری مانند «ارزان‌ترین» توسط مشتری همچنان همان انتخاب را اجرا می‌کند. فیلتر و «نمایش محصولات بیشتر» ترتیب اولویت را در سمت سرور حفظ می‌کنند.

تغییر نرخ دلار، مبلغ پایه و مبلغ با تخفیف را با هم تبدیل می‌کند و شروع/پایان را نگه می‌دارد. تخفیف منقضی با تغییر نرخ دوباره آغاز نمی‌شود. تایم‌لاین سبز، درصد و شمارش معکوس فقط برای تخفیف فعال دارای پایان واقعی روی کارت مشترک و صفحهٔ محصول نمایش داده می‌شوند. انتخاب تنوع، درصد و زمان همان تنوع را به‌روز می‌کند؛ تایم‌لاین کارت متغیر با عبارت «تخفیف یک مدل» به یک تنوع مشخص اشاره دارد.

روی نصب فعلی در مسیر `C:/Users/123/Local Sites/woo-charm-main/app/public`، پورت MySQL بررسی‌شده **10046** است؛ مقدار 10113 در فرمان‌های تاریخی پایین مربوط به نصب قبلی است. آزمون `tools/test-catalog-pricing.php` با این پورت ۴۰ بررسی موفق داشت و محصولات آزمایشی را پاک کرد. جزئیات نمایش و آزمون مرورگر در [طراحی فروشگاه](./COMMERCE-DESIGN.fa.md) است.

```powershell
php -d mysqli.default_port=10046 wp-content/themes/voiceweb/tools/test-catalog-pricing.php
```

کاتالوگ محلی ۵۹ محصول و ست دارد. هفت محصول نمونه در زباله‌دان وردپرس‌اند. در ۲۰ راهنمای مناسبت، چهار پیشنهاد از کاتالوگ جدید انتخاب شده و هفت دستهٔ فروشگاه توضیح، عکس و عنوان جست‌وجوی متناسب دارند. آدرس صفحات قدیمی حفظ شده است.

دستهٔ «جاکارتی چرم» چهار ورودی گلدوزی‌شده، رنگی با تزیین بافتی، تاشوی قرمز و زرشکی و قهوه‌ای بنددار را از عکس‌های خود کاتالوگ نشان می‌دهد. دو ست کیف پول و جاکارتی در دستهٔ «ست هدیه چرمی» قرار دارند. در `/shop/` دکمهٔ «نمایش محصولات بیشتر» محصولات مرحلهٔ بعد را با فیلترها و ترتیب جاری به انتهای فهرست اضافه می‌کند. پیوند همین دکمه با جاوااسکریپت غیرفعال، صفحهٔ بعد را باز می‌کند.

در **ووکامرس ← کاتالوگ و قیمت‌گذاری** نرخ یک دلار را به **تومان** وارد کنید. فیلد مبلغ دلاری هر محصول و هر تنوع در همان جدول قرار دارد. برای نمونه، ۵۰ دلار با نرخ فرضی ۱۰۰٬۰۰۰ تومان، ۵٬۰۰۰٬۰۰۰ تومان یا ۵۰٬۰۰۰٬۰۰۰ ریال می‌شود. ذخیرهٔ نرخ، قیمت محصولاتِ دارای مبلغ دلاری را در ووکامرس به‌روزرسانی می‌کند. با پاک‌کردن مبلغ دلاری، قیمت عادی قبلی محصول برمی‌گردد. برای فعال‌کردن خرید اینترنتی، روش سفارش محصول را در همان جدول به «خرید آنلاین» تغییر دهید. کاتالوگ تحویلی در حالت «تماس بگیرید» است.

عکس‌های محصول از بستهٔ `Leather-Shop-Upload.zip` آمده‌اند. افزونهٔ تبدیل رسانهٔ سایت نسخهٔ WebP آن‌ها را برای نمایش ساخته است. عکس‌های ترکیبی در کتابخانهٔ رسانه ذخیره شده‌اند و از عکس‌های دارای نمای مشخص جاکارتی در دستهٔ جاکارتی استفاده شده است. سه گروه در انتظار تطبیق عبارت‌اند از نماهای داخلی کیف پول صورتی، نمای داخلی کیف نظم‌دهندهٔ قرمز و دو نمای داخلی زرشکی/قرمز.

سه بنر با ImageGen و با ارجاع به عکس‌های کاتالوگ ساخته شده‌اند. پرامپت‌های زیر برای هر تصویر استفاده شدند.

- [بنر اصلی](../assets/images/avan-catalog-hero.webp) — Create a single 3:2 landscape editorial homepage banner photograph for a boutique leather shop. Use the supplied references as exact product references, particularly the cognac buckled shoulder bag and black chain bag, with the small blue embroidered wallet as a subtle accent. Keep silhouettes, stitching, buckles, colors and real textures faithful. Art direct a layered arrangement on low travertine blocks, with deep evergreen backdrop, warm side light, refined shadows, spare framing and generous breathing room on all four sides for responsive clipping. All products near the center with no overlap obscuring their key features. Image only, no lettering, graphic marks, extra props, or people.
- [بنر کیف پول](../assets/images/avan-catalog-wallets.webp) — Create one 3:2 landscape product editorial banner showing exactly these three embroidered wallets, preserving original colors, shapes, and individual flower and clasp details. Arrange on warm ivory plaster with soft daylight and delicate shadows, a refined boutique leather catalog aesthetic. Broad framing with generous space around all edges, no text, no extra products, no lettering or logos.
- [بنر ست هدیه](../assets/images/avan-catalog-sets.webp) — Create one 3:2 landscape editorial banner for selected leather gift sets. Feature the matched ivory floral set and burgundy wallet/cardholder shown in these original catalog references, preserving the visible product shapes, color, edges, closures and stitching. Arrange as one balanced display on muted clay and soft limestone under natural editorial lighting. Framed with room on all edges, no text, no extras or people.

برای انتقال، پایگاه‌دادهٔ فعلی و پوشهٔ `wp-content` را با هم منتقل کنید. عکس‌ها و بنرهای فعال در کتابخانهٔ رسانه‌اند و تنظیم صفحه‌ها در پایگاه‌داده ذخیره شده است. پس از تنظیم دامنهٔ مقصد، پیوندهای دائمی، تماس، رسانه‌ها و وضعیت ایندکس را در همان محیط بررسی کنید. نسخهٔ محلی با `blog_public=0` تحویل داده می‌شود.

ابزار واردکردن در اجرای عادی فقط گزارش می‌دهد. اجرای موفق ثبت می‌شود تا اجرای دوباره تغییرات بعدی مدیر را بازنویسی نکند.

```powershell
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/import-avan-catalog.php 'C:/Users/baghe/Downloads/Leather-Shop-Upload.zip'
```

فرمان‌ها و وضعیت جاری این سند با مرحلهٔ آوان چرم در **۱۶ اکتبر ۲۰۲۶ / ۲۰۲۶-۱۰-۱۶** به‌روز
شده‌اند. دستورها از ریشهٔ WordPress و در PowerShell اجرا می‌شوند. جدول محیط و نتایج دارای
تاریخ ۱۴ اکتبر، snapshot تاریخی‌اند و به‌عنوان نتیجهٔ جدید بازنویسی نشده‌اند. تست پیامک یا
پرداخت واقعی در مرحلهٔ برند/سئو دوباره انجام نشده است.

## وضعیت جاری آوان چرم — ۱۶ اکتبر ۲۰۲۶

| مورد | وضعیت فعلی |
|---|---|
| ریشهٔ WordPress | `C:/Users/baghe/Local Sites/woo-charm-main/app/public` |
| سایت محلی | `http://woo-charm-main.local` |
| PHP خط فرمان | `8.3.30`؛ نسخهٔ وب‌سرور ممکن است متفاوت باشد |
| پورت دیتابیس CLI | `10113`؛ در فرمان وابسته به DB از `-d mysqli.default_port=10113` استفاده کن |
| هویت عمومی / نام فنی | آوان چرم / `voiceweb` و `voiceweb-child` |
| تلفن عمومی تأییدشده | `09101719687`؛ راه تماس دیگری بدون تأیید وارد نشده است |
| نمایش محلی | `woocommerce_coming_soon=no`؛ محصولات و دسته‌ها برای بازبینی دیده می‌شوند |
| ایندکس محلی | `blog_public=0`؛ درخواست noindex محلی حفظ شده و دامنهٔ عمومی هنوز موضوع انتشار جداگانه است |
| محتوای سئو | هاب `/gifts/`، ۲۰ مناسبت، ۶ دستهٔ محصول با راهنمای خرید، درباره و تماس مستقل |
| مجله | `/blog/`، مقاله‌های `leather-journal` و زیرمجموعه‌ها با کوئری اصلی؛ آرشیو خود دسته انتقال ۳۰۱ دارد |
| نمونهٔ قدیمی | محصول «تست» در DB حفظ، از کاتالوگ مخفی، noindex و از sitemap بومی خارج است |

مرجع محتوا، مالکیت خروجی سئو، انتقال و شواهد نهایی:
[AVAN-CHARM.fa.md](./AVAN-CHARM.fa.md)، [GIFT-LANDINGS.fa.md](./GIFT-LANDINGS.fa.md) و
[SEO-ROADMAP.fa.md](./SEO-ROADMAP.fa.md). اطلاعات اتصال محرمانه، کلید سرویس، کارت و رمز در Doc قرار نمی‌گیرند.

## بایگانی وضعیت نصب پیشین — ۱۴ اکتبر ۲۰۲۶

جدول زیر برای حفظ سابقهٔ محیط قبلی است؛ مسیر، پورت، PHP و وضعیت Coming soon آن را برای
فرمان‌های جاری به کار نبر. در ۱۶ اکتبر نمایش محلی باز و تلفن عمومی تأیید شد؛ ردیف‌های جاری بالا مرجع‌اند.

| مورد | مقدار مشاهده‌شده |
|---|---|
| ریشه | `C:\Users\123\Local Sites\woo-theme-1405\app\public` |
| سایت | `http://woo-theme-1405.local` |
| WordPress | `7.1.3` |
| WooCommerce | `11.2.1` |
| PHP | `8.4.0`، Herd Lite |
| MySQL | `8.4.0`، پورت محلی `10046` |
| قالب والد / فعال | `voiceweb` / `voiceweb-child` |
| زبان / کشور پایه / پول | `fa_IR` / `IR` / `IRR` |
| HPOS | فعال |
| Wishlist بومی | فعال |
| Coming soon | `woocommerce_coming_soon=yes` و `woocommerce_store_pages_only=yes` |
| Auth | `1.1.0` فعال؛ مهر افراز تنظیم‌شده؛ کاوه‌نگار تنظیم‌نشده |
| OTP | اعتبار ۳۰۰ ثانیه، فاصلهٔ ارسال ۶۰ ثانیه |
| Payments | `1.0.0` فعال؛ کارت‌به‌کارت فعال با یک کارت؛ بله غیرفعال/بدون اعتبارنامه |
| کاتالوگ آن snapshot | ۶ محصول چرمی + محصول قبلی 878؛ ۲ متغیر با ۸ variation و ۶ دستهٔ محتوایی |
| محتوای جدید | ۱۱ WebP در Media، ۳ نوشتهٔ مجله و محتوای برگهٔ موجود دربارهٔ ما 857 |
| روش خرید | `voiceweb_wc_purchase_mode=purchase`؛ فقط محصول نمونهٔ مهر 1079 متای inquiry دارد |
| ACF آن مرحله | گروه‌های اولیهٔ PHP؛ storefront جدا از `posts_page` مجله، آیکون با guard افزونهٔ Iconly؛ خانواده‌های هدیه/برند/دسته/noindex بعداً افزوده شدند |

در مرحلهٔ تاریخی ۱۴ اکتبر، حالت «به‌زودی»، شیوهٔ ارسال، کارت‌ها، تنظیمات پرداخت یا تلفن واقعی
تغییر نکرده بود؛ وضعیت نمایش و تلفن ۱۶ اکتبر بالاتر ثبت شده است. قیمت/موجودی/ابعاد و عکس‌های
اولیهٔ چرم باید پیش از انتشار با کالا تطبیق شوند. نمایش روی `.local` به معنی انتشار دامنهٔ اصلی نیست.

| صفحه | ID محلی | نوع |
|---|---|---|
| `/shop/` | ۸۷۳ | آرشیو بومی محصول + کاتالوگ قالب |
| `/cart/` | ۸۷۴ | Woo Cart Block |
| `/checkout/` | ۸۷۵ | Woo Checkout Block |
| `/my-account/` | ۸۷۶ | shortcode حساب ووکامرس |

IDها را روی نصب دیگر کپی نکن؛ از `wc_get_page_id()` و URLهای بومی Woo استفاده کن.
مسیر `/checkout/order-pay/{id}` سفارش موجود است؛ با checkout خرید جدید یکی نیست.

### بایگانی افزونه‌های فعال هنگام بررسی ۱۴ اکتبر

| افزونه | نسخه |
|---|---|
| WPML | 4.9.5 |
| ACF PRO | 6.3.12 |
| ACF Iconly Font Picker | 1.0.0 |
| Classic Editor | 1.7.0 |
| Convert Uploads to WebP | 1.0.0 |
| Yoast Duplicate Post | 4.7 |
| WP Options Sync (`wp-content/plugins/getConfCitynet-main/core.php`) | 1.4 |
| ووکامرس فارسی | 10.0.5 |
| realistic-tourism-content-generator | 1.0.0 |
| VoiceWeb Auth | 1.1.0 |
| VoiceWeb Payments | 1.0.0 |
| Variation Swatches for WooCommerce | 2.5.0 |
| WooCommerce | 11.2.1 |
| WP-Parsidate | 6.3 |

فهرست برای تشخیص وابستگی محیط است؛ افزونهٔ ثالث را صرفاً به دلیل نام یا نام پوشه حذف نکن.
وجود افزونهٔ تولید محتوای گردشگری نیز به معنی بازگشت کلاس‌های حذف‌شدهٔ Tour در قالب نیست.

## ابزارهای محلی و تنظیم ترمینال

```powershell
Set-Location -LiteralPath 'C:\Users\baghe\Local Sites\woo-charm-main\app\public'
Get-Command php, node
php -v
node --version
```

مسیرهای ابزار این محیط؛ وجود ابزار مرورگر را در هر جلسه جدا بررسی کن:

| ابزار | مسیر این دستگاه |
|---|---|
| PHP CLI | `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe` |
| Node | `C:\Program Files\nodejs\node.exe` |
| Edge | `C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe` |

برنامهٔ محلی سایت باید روشن و HTTP/MySQL در دسترس باشند. PHP CLI ممکن است پورت پیش‌فرض
۳۳۰۶ را بگیرد؛ در این نصب برای فرمان وابسته به دیتابیس از `-d mysqli.default_port=10113`
استفاده کن. برای lint/کامپایل ترجمهٔ مستقل به اتصال دیتابیس نیاز نیست.

تست‌های مرورگر `require('playwright')` می‌کنند. Playwright را در محیط توسعه فراهم کن؛
اگر در مسیر عادی Node resolve نمی‌شود، `VOICEWEB_PLAYWRIGHT_PATH` را به پوشهٔ همان بسته بده.
در جلسهٔ توسعه از بستهٔ cache شدهٔ npm استفاده شده، اما hash مسیر cache روی دستگاه دیگر
ثابت نیست و نباید به تنظیمات اجرایی قالب تبدیل شود. Edge قابل استفاده است یا مرورگر
Chromium نصب‌شدهٔ Playwright؛ تست‌ها headless اجرا می‌شوند.

این‌ها ابزارهای موجود مخزنند؛ در جلسه‌ای که کنترل مرورگر به CUA محدود است، تست‌های مرورگر
را بیرون آن مسیر اجرا نکن. در مرحلهٔ ۱۶ اکتبر مرورگر متصل برای QA تصویری در دسترس نبود؛
تست‌های HTTP/source زیر، ارزیابی بصری یا رفتار تعاملی کامل را اثبات نمی‌کنند.

```powershell
$env:VOICEWEB_WC_SITE = 'http://woo-charm-main.local'
$env:VOICEWEB_AUTH_SITE = $env:VOICEWEB_WC_SITE
$env:VOICEWEB_WC_TEST_HOST = 'woo-charm-main.local'
$env:VOICEWEB_AUTH_TEST_HOST = 'woo-charm-main.local'
$env:VOICEWEB_WC_MYSQL_PORT = '10113'
$env:VOICEWEB_BROWSER_EXECUTABLE = 'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe'
# فقط در صورت resolve نشدن بسته، مسیر نصب خودت را قرار بده:
# $env:VOICEWEB_PLAYWRIGHT_PATH = 'C:\path\to\node_modules\playwright'
# $env:VOICEWEB_PHP = 'C:\path\to\php.exe'
$env:VOICEWEB_WC_SCREENSHOTS = Join-Path $env:TEMP 'voiceweb-commerce-review'
$env:VOICEWEB_AUTH_SCREENSHOTS = Join-Path $env:TEMP 'voiceweb-auth-review'
```

متغیرها مخصوص همین process ترمینال هستند؛ لازم نیست در تنظیمات سراسری Windows یا سورس
ثبت شوند. برای Node/PHP در ابزارهای خودکار Windows، پنجرهٔ helper را مخفی اجرا کن.

## ساخت Sass و ترجمه

runtime به Node یا npm نیاز ندارد؛ فایل‌های CSS آماده enqueue می‌شوند. پس از ویرایش Sass
فقط entryهای متأثر را بساز؛ اگر partial مشترک را تغییر دادی همهٔ entryهای مصرف‌کننده را بساز.
نمونه با Sass در دسترس از npm:

```powershell
npx sass wp-content/themes/voiceweb/assets/scss/pages/woocommerce.scss wp-content/themes/voiceweb/assets/css/pages/woocommerce.css --style=compressed --no-source-map
npx sass wp-content/themes/voiceweb/assets/scss/pages/woocommerce-account.scss wp-content/themes/voiceweb/assets/css/pages/woocommerce-account.css --style=compressed --no-source-map
npx sass wp-content/themes/voiceweb/assets/scss/pages/woocommerce-addresses.scss wp-content/themes/voiceweb/assets/css/pages/woocommerce-addresses.css --style=compressed --no-source-map
npx sass wp-content/themes/voiceweb/assets/scss/pages/woocommerce-wishlist.scss wp-content/themes/voiceweb/assets/css/pages/woocommerce-wishlist.css --style=compressed --no-source-map
npx sass wp-content/themes/voiceweb/assets/scss/pages/woocommerce-catalog.scss wp-content/themes/voiceweb/assets/css/pages/woocommerce-catalog.css --style=compressed --no-source-map
```

کامپوننت‌های ریشه هم mapping هم‌نام دارند، برای نمونه:

```powershell
npx sass wp-content/themes/voiceweb/assets/scss/header-account.scss wp-content/themes/voiceweb/assets/css/header-account.css --style=compressed --no-source-map
npx sass wp-content/themes/voiceweb/assets/scss/header-cart.scss wp-content/themes/voiceweb/assets/css/header-cart.css --style=compressed --no-source-map
npx sass wp-content/themes/voiceweb/assets/scss/woocommerce-mobile-nav.scss wp-content/themes/voiceweb/assets/css/woocommerce-mobile-nav.css --style=compressed --no-source-map
npx sass wp-content/plugins/voiceweb-payments/assets/scss/payments.scss wp-content/plugins/voiceweb-payments/assets/css/payments.css --style=compressed --no-source-map
```

Sass نصب‌شده را می‌توان مستقیم هم اجرا کرد؛ استفاده از npx در محیط آفلاین به موجودبودن
بسته نیاز دارد. CSS تولیدشده را در همان تغییر همراه Sass نگه دار. لودر از `filemtime()`
نسخه می‌سازد؛ enqueue تازه یا تغییر دستی query نسخه لازم نیست.

برای ترجمه، PO منبع است و MO خروجی:

```powershell
php wp-content/themes/voiceweb/tools/compile-translations.php
php wp-content/themes/voiceweb/tools/compile-translations.php fa_IR
php wp-content/themes/voiceweb/tools/compile-translations.php en_US
```

اجرای بدون locale هر هشت کاتالوگ، اجرای هر locale چهار کاتالوگ والد/چایلد و مدیریت را
می‌سازد. ابزار compat وردپرس را برای POMO و PHP 8.4 بارگذاری می‌کند؛ این require را حذف
نکن، چون تابع‌هایی مانند array_last در زنجیرهٔ POMO لازم‌اند.

## انتخاب آزمون متناسب با تغییر

تست‌های fixture را روی نسخهٔ توسعه اجرا کن. آن‌ها ممکن است مشتری/محصول/سفارش موقت بسازند
و تست پرداخت موقتاً تنظیمات gateway را عوض می‌کند؛ پایان عادی و finally داده‌های خودشان
را پاک/بازگردانی می‌کنند. آن‌ها را هم‌زمان روی یک نصب اجرا نکن. موفقیت mock جای آزمون
اتصال واقعی سرویس نیست؛ هیچ‌یک از فرمان‌های زیر مجوز ارسال واقعی پیامک یا انتقال وجه نیست.

| تغییر | آزمون مناسب |
|---|---|
| زیرساخت عمومی | test-infrastructure و در صورت ارتباط single/blog |
| منطق Auth و پیامک | regression، module-bootstrap و sms-gateways |
| ظاهر Auth مستقل | browser-smoke؛ نکتهٔ سازگاری نوار پایین را در ادامه بخوان |
| دفترچه/checkout/order-pay | test-woocommerce.php و test-woocommerce-browser.cjs |
| هدر، سبد و wishlist | test-account-menu-browser.cjs و بررسی شمارندهٔ سبد |
| شمارنده و تاریخچهٔ سفارش | test-account-orders-browser.cjs |
| فیلتر/مرتب‌سازی/قیمت RTL | test-catalog-browser.cjs |
| صفحهٔ اصلی، اسلایدر، فوتر و responsive | test-storefront-browser.cjs |
| کارت مشترک، محصول و variation/Wishlist | test-product-design-browser.cjs |
| حالت تماس، امنیت فرم و عدم خرید | test-inquiries.php و test-inquiries-browser.cjs |
| عبور واقعی زمان تخفیف و cache/lookup | test-sale-expiry.php |
| قیمت صفحهٔ باز محصول و JSON متغیر پس از انقضا | test-product-price-expiry-browser.cjs |
| دادهٔ چرم و ۸ ترکیب Swatch بدون خرید | test-leather-content-browser.cjs، محصولات فقط خواندنی با مشتری موقت |
| برند، تلفن و لینک‌های صفحات مستقل | test-avan-brand.php |
| لندینگ دسته‌ها و مالکیت SEO plugin | test-category-landings.php و test-category-landings-http.php |
| مناسبت‌ها، انتخاب محصول و لینک‌های هاب | test-gift-landings.php و test-gift-landings-http.php |
| سئوی shop، canonical/robots و همگامی AJAX | test-catalog-seo.php و test-catalog-metadata.js |
| مجلهٔ چرم، صفحه‌بندی و انتقال آرشیو تکراری | test-leather-magazine.php |
| روش‌های پرداخت، رسید، وب‌هوک و موجودی | integration.php و browser.cjs افزونهٔ پرداخت |
| فقط مستندات | بررسی لینک، تطبیق نام/مسیر و git diff --check؛ fixture لازم نیست |

### فرمان‌های برند، لندینگ‌ها و سئوی فعلی

ابزارهای آماده‌سازی در حالت پیش‌فرض dry-run هستند. اجرای `--apply` دادهٔ وردپرس را می‌نویسد
و تست نیست؛ پیش از اجرا خروجی برنامه و راهنمای [برند](./AVAN-CHARM.fa.md) و
[مناسبت‌ها](./GIFT-LANDINGS.fa.md) را بخوان. محتوای فعلی در DB و Media است و کپی PHP به‌تنهایی آن را منتقل نمی‌کند.

```powershell
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/setup-avan-brand.php
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/seed-gift-landings.php
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/refine-avan-seo.php
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/test-avan-brand.php
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/test-category-landings.php
php wp-content/themes/voiceweb/tools/test-category-landings-http.php
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/test-gift-landings.php
php wp-content/themes/voiceweb/tools/test-gift-landings-http.php
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/test-catalog-seo.php
node --preserve-symlinks --preserve-symlinks-main wp-content/themes/voiceweb/tools/test-catalog-metadata.js
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/test-leather-magazine.php
```

آزمون دسته‌ها fixture اختصاصی term/page می‌سازد و پاک می‌کند؛ آن را با آزمون‌های نویسندهٔ
دیگر روی همان نصب هم‌زمان اجرا نکن. ابزارهای HTTP برای این نصبِ دارای پیش‌نمایش باز، HTML
واقعی را می‌خوانند؛ `--cli-templates` جای بررسی HTTP عمومی را نمی‌گیرد. ابزار متادیتای JS
آزمون مستقل منطق است و مرورگر باز نمی‌کند. شواهد ۱۶ اکتبر در [راهنمای برند](./AVAN-CHARM.fa.md)
ثبت شده‌اند و از نتایج مرورگر تاریخی پایین جدا هستند.

### بررسی‌های مستقل و PHP

```powershell
php wp-content/themes/voiceweb/tools/test-infrastructure.php
php wp-content/themes/voiceweb/tools/test-single-template.php
php wp-content/themes/voiceweb/tools/test-blog-components.php
php wp-content/themes/voiceweb/tools/protect-directories.php --check

php -d mysqli.default_port=10113 wp-content/plugins/voiceweb-auth/tests/regression.php
php -d mysqli.default_port=10113 wp-content/plugins/voiceweb-auth/tests/module-bootstrap.php
php -d mysqli.default_port=10113 wp-content/plugins/voiceweb-auth/tests/sms-gateways.php
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/test-woocommerce.php
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/test-inquiries.php
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/test-sale-expiry.php
php -d mysqli.default_port=10113 wp-content/plugins/voiceweb-payments/tests/integration.php
```

test-single-template و test-infrastructure ممکن است از post type فرضی `tour` استفاده کنند؛
به فایل‌های حذف‌شدهٔ Tour نیاز ندارند. ابزار protect-directories بدون `--check` فایل
محافظ می‌سازد؛ برای بازبینی صرف همین حالت check را نگه دار.

### مرورگر

بعد از تنظیم متغیرهای محیطی بالا، به ترتیب و برای بخش متأثر:

```powershell
node wp-content/themes/voiceweb/tools/test-woocommerce-browser.cjs
node wp-content/themes/voiceweb/tools/test-account-menu-browser.cjs
node wp-content/themes/voiceweb/tools/test-account-orders-browser.cjs
node wp-content/themes/voiceweb/tools/test-catalog-browser.cjs
node wp-content/themes/voiceweb/tools/test-storefront-browser.cjs
node wp-content/themes/voiceweb/tools/test-product-design-browser.cjs
node wp-content/themes/voiceweb/tools/test-product-price-expiry-browser.cjs
node wp-content/themes/voiceweb/tools/test-inquiries-browser.cjs
node wp-content/themes/voiceweb/tools/test-leather-content-browser.cjs
node wp-content/plugins/voiceweb-payments/tests/browser.cjs
```

برای Auth مستقل:

```powershell
node wp-content/plugins/voiceweb-auth/tests/browser-smoke.cjs
```

**اختلاف شناخته‌شدهٔ تست قدیمی:** `browser-smoke.cjs` Auth هنوز دقیقاً سه لینک نوار
موبایل را assert می‌کند؛ قالب فعلی با سبد چهار لینک می‌دهد. این تست در مراحل اولیهٔ
Auth برای نوار مستقل سه‌گزینه‌ای نوشته شده بود. پیش از استفاده از آن به‌عنوان gate همین
نصب، انتظار نوار را با integration چهارگزینه‌ای هماهنگ کن یا در محیط مستقل Auth اجرا کن؛
برای پاس‌کردن تست، سبد خواسته‌شدهٔ کاربر را از قالب حذف نکن. نوبت مستندسازی این کد تست
را تغییر نداده است. بنابراین از گزارش موفق قبلی نتیجه نگیر که مجموعهٔ فعلیِ همهٔ تست‌ها
در همین نوبت سبز شده است.

تست‌های account/catalog/Woo از مشتری مخصوص با capability پیش‌نمایش برای Coming soon
استفاده می‌کنند؛ فروشگاه را برای تست عمومی نمی‌کنند. تست پرداخت شبکهٔ بله و ایمیل سفارش
مصنوعی را با guard موقت مسدود می‌کند. کاتالوگ به‌طور موقت تعداد محصول صفحهٔ مشتری تست
را کم می‌کند تا pagination بررسی شود؛ به سفارش/پرداخت نیاز ندارد.

guardهای موقت زیر در `wp-content/mu-plugins/` فقط هنگام تست هستند و در finally حذف می‌شوند:

```text
voiceweb-payments-test-guard.php
voiceweb-catalog-test-guard.php
voiceweb-inquiry-test-guard.php
```

اگر تست با kill سیستم قطع شد و فایل باقی ماند، پیش از اجرا محتوا و marker همان تست را
بررسی کن. تست‌ها فایل همنام موجود را عمداً overwrite نمی‌کنند؛ بدون احراز تعلق، فایل
mu-plugin یا دادهٔ کاربران/سفارش‌ها را حذف نکن. تنظیمات پرداخت نیز با snapshot پیش از
تست برگردانده می‌شوند؛ هرگز تنظیم واقعی کارت/توکن را با مقدار نمونه بازنویسی نکن.

### بررسی دستی رابط

- مهمان: مودال OTP، paste، خطای شبکه، cooldown، ورود با رمز و autofill قابل دسترس باشند.
- حساب: سایدبار موبایل عمودی، همهٔ لینک‌ها قابل لمس و بدون overflow باشند.
- دفترچه: ثبت/ویرایش/حذف/پیش‌فرض، کشور ایران، استان/شهر و stale revision بررسی شوند.
- checkout جدید: انتخاب آدرس، ثبت در مودال، حفظ ایمیل، هزینهٔ ارسال/جمع و ثبت سفارش آزمایشی.
- order-pay: آدرس همان سفارش بدون «بارگذاری»، کلید نامعتبر بدون افشای اطلاعات.
- هدر/موبایل: حساب دسکتاپ ابتدا منو؛ سبد در دو محل با افزودن/حذف و بازگشت مرورگر هماهنگ.
- سفارش‌ها: قابل پرداخت در پیشخوان و تاریخچه، draft خالی پنهان، مشتری دیگر غیرقابل دسترسی.
- wishlist: محصول ساده، variation انتخابی، حذف ۲۰۴، مهمان و مالک دیگر.
- shop: شش ترتیب، فیلتر ترکیبی، no-results، پاک‌کردن، Back/Forward، شبکهٔ کند و بدون JS.
- قیمت فارسی: drag دستگیرهٔ راست فقط «از»، چپ فقط «تا»؛ نوار رنگی و ورودی‌ها هماهنگ.
- موبایل shop: پنل بالای هدر/نوار پایین، بستن لغو draft و «نمایش» اعمال؛ مرتب‌سازی مستقل.
- رسید: تصویر کوچک و بزرگ، فایل نامعتبر، مالک/nonce غلط، رد با دلیل، ارسال مجدد و تأیید مدیر.

عرض‌های مفید: ۳۲۰، ۳۹۰، ۷۶۸، ۱۲۸۰ و ۱۴۴۰؛ جهت RTL و در صورت تغییر جهت، LTR را بررسی کن.

## خطاهای متداول و مسیر بررسی

| نشانه | علت/بررسی پیشنهادی |
|---|---|
| mysqli connection refused در CLI | سایت محلی روشن؟ پورت ۱۰۰۴۶ با `-d` تنظیم شده؟ |
| نمی‌تواند playwright پیدا کند | بسته در Node resolve نمی‌شود؛ مسیر واقعی VOICEWEB_PLAYWRIGHT_PATH |
| browser launch fail | مسیر Edge/Chromium، دسترسی process و پروفایل؛ برنامهٔ بصری باز نکن |
| OTP ارسال نمی‌شود | provider منتخب، configured، اعتبار سرویس و rate limit؛ failover خودکار ندارد |
| invalid_session | Origin/Referer، cookie دستگاه و CSRF؛ hostname/scheme/port یکسان |
| کد خودکار نمی‌آید | HTTPS، پشتیبانی مرورگر و خط دامنه در متن پیامک/الگو؛ دستی قابل ورود باشد |
| alert شهرهای ایران | ثبت pw-iran-cities و dependency، ترتیب بومی jQuery؛ فقط پاک‌کردن alert کافی نیست |
| آدرس در order-pay لود می‌ماند | پنل checkout جدید نباید inject شود؛ snapshot سفارش باید server-render شود |
| آدرس ۴۰۹ | revision تغییر کرده؛ فهرست را تازه و دوباره انتخاب/ویرایش کن |
| حساب یک سفارش می‌شمرد ولی لیست خالی است | query مشترک orders.php و اولویت ۱۰۰ بعد از فیلتر Woo |
| شمارهٔ سفارش موبایل پنهان | CSS سلول order-number و data-title در _orders.scss |
| علاقه‌مندی دیده نمی‌شود | Woo feature بومی، نسخه، endpoint، login و Nonce تازه |
| حذف wishlist خطای JSON | پاسخ موفق ۲۰۴ بدنه ندارد؛ parse اجباری نکن |
| سبد count قدیمی است | itemsCount در data store و items_count در REST، fragment و پاسخ دیررس |
| برند/رنگ در فیلتر نیست | taxonomy/ویژگی عمومی و انتساب واقعی به محصول؛ ویژگی متنی منفرد کافی نیست |
| فیلتر قیمت جهت اشتباه دارد | direction:inherit کنترل range و getComputedStyle در syncPrice؛ CSS کامپایل شده؟ |
| فیلتر JS خطا می‌دهد | request abort/timeout، HTML root همان archive و Coming soon؛ فرم GET را بررسی کن |
| روش پرداخت بلوکی نیست | enabled/configured و زمان ثبت پس از woocommerce_blocks_loaded |
| بله روی local کار عملیاتی نمی‌کند | وب‌هوک نیازمند مقصد عمومی HTTPS؛ mock محلی اتصال واقعی نیست |
| پرداخت موفق ولی سفارش review است | مبلغ/واحد/روش/وضعیت تغییر کرده؛ یادداشت و تراکنش را دستی تطبیق بده |
| رسید decrypt نمی‌شود | فایل همراه DB موجود؟ salts عوض شده‌اند؟ backup کلید لازم است |
| تأیید رسید رد می‌شود | pointer آخرین رسید، pending/on-hold، مبلغ و واحد، مالک/صلاحیت مدیر |
| رزرو موجودی بی‌دلیل fail می‌شود | رزرو بومی معتبر را دوباره با SQL همان ثانیه بازنویسی نکن |

## استقرار و انتقال

کد theme و PO/MO به‌تنهایی محصولات، مقادیر ACF صفحهٔ اصلی و Media را منتقل نمی‌کنند.
برای انتقال طراحی، دیتابیس و فایل‌های رسانهٔ همان سایت نیز لازم‌اند؛ IDهای محلی مثل
857/1074/1075/1079 را در کد مقصد hardcode نکن. seed mapping و SKU/متای مالکیت محتوا برای
تشخیص دادهٔ اولیه‌اند. ابزار seed قبل از نوشتن حالت dry-run دارد:

```powershell
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/seed-leather-store.php
# فقط برای نصب محلی/staging مناسب با رسانه‌های منبع حاضر و تصمیم به داده‌ورودی:
php -d mysqli.default_port=10113 wp-content/themes/voiceweb/tools/seed-leather-store.php --apply
```

اجرای `--apply` دیتا می‌نویسد و آزمون صرف نیست. seed متعلق به خودش، قابل ویرایش و idempotent
است؛ اجرای بعدی ویرایش مدیر را برنمی‌گرداند و زمان هفت‌روزهٔ تخفیف را تمدید نمی‌کند.
موجودی، قیمت، وزن/ابعاد، عکس و ادعای متن اولیه باید با موجودی واقعی انبار تطبیق داده شوند.
در seed اولیهٔ ۱۴ اکتبر، دربارهٔ ما فقط در صورت خالی‌بودن بدنه تکمیل می‌شد. مرحلهٔ برند آوان
چرم از `setup-avan-brand.php` و schema مستقل `vw_brand_*` استفاده می‌کند؛ اجرای اول آن در
این نصب انجام شده و محافظ نسخه، ویرایش‌های بعدی برند را در اجرای دوباره بازنویسی نمی‌کند.
[جزئیات داده و مهاجرت](./LEATHER-CONTENT.fa.md)

1. از دیتابیس و uploads و پیکربندی امنیتی پشتیبان امن بگیر. رسید ciphertext بدون salts
   قابل بازیابی نیست؛ wp-config و اطلاعات محرمانه را به Git اضافه نکن.
2. والد، چایلد و دو افزونهٔ مستقل را با CSS/MO خروجی منتقل کن؛ چایلد فعال بماند.
3. ACF schema اصلی PHP است؛ JSON تاریخی import نکن و کلیدهای `cn_*` را تصادفی تغییر نده.
4. Woo pages/HPOS/Wishlist، کشور/پول/ارسال و settings سرویس‌ها را برای مقصد بررسی کن.
5. روی دامنهٔ مقصد، HTTPS و دامنهٔ متن پیامک و وب‌هوک بله را جدا تنظیم کن؛ URL محلی را کپی نکن.
6. تست‌های متأثر و smoke دستی را روی نسخهٔ توسعه/آزمایشی انجام بده؛ بعد تصمیم انتشار.
7. وضعیت Coming soon را فقط با تصمیم مالک فروشگاه تغییر بده؛ انتقال کد خودش مجوز عمومی‌کردن نیست.

اگر بستهٔ ZIP پرداخت لازم شد، آن را از پوشهٔ کامل سورس افزونه با Compress-Archive بساز؛
ZIP موقت ساخته‌شده در گفتگو artifact دائمی محسوب نمی‌شود. برای نصب روی سایت دیگر، فایل
افزونهٔ مستقل لازم است، نه کل پوشهٔ قالب. بعد از تغییر rewrite/endpoint، permalink را یک بار ذخیره کن.

مسیر پیش‌فرض logger خود قالب بیرون public، در `...\woo-charm-main\app\voiceweb-log` است؛
`CN_LOG_DIR` می‌تواند عوضش کند. اگر افزونهٔ ثالث قبلاً `voiceweb_log` تعریف کرده باشد،
همان پیاده‌سازی حفظ می‌شود. گزارش پرداخت با source `voiceweb-payments` در log Woo است.
پوشه‌های `uploads/wc-logs` و `uploads/voiceweb-payment-receipts` در Git نروند.

## بایگانی نتایج مرحلهٔ طراحی چرم — ۱۴ اکتبر ۲۰۲۶

در همان مرحله روی نصب محلی پیشین: PHP آدرس **۳۹**، inquiry **۳۴** و sale expiry **۱۵** بررسی
موفق داشتند. آخرین تست، sale پنج‌ثانیه‌ای را با cron خاموش و cache قبلی واقعاً منقضی کرد؛
تغییر date/meta هنگام عبور مرز انجام نشد. مبلغ، range/badge و ترمیم lookup بومی، بدون
تغییر موجودی یا ایجاد سفارش مالی بررسی شدند.

آزمون مرورگر قیمت محصول نیز از مرز واقعی تخفیف شش‌ثانیه‌ای، با cron خاموش و ساعت دستگاه
هشت روز جلوتر عبور کرد: قیمت ساده/متغیر، JSON و cache بومی و انتخاب دوباره درست شدند؛
فرم، تعداد و انتخاب حفظ شدند و دقیقاً یک GET تازه‌سازی برای هر محصول رخ داد. برای
تخفیف هفت‌روزه یا بدون تخفیف GET تازه‌سازی صفر بود. موجودی و سفارش تغییر نکردند.

آزمون صفحهٔ اصلی در عرض‌های **۳۲۰، ۳۹۰، ۷۶۸، ۱۲۸۰ و ۱۴۴۰** موفق بود: slider/keyboard،
deferred تصاویر غیرفعال، فوتر، بازگشت مرورگر و ساعت شمارنده، reduced motion و صفحهٔ بدون JS.
خطای JavaScript، سفارش، ارسال پیامک و پرداخت در این بررسی صفر بود. آزمون‌های محصول،
منوی حساب/علاقه‌مندی و کاتالوگ نیز برای طرح جدید موفق شدند؛ کارت مشترک، انتخاب variation،
Wishlist خصوصی، native AJAX/Blocks، فیلترها، RTL و responsive بررسی شدند.

مرورگر inquiry مودال، فوکوس/Escape، عرض‌های ۳۲۰/۳۹۰/۷۶۸، ثبت خصوصی مشتری و انتخاب/reset
Swatch واقعی را تأیید کرد. fixtureهای آزمون مستقل از دادهٔ اولیهٔ فروشگاه‌اند و پاک شدند.
ترجمه: ۸ MO ساخته شد، ۸۴ property رابط ACF اولیه فارسی بود؛ با اضافه‌شدن لینک مجله،
۷۰۴ entry در کاتالوگ‌ها وجود دارد و ترجمهٔ زندهٔ دو متن جدید نیز تأیید شد.

`test-leather-content-browser.cjs` روی محصولات واقعی ۱۰۷۴ و ۱۰۷۵ و هر **۸ ترکیب** موفق شد:
ID تنوع، مبلغ بومی، عکس رنگ فعال در گالری، قابلیت خرید و روش عادی بررسی شدند.
fingerprint محصول و meta قبل/بعد برابر بود. فقط یک مشتری موقت برای دسترسی به فروشگاهِ
Coming soon ساخته و سپس همراه نشست خودش پاک شد؛ محصولات فقط خوانده شدند و هیچ
add-to-cart، lead، سفارش، پیامک یا پرداختی انجام نشد. لینک فروشگاه و منوی جدید هدر هم
بررسی شدند. [جزئیات محتوا و QA](./LEATHER-CONTENT.fa.md)

bootstrap تست‌های مستقل infrastructure/blog برای POMO جدید، `compat.php` بومی وردپرس
را پس از `ABSPATH`/`WPINC` بارگذاری می‌کند؛ نیاز به `array_last` در PHP 8.4 حل شد.
انتظار کارت‌های موضوعی قدیمی صفحهٔ اصلی از تست بلاگ حذف شد، چون صفحهٔ نخست اکنون
فروشگاهی است و آزمون مستقل مرورگر دارد. نتایج تازه: ۳۷ بررسی infrastructure، ۸۵ بررسی
اجزای بلاگ، router سینگل و بررسی محافظ‌های پوشه‌ها موفق شدند.

### ساخت خروجی‌های جدید طرح

```powershell
npx sass wp-content/themes/voiceweb/assets/scss/pages/front.scss wp-content/themes/voiceweb/assets/css/pages/front.css --style=compressed --no-source-map
npx sass wp-content/themes/voiceweb/assets/scss/storefront.scss wp-content/themes/voiceweb/assets/css/storefront.css --style=compressed --no-source-map
npx sass wp-content/themes/voiceweb/assets/scss/header.scss wp-content/themes/voiceweb/assets/css/header.css --style=compressed --no-source-map
npx sass wp-content/themes/voiceweb/assets/scss/footer.scss wp-content/themes/voiceweb/assets/css/footer.css --style=compressed --no-source-map
npx sass wp-content/themes/voiceweb/assets/scss/pages/woocommerce-inquiry.scss wp-content/themes/voiceweb/assets/css/pages/woocommerce-inquiry.css --style=compressed --no-source-map
```

partialهای Woo مشترک که تغییر کنند، entryهای Woo/account/addresses/catalog نیز دوباره
کامپایل می‌شوند. [صفحهٔ اصلی](./HOMEPAGE.fa.md)، [طرح ووکامرس](./COMMERCE-DESIGN.fa.md)،
[تماس](./INQUIRIES.fa.md) و [تخفیف](./SALE-EXPIRY.fa.md) مرجع رفتارهای جدید هستند.

## پایان تغییر و نگهداری Doc

برای تغییر کد PHP، `php -l` همان فایل‌ها؛ برای JS، `node --check`؛ برای Sass، کامپایل
entryهای مصرف‌کننده؛ برای PO، ساخت MO؛ سپس تست مرتبط. پس از موفقیت، بدون تغییر یا
ابهام جدید نیازی به اجرای بی‌دلیل همهٔ fixtureها نیست.

```powershell
git diff --check
git status --short
```

برای تغییر فقط Doc، لینک‌های نسبی و فایل‌های مرجع را بررسی کن، بخش‌های خارج از code fence
را از نظر Markdown بخوان و diff را بازبینی کن. یک لینک معتبر لزوماً ادعای معماری را درست
نمی‌کند؛ نام تابع، hook، option و وضعیت عملیاتی باید با کد/نصب تطبیق داده شود.
سند HANDOFF و راهنمای تخصصی بخش را با تاریخ و شواهد واقعی به‌روز نگه دار؛ هیچ رمز، کد OTP،
cookie ورود، شمارهٔ خصوصی یا کلید/URL محرمانهٔ سفارش را در گزارش یا تصویر QA نگذار.
