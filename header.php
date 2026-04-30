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
    require_once ADMIN_PATH . '/controllers/UserController.php';

    $db = getDB();

    $sg = new ServiceGroupController($db);
    $prod = new ProductController($db);
    $b = new BrandController($db);
    $p = new PackageController($db);
    $u = new UserController($db);
    $service_group = $sg->getSGModel()->getAllServiceGroup();
    $products = $prod->getProductModel()->getAllProducts();
    $brands = $b->getbrandModel()->getAllBrands();
    //$users = $sg->getUserModel()->getAllUsers();


    $productIds = $_GET['product'] ?? [];
    $serviceIds = $_GET['service'] ?? [];
    $brandIds = $_GET['brand'] ?? [];
    $search = trim($_GET['search'] ?? '');
     
    $limit = 100;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $offset = ($page - 1) * $limit;
    $packages = $p->getPackageModel()->getAllPackages($limit, $offset, $productIds, $serviceIds, $brandIds, $search);
    $total = $p->getPackageModel()->countAllPackages($productIds, $serviceIds, $brandIds, $search);
    $totalPages = ceil($total / $limit);

    $service_with_package = $sg->getSGModel()->getServicesWithPackages();
?>
<!DOCTYPE html>
<html lang="en" class="h-100">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DPS Services Hub</title>
    <link rel="shortcut icon" href="https://www.deltek.com/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" media="print" onload="this.media='all'" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&amp;display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link href="style.css" rel="stylesheet" />
  </head>
  <body class="d-flex flex-column">
