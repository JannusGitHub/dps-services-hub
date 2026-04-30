<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController {
    private $db;
    private $productModel;

    public function __construct($db) {
        $this->productModel = new Product($db);
    }

    public function getProductModel() {
        return $this->productModel;
    }

    public function listProducts() {
        $products = $this->productModel->getAllProducts();
        include 'views/products.php';
    }

    public function addProduct($name, $logo) {
        $this->productModel->addProduct($name, $logo);
        header('Location: index.php?action=products&notif=add');
    }

    public function editProduct($id) {
        $products = $this->productModel->getAllProducts();
        $product = $this->productModel->getProductByUUId($id);
        include 'views/products.php';
    }

    public function updateProduct($name, $logo, $uuid) {
        if (isset($_POST['product_name'])) {
            print_r($_POST);
            $name = $_POST['product_name'];
            $logo = $_POST['uploaded_file'] ?? '';
            $this->productModel->updateProduct($name, $logo, $uuid);
            header('Location: index.php?action=products&notif=update');
        }
    }

    public function deleteProduct($id) {
        $this->productModel->deleteProduct($id);
        header('Location: index.php?action=products&notif=deleted');
    }

    public function getAllProducts() {
        $products = $this->productModel->getAllProducts();
        return $products;
    }
}
