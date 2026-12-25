# Talab Mubasher — طلب مباشر

[![WordPress.org version](https://img.shields.io/wordpress/theme/v/talab-mubasher?label=WordPress.org&logo=wordpress)](https://wordpress.org/themes/talab-mubasher/)
[![Release](https://img.shields.io/github/v/release/elalmy/talab-mubasher)](https://github.com/elalmy/talab-mubasher/releases/latest)
[![CI](https://github.com/elalmy/talab-mubasher/actions/workflows/ci.yml/badge.svg)](https://github.com/elalmy/talab-mubasher/actions/workflows/ci.yml)
![WordPress 6.6+](https://img.shields.io/badge/WordPress-6.6%2B-21759b)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777bb4)
[![License: GPL v2 or later](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](LICENSE)

An Arabic-first block theme for cash-on-delivery stores and single-product landing pages on WooCommerce.

**[WordPress.org](https://wordpress.org/themes/talab-mubasher/)** · **[Product page](https://ahmed-abdelhamed.com/en/talab-mubasher/)** · **[All my products](https://ahmed-abdelhamed.com/en/products/)** · **[About the author](https://ahmed-abdelhamed.com/en/about/)**

<a href="https://ahmed-abdelhamed.com/en/talab-mubasher/"><img src="screenshot.png" alt="Talab Mubasher — طلب مباشر"></a>

## Why this theme

Most cash-on-delivery stores end up with a heavy page builder and an English theme flipped to RTL. Talab Mubasher starts from Arabic: logical CSS properties, native blocks and fonts served from your own site.

## Features

- **Four full landing pages** (beauty, electronics, fashion and an advertorial) plus a store front page.
- **27 patterns**, 18 of them in the inserter: hero, quantity bundles, trust badges, reviews, FAQ, order box and store policies.
- **WooCommerce templates** for product, shop, checkout and order confirmation, editable in the Site Editor and hidden while WooCommerce is inactive.
- **6 colour styles and 3 local Arabic fonts:** Cairo, Tajawal and IBM Plex Sans Arabic.
- **English source with a bundled Arabic translation.**
- **Mobile sticky buy bar** on product pages.
- **Accessible details:** a pausable announcement bar, `prefers-reduced-motion` support and WCAG AA colour contrast.

## Installation

**From WordPress.org:** in your dashboard open **Appearance → Themes → Add New**, search for **Talab Mubasher**, then install and activate it. You can also use WP-CLI:

```bash
wp theme install talab-mubasher --activate
```

**From GitHub:** download `talab-mubasher.zip` from the [latest release](https://github.com/elalmy/talab-mubasher/releases/latest), upload it under **Appearance → Themes → Add New → Upload Theme**, then activate it.

Requires WordPress 6.6+ and PHP 7.4+.

## Structure

```text
theme.json    Design tokens and settings (version 3)
templates/    Block templates, including WooCommerce
parts/        Headers and footers
patterns/     Patterns and landing pages
styles/       Colour, typography and section variations
languages/    POT file and the Arabic translation
```

Prices, reviews and policies inside the patterns are sample content. Replace them with your store's real details before you publish.

## Privacy and external services

The theme loads no external fonts or scripts. Font, icon and image credits are in [`readme.txt`](readme.txt).

## بالعربي

<div dir="rtl">

قالب بلوكات عربي مجاني وخفيف لمتاجر الدفع عند الاستلام وصفحات هبوط المنتج الواحد على ووكومرس، من غير Elementor وبخطوط عربية محلية.

- [حمّل القالب من WordPress.org](https://wordpress.org/themes/talab-mubasher/)
- [الصفحة الرسمية والشرح: طلب مباشر](https://ahmed-abdelhamed.com/talab-mubasher/)
- [كل المنتجات والإضافات اللي بنيتها](https://ahmed-abdelhamed.com/products/)
- [عن أحمد عبد الحميد](https://ahmed-abdelhamed.com/about/)

</div>

## Author

Built by **[Ahmed Abdelhamed](https://ahmed-abdelhamed.com/en/about/)**, a media buyer and WordPress developer. This theme is one of the [products and free tools](https://ahmed-abdelhamed.com/en/products/) I build from problems I meet in client work.

Found a bug or have an idea? [Open an issue](https://github.com/elalmy/talab-mubasher/issues). For guides and details, see the [Talab Mubasher page](https://ahmed-abdelhamed.com/en/talab-mubasher/).

## License

[GPL-2.0-or-later](LICENSE). Changes are listed in [CHANGELOG.md](CHANGELOG.md).
