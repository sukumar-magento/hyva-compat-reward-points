# Mage2Expert Reward Points – Hyvä Compatibility

Makes [Mage2Expert Reward Points](https://magentoexpert.co.in/extensions/reward-points.html) work on stores
that use the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features, admin settings, earning and spending rules, balances,
emails and totals. Its storefront uses RequireJS/jQuery widgets, Luma styles and Luma-only blocks. This module
adds Hyvä (Alpine.js + Tailwind CSS) versions of the storefront parts. They post to the base module's own
controllers.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Reward Points](https://magentoexpert.co.in/extensions/reward-points.html)
  (`mage2expert/module-reward-points`) 1.x
- Hyvä Theme with `hyva-themes/magento2-compat-module-fallback`

## Installation

```bash
composer require mage2expert/hyva-compat-reward-points
bin/magento setup:upgrade
bin/magento setup:di:compile          # production mode
bin/magento hyva:config:generate
```

Then rebuild your Hyvä theme's CSS so the module's Tailwind classes are included:

```bash
cd app/design/frontend/<Vendor>/<theme>/web/tailwind
npm run build
```

In production mode, finish with `bin/magento setup:static-content:deploy` and `bin/magento cache:flush`.

## What it supports on Hyvä

Everything configured under **Stores → Configuration → Magento Expert → Reward Points**:

- **Product page:** "Earn X Points by purchasing this product." inside the product info card
- **Product lists:** "Earn X Points" badge under the price (Hyvä renders list prices with its own view model,
  so the base module's listing plugin does not reach it)
- **Cart:** the balance banner, and the "Use Reward Points" block in the cart summary to apply or remove points
  (minimum and maximum checked in the browser and by the base module); it keeps working after Hyvä's AJAX
  cart updates
- **Cart totals:** reward points discount row in Hyvä's cart totals, using the base module's sort order
- **My Account → My Reward Points:** balance, value and transaction history in Hyvä's account layout
- No RequireJS, jQuery or `x-magento-init` output from the module on Hyvä pages, and works with Hyvä's
  Content Security Policy (strict CSP) mode

Hyvä Default Theme uses the Luma checkout, where the base module's own reward points form and totals keep
working. Hyvä Checkout is not covered by this module.

## How it works

The module registers with Hyvä's compatibility module fallback, so on Hyvä themes its templates replace the
base module's templates with the same path. Layout files use Hyvä's `hyva_` prefixed layout handles, so they
only apply to Hyvä themes. Two small plugins on Hyvä view models add the product list badge (rendered by the
base module's block) and give the reward points total its sort order in Hyvä's cart totals. Luma themes keep
using the base module unchanged.

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
