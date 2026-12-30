# WP Persian Toolkit

A small, opt-in toolkit for Persian-language WordPress sites. Its goal is to make common localization and typography fixes predictable without replacing translations, modifying database content, or editing theme files.

**Status:** 0.1.0 initial development preview — not yet verified on a live WordPress installation. Use a staging site first.

## Features
- Persian, Arabic-Indic and Latin digit conversion via the explicit `[wptk_digits]` shortcode and a standalone PHP utility.
- Optional font-family selection for the public site and the dashboard (Tahoma, Vazirmatn, Yekan Bakh or theme defaults).
- Optional `wptk-rtl`, `wptk-ltr` and `wptk-isolate` CSS helper classes for mixed Persian and English content.
- Optional fallback translations for selected untranslated WooCommerce labels, preserving existing translations.
- Settings page in Persian or English, with all optional features disabled by default.
- No analytics, bundled proprietary fonts, external requests or automatic modifications to product prices, order totals, phone numbers, stored content or checkout fields.

The font selection sets a CSS family; it does not install or download a font. Load any licensed font through your theme before selecting it. Explicit theme or page-builder CSS may override inherited typography. RTL helper classes apply only when enabled and assigned to your own element.

## Installation
1. Download the source archive, extract it, and place the `wp-persian-toolkit` folder in `wp-content/plugins/`, or upload a ZIP containing that folder in **Plugins → Add New → Upload Plugin**.
2. Activate WP Persian Toolkit.
3. Go to **Settings → WP Persian Toolkit** and enable only the features you need.

Minimum target: WordPress 6.4, PHP 7.4. WooCommerce is optional. Multisite network configuration is not supported in this preview.

## Usage
```text
[wptk_digits]12345[/wptk_digits]
[wptk_digits to="en"]۱۲۳۴۵[/wptk_digits]
```
The shortcode returns plain escaped text, not nested HTML. It changes digits only, not separators, values or currency.

## Developer checks
```sh
find . -name '*.php' -exec php -l {} \;
php tests/formatting-test.php
```

Integration testing on a staging site is still needed before the first stable release. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License
GPL-2.0-or-later; see [LICENSE](LICENSE). Font files are not included.
