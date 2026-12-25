=== Talab Mubasher ===
Contributors: elalmy111
Requires at least: 6.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight, RTL-first block theme for cash on delivery stores and single-product landing pages on WooCommerce. Arabic translation included.

== Description ==

**Talab Mubasher** ("direct order" in Arabic) is a Full Site Editing block theme for cash on delivery (COD) stores and single-product landing pages on WooCommerce, developed by [Ahmed Abdelhamed](https://ahmed-abdelhamed.com/).

It is designed right-to-left first, with logical CSS properties, so it works in both RTL and LTR languages. The original texts are in English and a complete Arabic translation is bundled: on a site set to Arabic, the whole theme is shown in Arabic. It uses `theme.json` version 3 and loads block CSS only when a block is used.

For a visual walkthrough and examples, visit the [Talab Mubasher page](https://ahmed-abdelhamed.com/talab-mubasher/).

= Main features =

* **5 full page patterns:** store front page, beauty and care, electronics, fashion (with a size guide from M to 3XL), and an advertorial for social media campaigns.
* **Focused templates:** store front page, single product landing page without menus, distraction-free checkout page, advertorial, and editable WooCommerce templates including the order confirmation page.
* **Pattern library (18 visible patterns and 9 structural ones):** single product hero, quantity bundles, trust badges, comparison, customer reviews, FAQ with the `core/details` block, direct order box, order confirmation and store policies.
* **Block styles:** sale badge, soft badge, struck-through price, featured bundle card, customer review card, checkmark list and more.
* **6 color schemes and 3 locally hosted Arabic fonts:** Cairo, Tajawal and IBM Plex Sans Arabic in WOFF2 format, with no external requests.
* **Mobile sticky buy bar** on WooCommerce product pages, with keyboard support.
* **Accessible announcement bar:** pauses on hover and focus, has a pause button, and respects `prefers-reduced-motion`.
* **Optional quick-start page** under Appearance > Talab Mubasher, with no redirects or admin notices.

= Before you launch your store =

* Prices, customer reviews and policy texts in the patterns are **demo content**. Replace them with your real store details before publishing.
* The theme does not include an order form. The "Direct order box" links to the WooCommerce checkout page when it exists, and you can add the WooCommerce Checkout block or the shortcode of any cash on delivery plugin to it.

== Installation ==

1. Go to Appearance > Themes > Add New Theme.
2. Search for **Talab Mubasher** or upload `talab-mubasher.zip`.
3. Click **Install**, then **Activate**.
4. Open Appearance > Talab Mubasher for quick links to the Site Editor, colors and fonts.

== Frequently Asked Questions ==

= How do I set up the store front page? =
Add a new page, choose the pattern "Full page: Store front page", and select the template "Store front page (full header and footer)". Then select that page under Settings > Reading > Your homepage displays > A static page.

= How do I create a single-product landing page? =
Add a new page, choose one of the patterns in the category "Talab Mubasher: Full landing pages", and select the template "Single product landing page (no menus)".

= Does the theme work without WooCommerce? =
Yes. Blog and landing pages work without it. The WooCommerce templates are hidden in the Site Editor until WooCommerce is active.

= How do I change the footer links? =
The quick links in the footer are a Navigation block. Open the footer in the Site Editor and choose the menu you want. The policies column lists your published privacy policy page, the WooCommerce terms and refund pages, and a page with the slug `policies` if you have one.

= How do I add a cash on delivery form to the order box? =
Open the page in the editor, click inside the "Direct order box" and add the WooCommerce Checkout block or the Shortcode block of your cash on delivery plugin.

= Are the fonts loaded from external servers? =
No. All font files are in `assets/fonts/`.

== Changelog ==

= 1.0.2 =
* Fixed seven Image blocks that failed block validation in patterns.
* Renamed the palette color slug `border` to `outline`, so text inside bordered blocks keeps its readable color.
* Replaced `front-page.html` with a selectable "Store front page" template and a full page pattern, so Settings > Reading is respected.
* The WooCommerce templates are hidden while WooCommerce is inactive.
* Original strings are now in English, with a bundled Arabic translation.
* Added the SIL Open Font License text and copyright notice of each font.
* The footer uses a Navigation block, and links to policy, shop and checkout pages are only printed when those pages exist.
* Removed unused icon files and updated the "Tested up to" version.

= 1.0.1 =
* Added the `Stable tag` header to readme.txt.
* Declared support for `custom-logo`, `post-thumbnails` and `custom-colors` in functions.php.

= 1.0.0 =
* Initial release.

== Copyright ==

Talab Mubasher WordPress Theme, Copyright 2026 Ahmed Abdelhamed.
Talab Mubasher is distributed under the terms of the GNU GPLv2 or later.

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 2 of the License, or (at your option) any later version.

== Resources & Third-Party Credits ==

All bundled fonts, icons, and demonstration images are licensed under GPL-compatible licenses:

* **Cairo Font**
  * Author: Mohamed Gaber (Gartype)
  * Copyright 2009 The Cairo Project Authors (https://github.com/Gue3bara/Cairo)
  * Source: https://fonts.google.com/specimen/Cairo
  * License: SIL Open Font License, Version 1.1 (https://openfontlicense.org/)
  * License text: assets/fonts/OFL-cairo.txt

* **Tajawal Font**
  * Author: Boutros International
  * Copyright 2018 Boutros International. (http://www.boutrosfonts.com)
  * Source: https://fonts.google.com/specimen/Tajawal
  * License: SIL Open Font License, Version 1.1 (https://openfontlicense.org/)
  * License text: assets/fonts/OFL-tajawal.txt

* **IBM Plex Sans Arabic Font**
  * Author: Mike Abbink, Bold Monday, IBM Corp.
  * Copyright © 2017 IBM Corp. with Reserved Font Name "Plex"
  * Source: https://fonts.google.com/specimen/IBM+Plex+Sans+Arabic
  * License: SIL Open Font License, Version 1.1 (https://openfontlicense.org/)
  * License text: assets/fonts/OFL-ibm-plex-sans-arabic.txt

* **Trust badge icons (inline SVG data URIs in `style.css`)**
  * Author: Ahmed Abdelhamed (hand-authored SVG paths created specifically for Talab Mubasher)
  * License: GNU General Public License v2 or later (GPL-2.0-or-later)

* **Demonstration Product Images (`assets/images/hero-skincare.jpg`, `prod-electronics.jpg`, `prod-perfume.jpg`, `prod-fashion.jpg`)**
  * Source: Original unbranded studio product visuals AI-generated via Google Gemini Image Generation specifically for Talab Mubasher by Ahmed Abdelhamed (containing no third-party trademarks, logos, or recognizable people)
  * License: Public Domain / CC0 1.0 Universal (https://creativecommons.org/publicdomain/zero/1.0/)
