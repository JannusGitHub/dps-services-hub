<?php
define('BASE_PATH', __DIR__);
define('ADMIN_PATH', BASE_PATH . '/a3b185f1-35fd-42d6-b476-028c3b779289');
require_once ADMIN_PATH . '/config/config.php';
require_once ADMIN_PATH . '/controllers/PageController.php';
require_once ADMIN_PATH . '/controllers/CardController.php';
require_once ADMIN_PATH . '/controllers/SectionController.php';
require_once ADMIN_PATH . '/controllers/PackageController.php';
require_once ADMIN_PATH . '/controllers/ServiceGroupController.php';
require_once ADMIN_PATH . '/controllers/ProductController.php';
require_once ADMIN_PATH . '/controllers/BrandController.php';

$db = getDB();
$sg = new ServiceGroupController($db);
$prod = new ProductController($db);
$b = new BrandController($db);
$p = new PackageController($db);
//$service_group = $sg->getSGModel()->getAllServiceGroup();
//$products = $prod->getProductModel()->getAllProducts();
//$brands = $b->getbrandModel()->getAllBrands(); 
//$packages = $p->getPackageModel()->getAllPackages($limit, $offset, $productIds, $serviceIds, $brandIds, $search);

$action = isset($_POST['action']) ? $_POST['action'] : '';
switch ($action) {
    case 'get_secondFilter':
        $filter_type = $_POST['filter_type'];
        $service_id = $_POST['service_id'];
        if ($filter_type == 'By product') {
            $filters = $prod->getProductModel()->getProductService($service_id);
        } else {
            $filters = $b->getbrandModel()->getBrandsByService($service_id);
        }
        $output = '';
        foreach ($filters as $each_filter) {
            if ($filter_type == 'By product') {
                $output .= '<div class="dropdown-submenu"><a class="dropdown-item" data-filter="By type" data-service-id="' . $service_id .'" data-filter-id="' . $each_filter['product_id'] .'" href="#">' . $each_filter['product_name']. ' <i class="fas fa-chevron-right"></i></a></div>';
            } else {
                $output .= '<div class="dropdown-submenu"><a class="dropdown-item" data-filter="By product" data-service-id="' . $service_id .'" data-filter-id="' . $each_filter['brand_id'] .'" href="#">' . $each_filter['brand_name']. ' <i class="fas fa-chevron-right"></i></a></div>';
            }
        }
        echo $output;
        break;
    case 'get_thirdFilter':
        $filter_type = $_POST['filter_type'];
        $filter_id = $_POST['filter_id'];
        $service_id = $_POST['service_id'];
        if ($filter_type == 'By product') {
            $filters = $prod->getProductModel()->getProductByServiceAndBrand($service_id, $filter_id);
        } else {
            $filters = $b->getbrandModel()->getBrandsByServiceAndProduct($service_id, $filter_id);
        }
        $output = '';
        foreach ($filters as $each_filter) {
            if ($filter_type == 'By product') {
                $output .= '<div class="dropdown-submenu"><a class="dropdown-item" data-service-id="' . $service_id .'" data-type-id="' . $filter_id .'" data-product-id="' . $each_filter['product_id'] .'" href="#">' . $each_filter['product_name']. ' <i class="fas fa-chevron-right"></i></a></div>';
            } else {
                $output .= '<div class="dropdown-submenu"><a class="dropdown-item" data-service-id="' . $service_id .'" data-product-id="' . $filter_id .'" data-type-id="' . $each_filter['brand_id'] .'" href="#">' . $each_filter['brand_name']. ' <i class="fas fa-chevron-right"></i></a></div>';
            }
        }
        echo $output;
        break;
    case 'get_packageList':
        $service_id = $_POST['service_id'];
        $product_id = $_POST['product_id'];
        $type_id = $_POST['type_id'];
        $service = $sg->getSGModel()->getServiceGroupById($service_id);
        $packages = $p->getPackageModel()->getPackagesByServiceProductBrand($service_id, $product_id, $type_id);

        $output = '';
        
        $output .= '
            <div class="title">' . $service['service_name'] . '</div>
            <div class="description">' . $service['service_description'] . '</div>
            <hr class="dropdown-divider">
            <div class="row items-container">
        ';
        if($service_id == 1) {
            $output .= '
                <div class="col-md-4">
                    <a href="overview.php" targe="_blank">
                        <div class="link-title">Overview</div>
                    </a>
                    <div class="link-description"></div>
                </div>
            ';
        }
        
        foreach ($packages as $each_package) {
            $output .= '
                <div class="col-md-4">
					<a href="package.php?id=' . $each_package['package_uuid'] .'" targe="_blank">
                        <div class="link-title">
                            ' . $each_package['package_name'] . '
                        </div>
                    </a>
					<div class="link-description"></div>
				</div>
            ';
        }				
        $output .= '</div>';				
        echo $output;
        break;
    default:
        echo json_encode(["error" => "Invalid action"]);
        break;
}
?>
