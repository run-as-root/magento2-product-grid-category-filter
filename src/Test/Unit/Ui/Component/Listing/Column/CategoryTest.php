<?php

declare(strict_types=1);

namespace RunAsRoot\ProductGridCategoryFilter\Test\Unit\Ui\Component\Listing\Column;

use ArrayIterator;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Category\Collection as CategoryCollection;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\Collection as ProductCollection;
use Magento\Framework\DataObject;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\DataProvider\AbstractDataProvider;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use RunAsRoot\ProductGridCategoryFilter\Ui\Component\Listing\Column\Category;

final class CategoryTest extends TestCase
{
    private Category $sut;
    private ContextInterface|MockObject $contextMock;
    private CategoryCollectionFactory|MockObject $categoryCollectionFactoryMock;
    private ProductCollection|MockObject $productCollectionMock;

    public function setUp(): void
    {
        $this->contextMock = $this->createMock(ContextInterface::class);
        $this->categoryCollectionFactoryMock = $this->createMock(CategoryCollectionFactory::class);
        $this->productCollectionMock = $this->createMock(ProductCollection::class);

        $dataProviderMock = $this->createMock(AbstractDataProvider::class);
        $dataProviderMock->method('getCollection')->willReturn($this->productCollectionMock);
        $this->contextMock->method('getDataProvider')->willReturn($dataProviderMock);

        $this->sut = new Category(
            $this->contextMock,
            $this->createMock(UiComponentFactory::class),
            $this->categoryCollectionFactoryMock,
            [],
            [ 'name' => 'category_id' ]
        );
    }

    public function test_it_lists_directly_assigned_categories_in_the_store_view(): void
    {
        $products = [
            10 => $this->getProductMock([ 4, 15 ]),
            11 => $this->getProductMock([ 5 ]),
            12 => $this->getProductMock([]),
        ];
        $this->productCollectionMock->expects($this->once())->method('addCategoryIds');
        $this->productCollectionMock->method('getItems')->willReturn($products);
        $this->productCollectionMock->method('getItemById')->willReturnCallback(
            static fn ($id) => $products[(int)$id] ?? null
        );
        $this->productCollectionMock->method('getStoreId')->willReturn(1);

        $categoryCollectionMock = $this->createMock(CategoryCollection::class);
        $categoryCollectionMock->expects($this->once())->method('setStoreId')->with(1)->willReturnSelf();
        $categoryCollectionMock->expects($this->once())
            ->method('addIdFilter')
            ->with([ 4, 15, 5 ])
            ->willReturnSelf();
        $categoryCollectionMock->method('addNameToResult')->willReturnSelf();
        $categoryCollectionMock->method('getIterator')->willReturn(new ArrayIterator([
            new DataObject([ 'id' => 4, 'name' => 'Rucksacks' ]),
            new DataObject([ 'id' => 5, 'name' => 'Totes' ]),
            new DataObject([ 'id' => 15, 'name' => 'Sale' ]),
        ]));
        $this->categoryCollectionFactoryMock->expects($this->once())
            ->method('create')
            ->willReturn($categoryCollectionMock);

        $result = $this->sut->prepareDataSource([
            'data' => [
                'items' => [
                    [ 'entity_id' => '10' ],
                    [ 'entity_id' => '11' ],
                    [ 'entity_id' => '12' ],
                ],
            ],
        ]);

        $this->assertSame('Rucksacks, Sale', $result['data']['items'][0]['category_id']);
        $this->assertSame('Totes', $result['data']['items'][1]['category_id']);
        $this->assertSame('', $result['data']['items'][2]['category_id']);
    }

    public function test_it_skips_the_category_query_without_assignments(): void
    {
        $products = [ 10 => $this->getProductMock([]) ];
        $this->productCollectionMock->method('getItems')->willReturn($products);
        $this->productCollectionMock->method('getItemById')->willReturn($products[10]);
        $this->categoryCollectionFactoryMock->expects($this->never())->method('create');

        $result = $this->sut->prepareDataSource([ 'data' => [ 'items' => [ [ 'entity_id' => '10' ] ] ] ]);

        $this->assertSame('', $result['data']['items'][0]['category_id']);
    }

    public function test_it_leaves_an_empty_page_untouched(): void
    {
        $this->productCollectionMock->expects($this->never())->method('addCategoryIds');

        $dataSource = [ 'data' => [ 'items' => [] ] ];

        $this->assertSame($dataSource, $this->sut->prepareDataSource($dataSource));
    }

    private function getProductMock(array $categoryIds): Product|MockObject
    {
        $product = $this->createMock(Product::class);
        $product->method('getCategoryIds')->willReturn($categoryIds);

        return $product;
    }
}
