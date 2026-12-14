# Product Grid Category Filter for Magento 2

<p>
  <picture>
    <source media="(prefers-reduced-motion: no-preference)" srcset="docs/images/category-filter-hero.svg">
    <img src="docs/images/category-filter-hero.png" alt="run_as_root Product Grid Category Filter narrowing the Magento product grid to the Bags branch" width="1280">
  </picture>
</p>

[![Test Extension](https://github.com/run-as-root/magento2-product-grid-category-filter/actions/workflows/test_extension.yml/badge.svg)](https://github.com/run-as-root/magento2-product-grid-category-filter/actions/workflows/test_extension.yml)
[![Packagist](https://img.shields.io/packagist/v/run-as-root/magento2-product-grid-category-filter?label=Packagist)](https://packagist.org/packages/run-as-root/magento2-product-grid-category-filter)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENCE)

Filter the Magento Admin product grid by category and see each product’s categories at a glance. The module adds a **Categories** filter with a searchable category tree and a **Categories** column to **Catalog → Products**.

[Install](#installation) · [Usage](#usage) · [Screenshots](#screenshots) · [Compatibility](#compatibility) · [Contribute](#contributing)

## Requirements

- **PHP 8.1+** and **Magento Open Source 2.4.4+** or a compatible **Mage-OS** release. [CI](.github/workflows/test_extension.yml) runs [Graycore’s Check Extension](https://github.com/graycoreio/github-actions-magento2) workflow against every currently supported Magento release, plus PHPStan, PHPCS, PHPMD and unit tests on PHP 8.2–8.5.

## Installation

```bash
composer require run-as-root/magento2-product-grid-category-filter
bin/magento module:enable RunAsRoot_ProductGridCategoryFilter
bin/magento setup:upgrade
```

In production, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy` during deployment. The module has no configuration.

## Usage

Open **Catalog → Products → Filters → Categories**.

- **Search** the tree by name. Results show each category’s path, so you can tell categories with the same name apart.
- **Tick** a category to match products assigned directly to it.
- **Select all** on a branch ticks the category and all its descendants. **Clear all** removes them again.
- A product matches if it is assigned to any selected category. Products in several selected categories appear only once.

The **Categories** column lists the categories each product is assigned to directly, sorted by name. When you filter the grid by a store view, the column uses that store view’s category names. You can’t sort the grid by this column.

You can combine the category filter with the other grid filters, for example a store view.

## Screenshots

<details open>
<summary>View the category tree, search and filtered grid</summary>

### Select a branch

![Categories filter with the Bags branch ticked, including Backpacks and Totes](docs/images/admin-category-tree.png)

### Search the tree

![Searching the category tree for “back” finds Backpacks under Default Category / Bags](docs/images/admin-category-search.png)

### Filtered grid

![Product grid filtered to Bags, Backpacks and Totes, showing three products with their categories](docs/images/admin-filtered-grid.png)

</details>

The screenshots show Magento Open Source 2.4.9 with synthetic demo products.

## Compatibility

The module replaces `Magento\Catalog\Ui\DataProvider\Product\ProductDataProvider` with a preference to add the category filter. Another extension with a preference for the same class conflicts with it. Extensions that use plugins on that class keep working.

Mage-OS proposes a native version of this feature in [mage-os/mageos-magento2#548](https://github.com/mage-os/mageos-magento2/pull/548). Once your Mage-OS release includes it, disable this module, because both define the same grid components.

## Contributing

Issues and pull requests are welcome. Before you open a pull request, run the checks CI runs:

```bash
composer install
composer test
composer phpstan
composer sniffer
composer mess-detector
```

## License

[MIT](LICENCE) © run_as_root GmbH
