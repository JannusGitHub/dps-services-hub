<?php
require_once __DIR__ . '/../models/Brand.php';

class BrandController {
    private $db;
    private $brandModel;

    public function __construct($db) {
        $this->brandModel = new Brand($db);
    }

    public function getbrandModel() {
        return $this->brandModel;
    }

    public function listBrands() {
        $brands = $this->brandModel->getAllBrands();
        include 'views/brands.php';
    }

    public function addBrand($name, $description) {
        $this->brandModel->addBrand($name, $description);
        header('Location: index.php?action=brands&notif=add');
    }

    public function editBrand($id) {
        $brands = $this->brandModel->getAllBrands();
        $brand = $this->brandModel->getBrandByUUId($id);
        include 'views/brands.php';
    }

    public function updateBrand($id, $name, $description) {
        if (isset($_POST['brand_name'])) {
            $name = $_POST['brand_name'];
            $updateResult = $this->brandModel->updateBrand($name, $description, $id);
            header('Location: index.php?action=brands&notif=update');
        }
    }

    public function deleteBrand($id) {
        $this->brandModel->deleteBrand($id);
        header('Location: index.php?action=brands&notif=deleted');
    }

    public function getAllBrands() {
        $brands = $this->brandModel->getAllBrands();
        return $brands;
    }
}
