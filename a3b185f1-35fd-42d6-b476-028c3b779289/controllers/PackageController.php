<?php
require_once __DIR__ . '/../models/Package.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Brand.php';
require_once __DIR__ . '/../models/ServiceGroup.php';

class PackageController {
    private $db;
    private $packageModel;
    private $productModel;
    private $brandModel;
    private $servicegroupModel;

    public function __construct($db) {
        $this->db = $db;
        $this->packageModel = new Package($this->db);
        $this->productModel = new Product($this->db);
        $this->brandModel = new Brand($this->db);
        $this->servicegroupModel = new ServiceGroup($this->db);
    }

    public function getPackageModel() {
        return $this->packageModel;
    }

    public function listPackages() {
        $products = $this->productModel->getAllProducts();
        $brands = $this->brandModel->getAllBrands();
        $packages = $this->packageModel->getAllPackages(0);
        $servicegroup = $this->servicegroupModel->getAllServiceGroup();
        $accountable_leader_list = $this->packageModel->getMemberByType('accountable leader');
        $pm_list = $this->packageModel->getMemberByType('pm');
        $pmo_owner_list = $this->packageModel->getMemberByType('pmo owner');
        $consulting_owner_list = $this->packageModel->getMemberByType('consulting owner');
        include 'views/packages.php';
    }

    public function addPackage($name, $product, $brand, $service_group, $package_artefact, $package_flyer, $leader, $pmo, $consultant) {
        try {
            $result = $this->packageModel->addPackage(
                $name,
                $product,
                $brand,
                $service_group,
                $package_artefact,
                $package_flyer,
                $leader,
                $pmo,
                $consultant
            );
            header('Location: index.php?action=packages&notif=add');
            exit();
        } catch (Exception $e) {
            error_log('Error adding package: ' . $e->getMessage());
            $_SESSION['error'] = 'Failed to add package. Please try again.';
            header('Location: index.php?action=packages');
            exit();
        }
    }

    public function editPackage($id) {
        $packages = $this->packageModel->getAllPackages(0);
        $products = $this->productModel->getAllProducts();
        $brands = $this->brandModel->getAllBrands();
        $servicegroup = $this->servicegroupModel->getAllServiceGroup();
        $package = $this->packageModel->getPackageByUUId($id);
        $accountable_leader_list = $this->packageModel->getMemberByType('accountable leader');
        $pm_list = $this->packageModel->getMemberByType('pm');
        $pmo_owner_list = $this->packageModel->getMemberByType('pmo owner');
        $consulting_owner_list = $this->packageModel->getMemberByType('consulting owner');
        include 'views/packages.php';
    }

    public function updatePackage($uuid, $name, $product, $brand, $service_package, $package_artefact, $package_flyer, $leader, $pmo, $consultant) {
        if (isset($_POST['package_name'])) {
            echo $this->packageModel->updatePackage($uuid, $name, $product, $brand, $service_package, $package_artefact, $package_flyer, $leader, $pmo, $consultant);
            header('Location: index.php?action=packages&notif=update');
        }
    }

    public function deletePackage($id) {
        $this->packageModel->deletePackage($id);
        header('Location: index.php?action=packages&notif=deleted');
    }

    public function getMember($name, $type) {
        $this->packageModel->getMember($name, $type);
    }
}
