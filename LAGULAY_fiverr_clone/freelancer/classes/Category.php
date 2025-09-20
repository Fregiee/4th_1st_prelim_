<?php
require_once 'Database.php';

class Category extends Database {

    public function getCategories() {
        $sql = "SELECT * FROM categories";
        return $this->executeQuery($sql);
    }

    public function createCategory($name) {
        $sql = "INSERT INTO categories (category_name) VALUES (?)";
        return $this->executeNonQuery($sql, [$name]);
    }

    public function getSubcategoriesByCategory($category_id) {
        $sql = "SELECT * FROM subcategories WHERE category_id = ?";
        return $this->executeQuery($sql, [$category_id]);
    }

    public function createSubcategory($subcategory_name, $category_id) {
        $sql = "INSERT INTO subcategories (subcategory_name, category_id) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$subcategory_name, $category_id]);
    }
}
