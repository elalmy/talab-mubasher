=== Talab Mubasher ===
Contributors: elalmy111
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

قالب بلوكات عربي أصيل (FSE) لمتاجر الدفع عند الاستلام وصفحات هبوط المنتج الواحد على WooCommerce.

== Description ==

**طلب مباشر (Talab Mubasher)** هو قالب بلوكات عربي حديث (Full Site Editing) مصمّم لمتاجر الدفع عند الاستلام (COD) وصفحات هبوط المنتج الواحد على WooCommerce، طوّره [أحمد عبد الحميد](https://ahmed-abdelhamed.com/).

بُني القالب من الصفر بالاتجاه من اليمين إلى اليسار (RTL) وبخواص CSS منطقية ليعمل بسرعة عالية على الهواتف المحمولة دون الحاجة إلى بُناة صفحات ثقيلة، مع الالتزام بمعايير WordPress الحديثة (`theme.json` الإصدار الثالث) والتحميل الانتقائي لملفات CSS لكل بلوك.

للاطّلاع على الشرح المصوّر، وأمثلة الصفحات الجاهزة، ودليل التخصيص الكامل، يمكنك زيارة [الصفحة الرسمية لقالب طلب مباشر](https://ahmed-abdelhamed.com/talab-mubasher/).

= أبرز المميزات =

* **4 قوالب صفحات كاملة بضغطة واحدة (Starter Page Patterns):** التجميل والعناية، الإلكترونيات والأجهزة، الأزياء والملابس (مع دليل مقاسات من M إلى 3XL)، وقالب مقال تسويقي (Advertorial) لحملات السوشيال ميديا.
* **قوالب مخصّصة خالية من التشتيت:** قالب صفحة هبوط لمنتج واحد، وقالب إتمام طلب (`page-checkout`) قابل للاختيار لأي صفحة عربية، وقالب تأكيد الطلب (`order-confirmation`) لتقليل المرتجعات، وقوالب بلوكات WooCommerce القابلة للتعديل الكامل في محرر الموقع (تعرض منتجاتك الحقيقية تلقائيًا عند نشرها).
* **مكتبة أنماط عربية جاهزة للتحويل (17 نمطًا ظاهرًا + 9 أجزاء مدمجة):** بطل المنتج الواحد، باقات الكميات، شارات الثقة العربية بأيقونات SVG محلية تستخدم CSS Mask لتتكيّف تلقائيًا مع الألوان الفاتحة والداكنة والمخصّصة، مقارنة مزايا المتجر، نماذج آراء العملاء، الأسئلة الشائعة ببلوك `core/details`، صندوق الطلب المباشر، صفحة تأكيد الطلب، وصفحة سياسات المتجر.
* **أدوات تنسيق بصرية داخل المحرر (Block Styles):** شارة الخصم، شارة التمييز، السعر القديم المشطوب، بطاقة الباقة المميزة، بطاقة رأي العميل، وقائمة علامات الصح — كلها متاحة بضغطة من الشريط الجانبي دون كتابة CSS.
* **6 تنسيقات ألوان و3 خطوط عربية مدمجة محليًا:** الأخضر التجاري (الافتراضي)، تجميل ناعم، داكن فخم، تقني أزرق، ترابي دافئ، وأحمر عروض (متوافقة جميعها مع معيار تباين WCAG AA في النصوص والشارات)، مع خطوط `Cairo` و`Tajawal` و`IBM Plex Sans Arabic` بصيغة WOFF2 محليًا دون طلبات خارجية.
* **شريط شراء ثابت للموبايل فقط (Sticky Buy Bar):** يظهر على الهواتف والأجهزة اللوحية في صفحات منتجات WooCommerce بعد تجاوز زر الشراء الأساسي، مع مراعاة حواف الأمان في أجهزة iOS (`env(safe-area-inset-bottom)`) والتنقل بلوحة المفاتيح (`inert` و`tabindex`).
* **شريط إعلانات متحرك متوافق مع إتاحة الوصول (WCAG 2.2.2):** يتوقف عند التمرير بالماوس أو التركيز بلوحة المفاتيح، ويوفر زر إيقاف/تشغيل واضح، مع إخفاء المسار المكرر عن قارئات الشاشة تلقائيًا واحترام `prefers-reduced-motion`.
* **صفحة دليل بدء سريعة اختيارية:** متاحة تحت **المظهر ← طلب مباشر** بروابط مباشرة لمحرر الموقع والألوان والصفحات دون أي إعادة توجيه تلقائي أو إشعارات مزعجة.

= ملاحظة مهمة قبل إطلاق متجرك =

* الأسعار وآراء العملاء ونصوص السياسات داخل الأنماط الجاهزة هي **محتوى تجريبي توضيحي فقط** — احرص على تعديلها ببيانات متجرك الفعلية قبل النشر.
* التزامًا بمعايير WordPress.org (Theme Territory)، لا يضمّن القالب نموذج طلب مخصّصًا في الكود؛ يربط قسم «صندوق الطلب المباشر» (`#order-now`) تلقائيًا بصفحة الدفع في WooCommerce، كما يمكنك إدراج بلوك `WooCommerce Checkout` أو شورت كود أي إضافة دفع عند الاستلام (COD Form) بداخله مباشرةً من محرر الموقع.

== Installation ==

1. من لوحة تحكم WordPress، انتقل إلى **المظهر ← قوالب ← أضف جديدًا**.
2. ابحث عن **Talab Mubasher** أو ارفع ملف `talab-mubasher.zip`.
3. اضغط **تثبيت** ثم **تفعيل**.
4. افتح **المظهر ← طلب مباشر** للوصول السريع إلى محرر الموقع وتنسيقات الألوان والخطوط العربية.
5. لإنشاء صفحة هبوط لمنتج واحد، أنشئ صفحة جديدة، اختر أحد قوالب **«طلب مباشر: صفحات هبوط كاملة»**، وحدّد قالب الصفحة **«صفحة هبوط لمنتج واحد (بدون قوائم)»**.

== Frequently Asked Questions ==

= هل يعمل القالب بدون تثبيت WooCommerce؟ =
نعم. يعمل القالب بشكل كامل للمدونات وصفحات الهبوط دون أي أخطاء، وعند تثبيت WooCommerce ونشر منتجاتك تُفعّل تلقائيًا قوالب المنتجات والمتجر والسلة والدفع وتأكيد الطلب وعرض منتجاتك الفعلية في الصفحة الرئيسية وشريط الطلب الثابت على الموبايل.

= كيف أضيف نموذج الدفع عند الاستلام داخل صندوق الطلب؟ =
افتح الصفحة في المحرر، اضغط داخل «صندوق الطلب المباشر» (`#order-now`) وأضف بلوك `WooCommerce Checkout` أو بلوك Shortcode الخاص بإضافة نموذج الدفع عند الاستلام التي تستخدمها؛ الصندوق منسّق مسبقًا لاستيعاب حقول النماذج العربية بشكل متجاوب.

= هل يحتاج القالب إلى بُناة صفحات خارجية؟ =
لا. جميع قوالب صفحات الهبوط والباقات والأسئلة الشائعة مبنية ببلوكات WordPress الأصلية للحفاظ على سرعة التحميل.

= هل الخطوط العربية تُحمّل من خوادم خارجية؟ =
لا. جميع ملفات الخطوط (`Cairo` و`Tajawal` و`IBM Plex Sans Arabic`) مدمجة محليًا داخل مجلد `assets/fonts/` بصيغة WOFF2.

== Changelog ==

= 1.0.1 =
* إضافة ترويسة `Stable tag` إلى ملف readme.txt.
* تسجيل دعم `custom-logo` و`post-thumbnails` و`custom-colors` صراحةً في functions.php بما يتوافق مع وسوم القالب.

= 1.0.0 =
* الإصدار الأول من قالب طلب مباشر (Talab Mubasher).
* يضم 17 قالبًا كاملًا (تشمل قوالب بلوكات WooCommerce وتأكيد الطلب والأرشيف) و5 أجزاء قوالب (Template Parts) و26 نمطًا عربيًا (17 نمطًا ظاهرًا + 9 أنماط هيكلية مخفية) و6 تنسيقات ألوان و3 إعدادات خطوط عربية محلية و4 أنماط أقسام و9 أنماط بلوكات بصرية وصفحة دليل بدء سريعة تحت المظهر.

== Copyright ==

Talab Mubasher WordPress Theme, Copyright 2026 Ahmed Abdelhamed.
Talab Mubasher is distributed under the terms of the GNU GPLv2 or later.

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 2 of the License, or (at your option) any later version.

== Resources & Third-Party Credits ==

All bundled fonts, icons, and demonstration images are licensed under GPL-compatible licenses:

* **Cairo Font**
  * Author: Mohamed Gaber (Gartype)
  * Source: https://fonts.google.com/specimen/Cairo
  * License: SIL Open Font License, Version 1.1 (https://openfontlicense.org/)

* **Tajawal Font**
  * Author: Boutros International
  * Source: https://fonts.google.com/specimen/Tajawal
  * License: SIL Open Font License, Version 1.1 (https://openfontlicense.org/)

* **IBM Plex Sans Arabic Font**
  * Author: Mike Abbink, Bold Monday, IBM Corp.
  * Source: https://fonts.google.com/specimen/IBM+Plex+Sans+Arabic
  * License: SIL Open Font License, Version 1.1 (https://openfontlicense.org/)

* **Trust Badge SVG Icons (`assets/icons/cod.svg`, `inspection.svg`, `shipping.svg`, `returns.svg`, `guarantee.svg`)**
  * Author: Ahmed Abdelhamed (hand-authored SVG paths created specifically for Talab Mubasher)
  * License: GNU General Public License v2 or later (GPL-2.0-or-later)

* **Demonstration Product Images (`assets/images/hero-skincare.jpg`, `prod-electronics.jpg`, `prod-perfume.jpg`, `prod-fashion.jpg`)**
  * Source: Original unbranded studio product visuals AI-generated via Google Gemini Image Generation specifically for Talab Mubasher by Ahmed Abdelhamed (containing no third-party trademarks, logos, or recognizable people)
  * License: Public Domain / CC0 1.0 Universal (https://creativecommons.org/publicdomain/zero/1.0/)
