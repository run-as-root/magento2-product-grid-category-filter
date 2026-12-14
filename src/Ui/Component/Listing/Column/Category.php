<?php

declare(strict_types=1);

namespace RunAsRoot\ProductGridCategoryFilter\Ui\Component\Listing\Column;

use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\Collection as ProductCollection;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;
use Magento\Ui\DataProvider\AbstractDataProvider;

/**
 * Shows the categories each product on the current grid page is assigned to.
 */
class Category extends Column
{
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    public function prepareDataSource(array $dataSource): array
    {
        if (empty($dataSource['data']['items'])) {
            return $dataSource;
        }

        $dataProvider = $this->getContext()->getDataProvider();
        /** @var object|null $products The product grid's collection is EAV, not the documented DB collection. */
        $products = $dataProvider instanceof AbstractDataProvider ? $dataProvider->getCollection() : null;
        if (!$products instanceof ProductCollection) {
            return $dataSource;
        }

        // Direct assignments from catalog_category_product, not the anchor index with its parent categories.
        $products->addCategoryIds();
        $names = $this->getCategoryNames($products);
        $fieldName = $this->getName();

        foreach ($dataSource['data']['items'] as &$item) {
            $product = $products->getItemById($item['entity_id']);
            $labels = [];
            foreach ($product ? (array)$product->getCategoryIds() : [] as $categoryId) {
                if (!isset($names[$categoryId])) {
                    continue;
                }

                $labels[] = $names[$categoryId];
            }
            sort($labels, SORT_NATURAL | SORT_FLAG_CASE);
            $item[$fieldName] = implode(', ', $labels);
        }

        return $dataSource;
    }

    /**
     * Loads the names of all categories on the page in one query, in the grid's store view.
     *
     * @return array<int|string, string>
     */
    private function getCategoryNames(ProductCollection $products): array
    {
        $categoryIds = [];
        foreach ($products->getItems() as $product) {
            foreach ((array)$product->getCategoryIds() as $categoryId) {
                $categoryIds[$categoryId] = $categoryId;
            }
        }

        if ($categoryIds === []) {
            return [];
        }

        $categories = $this->categoryCollectionFactory->create()
            ->setStoreId((int)$products->getStoreId())
            ->addIdFilter(array_values($categoryIds))
            ->addNameToResult();

        $names = [];
        /** @var \Magento\Catalog\Model\Category $category */
        foreach ($categories as $category) {
            $names[$category->getId()] = (string)$category->getName();
        }

        return $names;
    }
}
