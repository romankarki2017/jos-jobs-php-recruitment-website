<?php
class CategoryController {
    private $categoriesTable;

    public function __construct($categoriesTable) {
        $this->categoriesTable = $categoriesTable;
    }

    public function listCategories() {
        return $this->categoriesTable->findAll();
    }

    public function saveCategory($categoryData) {
        return $this->categoriesTable->insert($categoryData);
    }

    public function deleteCategory($id) {
        return $this->categoriesTable->delete($id);
    }
}