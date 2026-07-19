<?php
require_once __DIR__ . '/../controllers/CategoryController.php';
require_once __DIR__ . '/../classes/DatabaseTable.php';
use PHPUnit\Framework\TestCase;

class CategoryControllerTest extends TestCase {
    public function testListCategoriesReturnsMockedData() {
        $mockTable = $this->createMock(DatabaseTable::class);
        $mockTable->method('findAll')->willReturn([['id' => 1, 'name' => 'Sales']]);
        
        $controller = new CategoryController($mockTable);
        $result = $controller->listCategories();
        $this->assertEquals('Sales', $result[0]['name']);
    }

    public function testSaveCategoryCallsInsertOnMockDatabase() {
        $mockTable = $this->createMock(DatabaseTable::class);
        $mockTable->expects($this->once())->method('insert')->willReturn(true);
        
        $controller = new CategoryController($mockTable);
        $this->assertTrue($controller->saveCategory(['name' => 'IT']));
    }

    public function testDeleteCategoryCallsDeleteOnMockDatabase() {
        $mockTable = $this->createMock(DatabaseTable::class);
        $mockTable->expects($this->once())->method('delete')->with(1)->willReturn(true);
        
        $controller = new CategoryController($mockTable);
        $this->assertTrue($controller->deleteCategory(1));
    }
}