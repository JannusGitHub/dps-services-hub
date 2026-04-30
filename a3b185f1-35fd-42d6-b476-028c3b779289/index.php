<?php
// Enable error reporting for production
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();

require_once 'config/config.php';
require_once 'controllers/UserController.php';

require_once 'controllers/PackageController.php';
require_once 'controllers/ProductController.php';
require_once 'controllers/BrandController.php';
require_once 'controllers/PageController.php';
require_once 'controllers/CardController.php';
require_once 'controllers/SectionController.php';
require_once 'controllers/ServiceGroupController.php';
require_once 'controllers/EmailGroupController.php';
require_once 'services/NotificationService.php';
require_once 'services/SubmissionMailer.php';
require_once 'models/AppSettings.php';
require_once 'models/DigestQuickLink.php';

$db = getDB();
$userController = new UserController($db);
$packageController = new PackageController($db);
$productController = new ProductController($db);
$brandController = new BrandController($db);
$pageController = new PageController($db);
$cardController = new CardController($db);
$sectionController = new SectionController($db);
$servicegroupController = new ServiceGroupController($db);
$emailGroupController = new EmailGroupController($db);
$notificationService = new NotificationService($db);
$appSettings     = new AppSettings($db);
$quickLinkModel  = new DigestQuickLink($db);

$action = '';
$action = isset($_GET['action']) ? $_GET['action'] : '';

$news_id = 19;
$services_id = 18;
$reference_id = 20;

if (isset($_SESSION['user']) && isset($_SESSION['user']['usertype'])) {
    $currentUserType = $_SESSION['user']['usertype'];
} else {
    $currentUserType = null;
}

function sanitizeInput($value) {
    return filter_var($value, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
}

switch ($action) {
    case 'login':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $userController->login($_POST['username'], $_POST['password']);
            
            if (isset($user['error'])) {
                // Handle account status errors
                $_SESSION['login_error'] = $user['message'];
                header('Location: index.php?action=login');
                exit();
            } elseif ($user) {
                // Check user type and redirect
                if ($user['usertype'] === 'admin' || $user['usertype'] === 'editor') {
                    $_SESSION['user'] = $user;
                    header('Location: index.php?action=packages');
                    exit();
                } else {
                    // For regular users, show message on login page
                    $_SESSION['user'] = $user;
                    $_SESSION['info_message'] = "Your account has limited access. Please contact your administrator for full access.";
                    header('Location: index.php?action=login');
                    exit();
                }
            } else {
                $_SESSION['login_error'] = "Invalid username or password";
                header('Location: index.php?action=login');
                exit();
            }
        } else {
            // Get messages from session if they exist
            $loginError = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : null;
            $infoMessage = isset($_SESSION['info_message']) ? $_SESSION['info_message'] : null;
            
            // Clear the messages after displaying them
            unset($_SESSION['login_error']);
            unset($_SESSION['info_message']);
            
            include 'views/login.php';
        }
        break;
    case 'logout':
        // Clear any messages before logging out
        unset($_SESSION['login_error']);
        unset($_SESSION['info_message']);
        
        $_SESSION['logout_message'] = "You have been successfully logged out";
        session_unset();
        session_destroy();
        header("Location: index.php");
        exit();
        break;
    case 'deactivateUser':
        $userController->deactivateUser($_GET['id']);
        break;
    case 'activateUser':
        $userController->activateUser($_GET['id']);
        break;
    //case 'userDashboard':
    //    if ($currentUserType === 'user') {
    //        include 'views/packages.php';
    //    } else {
    //        include 'views/login.php';
    //        
    //    }
    //    break;
    //case 'dashboard':
    //    include 'views/packages.php';
    //    break;
    case 'accessDenied':
        include 'views/login.php';
        break;
    case 'package-type':
        include 'views/package-type.php';
        break;
    
    // Users
    case 'users':
        $userController->listUsers();
        break;
    case 'addUser':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userController->addUser($_POST['username'], $_POST['password'], $_POST['usertype']);
        } else {
            $userController->listUsers();
        }
        break;
    case 'editUser':
        $userController->editUser($_GET['id']);
        break;
    case 'updateUser':
        $userController->updateUser($_POST['username'], $_POST['password'], $_POST['usertype'], $_GET['id'] );
        break;
    case 'deleteUser':
        $userController->deleteUser($_GET['id']);
        break;
    case 'deactivateUser':
        $userController->deactivateUser($_GET['id']);
        break;
    case 'activateUser':
        $userController->activateUser($_GET['id']);
        break;

    // Email Group
    case 'email_groups':
        $emailGroupController->listEmailGroups();
        break;
    case 'addEmailGroup':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $emailGroupController->addEmailGroup($_POST['group_name'], $_POST['email_addresses']);
        } else {
            $emailGroupController->listEmailGroups();
        }
        break;
    case 'editEmailGroup':
        $emailGroupController->editEmailGroup($_GET['id']);
        break;
    case 'updateEmailGroup':
        $emailGroupController->updateEmailGroup($_POST['group_name'], $_POST['email_addresses'], $_GET['id']);
        break;
    case 'deleteEmailGroup':
        $emailGroupController->deleteEmailGroup($_GET['id']);
        break;

    // Package
    case 'packages':
        $packageController->listPackages();
        break;
    case 'addPackage':
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Initialize with empty arrays if not set
        $package_accountable_leader = $_POST['package_accountable_leader'] ?? [];
        //$package_pm = $_POST['package_pm'] ?? [];
        $package_pmo_owner = $_POST['package_pmo_owner'] ?? [];
        $package_consulting_owner = $_POST['package_consulting_owner'] ?? [];
        $package_accountable_leader = is_array($package_accountable_leader) ? array_map('sanitizeInput', $package_accountable_leader) : [];
        //$package_pm = is_array($package_pm) ? array_map('sanitizeInput', $package_pm) : [];
        $package_pmo_owner = is_array($package_pmo_owner) ? array_map('sanitizeInput', $package_pmo_owner) : [];
        $package_consulting_owner = is_array($package_consulting_owner) ? array_map('sanitizeInput', $package_consulting_owner) : [];

        // Sanitize required POST fields
        $package_name = filter_input(INPUT_POST, 'package_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $package_product = filter_input(INPUT_POST, 'package_product', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $package_brand = filter_input(INPUT_POST, 'package_brand', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $package_artefact = filter_input(INPUT_POST, 'package_artefact', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $package_flyer = filter_input(INPUT_POST, 'package_flyer', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $service_group = $_POST['service_group'] ?? [];
        if (is_array($service_group)) {
            $service_group = array_map(function($item) {
                return filter_var($item, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            }, $service_group);
        } else {
            $service_group = [];
        }

        // Check for email notification first
        $shouldSendEmail = isset($_POST['send_package_notification']) && $_POST['send_package_notification'] && !empty($_POST['package_email_groups']);
        
        if ($shouldSendEmail) {
            // Add package first and get the UUID
            $packageUuid = $packageController->getPackageModel()->addPackage(
                $package_name,
                $package_product,
                $package_brand,
                $service_group,
                $package_artefact,
                $package_flyer,
                $package_accountable_leader,
                $package_pmo_owner,
                $package_consulting_owner
            );
            
            // Send email notification
            $updateDetails = [
                'title' => $package_name,
                'link' => 'package.php?id=' . $packageUuid
            ];
            $emailSent = $notificationService->sendUpdateNotification('packages', $updateDetails, $_POST['package_email_groups']);
            
            if ($emailSent) {
                header('Location: index.php?action=packages&notif=add&email=sent');
            } else {
                header('Location: index.php?action=packages&notif=add&email=failed');
            }
            exit();
        } else {
            // No email notification, add package directly
            try {
                $packageController->getPackageModel()->addPackage(
                    $package_name,
                    $package_product,
                    $package_brand,
                    $service_group,
                    $package_artefact,
                    $package_flyer,
                    $package_accountable_leader,
                    $package_pmo_owner,
                    $package_consulting_owner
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
      } else {
          $packageController->listPackages();
      }
        break;
    case 'editPackage':
        $packageController->editPackage($_GET['id']);
        break;
    case 'updatePackage':
        // Only process POST requests for package updates
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=packages');
            exit();
        }
        
        // Initialize with empty arrays if not set
        $package_accountable_leader = $_POST['package_accountable_leader'] ?? [];
        //$package_pm = $_POST['package_pm'] ?? [];
        $package_pmo_owner = $_POST['package_pmo_owner'] ?? [];
        $package_consulting_owner = $_POST['package_consulting_owner'] ?? [];
        $package_accountable_leader = is_array($package_accountable_leader) ? array_map('sanitizeInput', $package_accountable_leader) : [];
        //$package_pm = is_array($package_pm) ? array_map('sanitizeInput', $package_pm) : [];
        $package_pmo_owner = is_array($package_pmo_owner) ? array_map('sanitizeInput', $package_pmo_owner) : [];
        $package_consulting_owner = is_array($package_consulting_owner) ? array_map('sanitizeInput', $package_consulting_owner) : [];

        // Sanitize required POST fields
        $package_name = filter_input(INPUT_POST, 'package_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $package_product = filter_input(INPUT_POST, 'package_product', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $package_brand = filter_input(INPUT_POST, 'package_brand', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        
        // Handle package_artefact - if user is editor and field is disabled, get current value
        if ($_SESSION['user']['usertype'] === 'editor' && empty($_POST['package_artefact'])) {
            // Get current package data to preserve the artefact value
            $currentPackage = $packageController->getPackageModel()->getPackageByUUId($_GET['id']);
            $package_artefact = $currentPackage['package_artefact'] ?? '';
        } else {
            $package_artefact = filter_input(INPUT_POST, 'package_artefact', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        }
        
        $package_flyer = filter_input(INPUT_POST, 'package_flyer', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        $service_group = $_POST['service_group'] ?? [];
        if (is_array($service_group)) {
            $service_group = array_map(function($item) {
                return filter_var($item, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            }, $service_group);
        } else {
            $service_group = [];
        }

        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        if (!$id || !$package_name || !$package_product || !$package_brand) {
            exit('Missing or invalid package data.');
        }

        // Check for email notification first
        $shouldSendEmail = isset($_POST['send_package_notification']) && $_POST['send_package_notification'] && !empty($_POST['package_email_groups']);
        
        if ($shouldSendEmail) {
            try {
                // Update package first
                $updateResult = $packageController->getPackageModel()->updatePackage(
                    $id,
                    $package_name,
                    $package_product,
                    $package_brand,
                    $service_group,
                    $package_artefact,
                    $package_flyer,
                    $package_accountable_leader,
                    $package_pmo_owner,
                    $package_consulting_owner
                );
                
                // Send email notification
                $updateDetails = [
                    'title' => $package_name,
                    'link' => 'package.php?id=' . $id
                ];
                
                $emailSent = $notificationService->sendUpdateNotification('packages', $updateDetails, $_POST['package_email_groups']);
                
                $redirectUrl = 'index.php?action=packages&notif=update&email=' . ($emailSent ? 'sent' : 'failed');
                header('Location: ' . $redirectUrl);
                exit();
            } catch (Exception $e) {
                error_log('Error updating package with email notification: ' . $e->getMessage());
                header('Location: index.php?action=packages&notif=update&email=failed');
                exit();
            }
        } else {
            try {
                // No email notification, update package directly
                $updateResult = $packageController->getPackageModel()->updatePackage(
                    $id,
                    $package_name,
                    $package_product,
                    $package_brand,
                    $service_group,
                    $package_artefact,
                    $package_flyer,
                    $package_accountable_leader,
                    $package_pmo_owner,
                    $package_consulting_owner
                );
                header('Location: index.php?action=packages&notif=update');
                exit();
            } catch (Exception $e) {
                error_log('Error updating package: ' . $e->getMessage());
                header('Location: index.php?action=packages&error=update_failed');
                exit();
            }
        }
        break;
    case 'deletePackage':
        $packageController->deletePackage($_GET['id']);
        break;
    case 'getMember':
        $searchTerm = $_GET['searchTerm'] ?? '';
        $memberType = $_GET['memberType'] ?? '';
        $packageController->getMember($searchTerm, $memberType);
        break;
    
    // Service Group
    case 'service_group':
        $servicegroupController->listServiceGroup();
        break;
    case 'addServiceGroup':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $servicegroupController->addServiceGroup($_POST['service_name'], $_POST['service_description']);
        } else {
            $servicegroupController->listServiceGroup();
        }
        break;
    case 'editServiceGroup':
        $servicegroupController->editServiceGroup($_GET['id']);
        break;
    case 'updateServiceGroup':
        $servicegroupController->updateServiceGroup($_POST['service_name'], $_POST['service_description'], $_GET['id'] );
        break;
    case 'deleteServiceGroup':
        $servicegroupController->deleteServiceGroup($_GET['id']);
        break;

    //Products
    case 'products':
        $productController->listProducts();
        break;
    case 'addProduct':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productController->addProduct($_POST['product_name'], $_POST['uploaded_file']);
        } else {
            $productController->listProducts();
            include 'views/products.php';
        }
        break;
    case 'editProduct':
        $productController->editProduct($_GET['id']);
        break;
    case 'updateProduct':
        $productController->updateProduct($_POST['product_name'], $_POST['uploaded_file'], $_GET['id']);
        break;
    case 'deleteProduct':
        $productController->deleteProduct($_GET['id']);
        break;
    
    //Brand
    case 'brands':
        $brandController->listBrands();
        break;
    case 'addBrand':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $brandController->addBrand($_POST['brand_name'], $_POST['brand_description']);
        } else {
            $brandController->listBrands();
            include 'views/brands.php';
        }
        break;
     case 'editBrand':
         $brandController->editBrand($_GET['id']);
         break;
     case 'updateBrand':
         $brandController->updateBrand($_GET['id'], $_POST['brand_name'], $_POST['brand_description']);
         break;
     case 'deleteBrand':
         $brandController->deleteBrand($_GET['id']);
         break;

    //Homepage
    case 'home':
        $pageController->editPage(1, 'home');
        break;
    case 'updateHome':
        $pageController->updatePage(1, $_POST['page_title'], $_POST['page_description'], $_POST['page_banner'], '', 'home');
        
        // Send email notification if checkbox was checked and groups were selected
        if (isset($_POST['send_notification']) && $_POST['send_notification'] && !empty($_POST['email_groups'])) {
            $updateDetails = [
                'title' => $_POST['page_title'],
                'description' => $_POST['page_description']
            ];
            $emailSent = $notificationService->sendUpdateNotification('banner', $updateDetails, $_POST['email_groups']);
            
            if ($emailSent) {
                header('Location: index.php?action=home&notif=update&email=sent');
            } else {
                header('Location: index.php?action=home&notif=update&email=failed');
            }
            exit();
        }
        break;
    
    // Monthly Digest management page
    case 'monthly_digest':
        include 'views/monthly-digest.php';
        break;

    //News and Announcements
    case 'news':
        $cardController->listCard('news', $news_id);
        break;
    case 'addNews':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $card_title = filter_input(INPUT_POST, 'card_title', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $card_description = filter_input(INPUT_POST, 'card_description', FILTER_UNSAFE_RAW);
            $card_link = filter_input(INPUT_POST, 'card_link', FILTER_SANITIZE_URL);
            $card_video = filter_input(INPUT_POST, 'card_video', FILTER_SANITIZE_URL);
            $card_image = filter_input(INPUT_POST, 'card_image', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $card_text = filter_input(INPUT_POST, 'card_text', FILTER_UNSAFE_RAW);

            $cardController->addCard(
                $news_id,
                $card_title,
                $card_description,
                $card_link,
                $card_video,
                $card_image,
                $card_text,
                'news'
            );

            // Save resource groups to pivot table
            $emailGroupIds = array_filter(array_map('intval', $_POST['email_group_ids'] ?? []));
            $newCardId = $GLOBALS['_lastInsertedCardId'] ?? null;
            if ($newCardId && !empty($emailGroupIds)) {
                $cardController->getCardModel()->saveCardEmailGroups($newCardId, $emailGroupIds);
            }

            // Auto-notify assigned resource groups (skipped if toggle is off)
            $notifGroupUuids = [];
            if (isset($_POST['auto_notify']) && !empty($emailGroupIds)) {
                $placeholders = implode(',', array_fill(0, count($emailGroupIds), '?'));
                $uuidStmt = $db->prepare("SELECT uuid FROM email_groups WHERE id IN ($placeholders)");
                $uuidStmt->bind_param(str_repeat('i', count($emailGroupIds)), ...$emailGroupIds);
                $uuidStmt->execute();
                $notifGroupUuids = array_column($uuidStmt->get_result()->fetch_all(MYSQLI_ASSOC), 'uuid');
            }

            // Also notify additional groups if toggle is on
            if (isset($_POST['send_notification']) && !empty($_POST['email_groups'])) {
                $notifGroupUuids = array_unique(array_merge($notifGroupUuids, $_POST['email_groups']));
            }

            if (!empty($notifGroupUuids)) {
                $lastCard = $db->query("SELECT card_uuid FROM cards ORDER BY card_id DESC LIMIT 1")->fetch_assoc();
                $productName = null;
                $pid = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;
                if ($pid) {
                    $pStmt = $db->prepare("SELECT product_name FROM products WHERE product_id = ?");
                    $pStmt->bind_param('i', $pid);
                    $pStmt->execute();
                    $pRow = $pStmt->get_result()->fetch_assoc();
                    if ($pRow) $productName = $pRow['product_name'];
                }
                $updateDetails = [
                    'title'       => $card_title,
                    'description' => $card_description,
                    'uuid'        => $lastCard['card_uuid'] ?? null,
                    'date'        => date('Y-m-d H:i:s'),
                    'product'     => $productName,
                ];
                $emailSent = $notificationService->sendUpdateNotification('news', $updateDetails, $notifGroupUuids);
                header($emailSent
                    ? 'Location: index.php?action=news&notif=add&email=sent'
                    : 'Location: index.php?action=news&notif=add&email=failed');
            }
            exit();
        } else {
            $cardController->listCard('news', $news_id);
            include 'views/news.php';
        }
        break;
    case 'editNews':
        $cardController->editCard($_GET['id'], 'news', $news_id);
        break;
    case 'updateNews':
            // Sanitize ID from GET
            $card_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            // Sanitize POST inputs
            $card_title = filter_input(INPUT_POST, 'card_title', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $card_description = filter_input(INPUT_POST, 'card_description', FILTER_UNSAFE_RAW);
            $card_link = filter_input(INPUT_POST, 'card_link', FILTER_SANITIZE_URL);
            $card_video = filter_input(INPUT_POST, 'card_video', FILTER_SANITIZE_URL);
            $card_image = filter_input(INPUT_POST, 'card_image', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $card_text = filter_input(INPUT_POST, 'card_text', FILTER_UNSAFE_RAW);

            try {
                $cardController->updateCard(
                    $card_id,
                    $card_title,
                    $card_description,
                    $card_link,
                    $card_video,
                    $card_image,
                    $card_text,
                    'news'
                );
            } catch (Exception $e) {
                echo '<pre>Error: ' . htmlspecialchars($e->getMessage()) . '</pre>';
                error_log("UpdateNews Error: " . $e->getMessage());
                exit();
            }
            
            // Save resource groups to pivot table
            $emailGroupIds = array_filter(array_map('intval', $_POST['email_group_ids'] ?? []));
            $cardIdRow = $db->prepare("SELECT card_id FROM cards WHERE card_uuid = ?");
            $cardIdRow->bind_param('s', $card_id);
            $cardIdRow->execute();
            $cardIdResult = $cardIdRow->get_result()->fetch_assoc();
            if ($cardIdResult) {
                $cardController->getCardModel()->saveCardEmailGroups($cardIdResult['card_id'], $emailGroupIds);
            }

            // Auto-notify assigned resource groups (skipped if toggle is off)
            $notifGroupUuids = [];
            if (isset($_POST['auto_notify']) && !empty($emailGroupIds)) {
                $placeholders = implode(',', array_fill(0, count($emailGroupIds), '?'));
                $uuidStmt = $db->prepare("SELECT uuid FROM email_groups WHERE id IN ($placeholders)");
                $uuidStmt->bind_param(str_repeat('i', count($emailGroupIds)), ...$emailGroupIds);
                $uuidStmt->execute();
                $notifGroupUuids = array_column($uuidStmt->get_result()->fetch_all(MYSQLI_ASSOC), 'uuid');
            }

            // Also notify additional groups if toggle is on
            if (isset($_POST['send_notification']) && !empty($_POST['email_groups'])) {
                $notifGroupUuids = array_unique(array_merge($notifGroupUuids, $_POST['email_groups']));
            }

            if (!empty($notifGroupUuids)) {
                $productName = null;
                $pid = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;
                if ($pid) {
                    $pStmt = $db->prepare("SELECT product_name FROM products WHERE product_id = ?");
                    $pStmt->bind_param('i', $pid);
                    $pStmt->execute();
                    $pRow = $pStmt->get_result()->fetch_assoc();
                    if ($pRow) $productName = $pRow['product_name'];
                }
                $updateDetails = [
                    'title'       => $card_title,
                    'description' => $card_description,
                    'uuid'        => $card_id,
                    'date'        => date('Y-m-d H:i:s'),
                    'product'     => $productName,
                ];
                $emailSent = $notificationService->sendUpdateNotification('news', $updateDetails, $notifGroupUuids);
                header($emailSent
                    ? 'Location: index.php?action=news&notif=update&email=sent'
                    : 'Location: index.php?action=news&notif=update&email=failed');
            }
            exit();
        break;
    case 'deleteNews':
        $cardController->deleteCard($_GET['id'], 'news');
        break;

    case 'approvePendingNews':
        $uuid = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        if (!$uuid || !preg_match('/^[a-f0-9\-]{36}$/i', $uuid)) {
            header('Location: index.php?action=news&tab=pending');
            exit();
        }
        $pendingCard = $cardController->getCardModel()->getCardByUUId($uuid);
        if (!is_array($pendingCard)) {
            header('Location: index.php?action=news&tab=pending');
            exit();
        }
        $cardController->getCardModel()->approveCard($uuid);

        // Notify submitter
        if (!empty($pendingCard['submitter_email'])) {
            $submissionMailer = new SubmissionMailer();
            $submissionMailer->sendApproval(
                $pendingCard['submitter_email'],
                $pendingCard['submitter_name'] ?? 'Submitter',
                $pendingCard['card_title'],
                $uuid
            );
        }

        // Notify assigned resource groups (same as addNews flow)
        $approvedCardRow = $db->prepare("SELECT card_id FROM cards WHERE card_uuid = ?");
        $approvedCardRow->bind_param('s', $uuid);
        $approvedCardRow->execute();
        $approvedCardId = $approvedCardRow->get_result()->fetch_assoc();
        if ($approvedCardId) {
            $groupIds = $cardController->getCardModel()->getCardEmailGroupIds((int)$approvedCardId['card_id']);
            if (!empty($groupIds)) {
                $placeholders = implode(',', array_fill(0, count($groupIds), '?'));
                $uuidStmt = $db->prepare("SELECT uuid FROM email_groups WHERE id IN ($placeholders)");
                $uuidStmt->bind_param(str_repeat('i', count($groupIds)), ...$groupIds);
                $uuidStmt->execute();
                $notifGroupUuids = array_column($uuidStmt->get_result()->fetch_all(MYSQLI_ASSOC), 'uuid');
                if (!empty($notifGroupUuids)) {
                    $productName = null;
                    if (!empty($pendingCard['product_id'])) {
                        $pStmt = $db->prepare("SELECT product_name FROM products WHERE product_id = ?");
                        $pStmt->bind_param('i', $pendingCard['product_id']);
                        $pStmt->execute();
                        $pRow = $pStmt->get_result()->fetch_assoc();
                        if ($pRow) $productName = $pRow['product_name'];
                    }
                    $updateDetails = [
                        'title'       => $pendingCard['card_title'],
                        'description' => $pendingCard['card_description'],
                        'uuid'        => $uuid,
                        'date'        => date('Y-m-d H:i:s'),
                        'product'     => $productName,
                    ];
                    $notificationService->sendUpdateNotification('news', $updateDetails, $notifGroupUuids);
                }
            }
        }
        header('Location: index.php?action=news&tab=pending&notif=approved');
        exit();
        break;

    case 'rejectPendingNews':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=news&tab=pending');
            exit();
        }
        $uuid   = filter_input(INPUT_GET,  'id',     FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $reason = filter_input(INPUT_POST, 'reason', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '';
        if (!$uuid || !preg_match('/^[a-f0-9\-]{36}$/i', $uuid)) {
            header('Location: index.php?action=news&tab=pending');
            exit();
        }
        $pendingCard = $cardController->getCardModel()->getCardByUUId($uuid);
        if (!is_array($pendingCard)) {
            header('Location: index.php?action=news&tab=pending');
            exit();
        }
        $cardController->getCardModel()->rejectCard($uuid);
        if (!empty($pendingCard['submitter_email'])) {
            $submissionMailer = new SubmissionMailer();
            $submissionMailer->sendRejection(
                $pendingCard['submitter_email'],
                $pendingCard['submitter_name'] ?? 'Submitter',
                $pendingCard['card_title'],
                $reason
            );
        }
        header('Location: index.php?action=news&tab=pending&notif=rejected');
        exit();
        break;

    // Monthly Digest — toggle email group as digest subscriber
    case 'toggleDigestGroup':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && $_SESSION['user']['usertype'] === 'admin') {
            $group_uuid  = filter_input(INPUT_POST, 'group_uuid', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $flag_value  = filter_input(INPUT_POST, 'flag_value',  FILTER_VALIDATE_INT);
            if ($group_uuid !== null && ($flag_value === 0 || $flag_value === 1)) {
                $emailGroupModel = $emailGroupController->getEmailGroupModel();
                $result = $emailGroupModel->setDigestFlag($group_uuid, $flag_value);
                echo json_encode(['success' => (bool)$result]);
            } else {
                echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
            }
            exit();
        }
        break;

    // Monthly Digest — manual send / preview
    case 'sendMonthlyDigest':
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['usertype'], ['admin', 'editor'])) {
            header('Location: index.php?action=accessDenied');
            exit();
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $rawMonth = filter_input(INPUT_POST, 'digest_month', FILTER_SANITIZE_FULL_SPECIAL_CHARS); // YYYY-MM
            if (preg_match('/^(\d{4})-(\d{2})$/', $rawMonth, $m)) {
                $dYear  = (int)$m[1];
                $dMonth = (int)$m[2];
            } else {
                // Default: previous month
                $dYear  = (int)date('Y', strtotime('first day of last month'));
                $dMonth = (int)date('n', strtotime('first day of last month'));
            }

            $cardModel        = $cardController->getCardModel();
            $sentBy           = (int)($_SESSION['user']['user_id'] ?? 0);
            $quickLinks       = $quickLinkModel->getActive();
            $rawGroupIds      = $_POST['selected_groups'] ?? [];
            $selectedGroupIds = array_map('intval', is_array($rawGroupIds) ? $rawGroupIds : []);
            $result           = $notificationService->sendMonthlyDigest($cardModel, $news_id, $dYear, $dMonth, $sentBy, $quickLinks, $selectedGroupIds);

            $status = $result['success'] ? 'sent' : 'failed';
            $_SESSION['digest_result'] = $result['message'];
            header("Location: index.php?action=monthly_digest&digest={$status}");
            exit();
        } else {
            header('Location: index.php?action=monthly_digest');
            exit();
        }
        break;

    // Monthly Digest — HTML preview (opens in new tab)
    case 'previewMonthlyDigest':
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['usertype'], ['admin', 'editor'])) {
            header('Location: index.php?action=accessDenied');
            exit();
        }
        $rawMonth = filter_input(INPUT_GET, 'month', FILTER_SANITIZE_FULL_SPECIAL_CHARS); // YYYY-MM
        if (preg_match('/^(\d{4})-(\d{2})$/', $rawMonth ?? '', $m)) {
            $dYear  = (int)$m[1];
            $dMonth = (int)$m[2];
        } else {
            $dYear  = (int)date('Y', strtotime('first day of last month'));
            $dMonth = (int)date('n', strtotime('first day of last month'));
        }
        $groupId   = filter_input(INPUT_GET, 'group_id', FILTER_VALIDATE_INT) ?: null;
        $cardModel = $cardController->getCardModel();
        $newsItems = $cardModel->getNewsForMonth($news_id, $dYear, $dMonth, $groupId);
        $quickLinks  = $quickLinkModel->getActive();
        $previewHtml = $notificationService->previewMonthlyDigest($newsItems, $dYear, $dMonth, $quickLinks);
        echo $previewHtml;
        exit();
        break;

    // Monthly Digest — AJAX: return recipients grouped by email group
    case 'getDigestRecipients':
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['usertype'], ['admin', 'editor'])) {
            http_response_code(403);
            echo json_encode(['error' => 'Access denied']);
            exit();
        }
        $emailGroupModel = $emailGroupController->getEmailGroupModel();
        $digestGroups    = $emailGroupModel->getDigestGroups();
        $result = [];
        foreach ($digestGroups as $group) {
            $emails = array_filter(array_map('trim', preg_split('/[\s,;]+/', $group['email_addresses'] ?? '')));
            $result[] = [
                'group_name' => $group['group_name'],
                'emails'     => array_values($emails),
            ];
        }
        header('Content-Type: application/json');
        echo json_encode($result);
        exit();

    // Digest Template — save branding/content settings
    case 'saveDigestTemplate':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && $_SESSION['user']['usertype'] === 'admin') {
            $fields = ['digest_title', 'digest_intro', 'digest_featured_heading', 'digest_ql_heading', 'digest_footer_text'];
            foreach ($fields as $field) {
                $val = filter_input(INPUT_POST, $field, FILTER_DEFAULT) ?? '';
                $appSettings->set($field, trim($val));
            }
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit();
        }
        break;

    // Digest Banner — upload new banner image
    case 'uploadDigestBanner':
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && $_SESSION['user']['usertype'] === 'admin') {
            if (!isset($_FILES['banner_file']) || $_FILES['banner_file']['error'] !== UPLOAD_ERR_OK) {
                echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error.']);
                exit();
            }
            $file     = $_FILES['banner_file'];
            $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($ext, $allowed)) {
                echo json_encode(['success' => false, 'message' => 'Invalid file type. Allowed: JPG, PNG, GIF, WEBP.']);
                exit();
            }
            $filename = 'digest_banner.' . $ext;
            $destPath = __DIR__ . '/../images/' . $filename;
            if (move_uploaded_file($file['tmp_name'], $destPath)) {
                $appSettings->set('digest_banner_filename', $filename);
                echo json_encode(['success' => true, 'filename' => $filename]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to save file.']);
            }
            exit();
        }
        echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
        exit();

    // Digest Banner — reset to default
    case 'resetDigestBanner':
        header('Content-Type: application/json');
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && $_SESSION['user']['usertype'] === 'admin') {
            $default = 'banner_monthly-digest.png';
            $appSettings->set('digest_banner_filename', $default);
            echo json_encode(['success' => true, 'filename' => $default]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
        }
        exit();

    // Digest Settings — save schedule (simplified: day 1-28 or 'last', plus send time)
    case 'saveDigestSettings':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && $_SESSION['user']['usertype'] === 'admin') {
            $day  = filter_input(INPUT_POST, 'digest_schedule_day', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $time = filter_input(INPUT_POST, 'digest_send_time',    FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            // day is either '1'-'28' or 'last'
            if ($day === 'last') {
                $appSettings->set('digest_schedule_type', 'last_day');
                $appSettings->set('digest_schedule_day', '0');
            } elseif (is_numeric($day) && (int)$day >= 1 && (int)$day <= 28) {
                $appSettings->set('digest_schedule_type', 'specific_day');
                $appSettings->set('digest_schedule_day', (int)$day);
            }

            // time is HH:MM (24h)
            if (preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $time ?? '', $tm)) {
                $appSettings->set('digest_send_time', $time);
            }

            // timezone — validate it's a real IANA zone
            $tz = filter_input(INPUT_POST, 'digest_timezone', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            if ($tz && @timezone_open($tz) !== false) {
                $appSettings->set('digest_timezone', $tz);
            }

            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit();
        }
        break;

    // Digest — dry run (test what would be sent without sending)
    case 'dryRunDigest':
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['usertype'], ['admin', 'editor'])) {
            http_response_code(403); echo json_encode(['error' => 'Access denied']); exit();
        }
        $rawMonth = filter_input(INPUT_GET, 'month', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        if (preg_match('/^(\d{4})-(\d{2})$/', $rawMonth ?? '', $m)) {
            $dYear = (int)$m[1]; $dMonth = (int)$m[2];
        } else {
            $dYear = (int)date('Y', strtotime('first day of last month'));
            $dMonth = (int)date('n', strtotime('first day of last month'));
        }
        $cardModel = $cardController->getCardModel();
        $dryResult = $notificationService->dryRunDigest($cardModel, $news_id, $dYear, $dMonth);
        header('Content-Type: application/json');
        echo json_encode($dryResult);
        exit();

    // Digest Quick Links — CRUD
    case 'addDigestQuickLink':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && $_SESSION['user']['usertype'] === 'admin') {
            $data = [
                'title'       => filter_input(INPUT_POST, 'title',       FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'description' => filter_input(INPUT_POST, 'description', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'cta_text'    => filter_input(INPUT_POST, 'cta_text',    FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?: 'Learn More',
                'url'         => filter_input(INPUT_POST, 'url',         FILTER_SANITIZE_URL),
                'col_side'    => filter_input(INPUT_POST, 'col_side',    FILTER_SANITIZE_FULL_SPECIAL_CHARS) === 'right' ? 'right' : 'left',
                'sort_order'  => filter_input(INPUT_POST, 'sort_order',  FILTER_VALIDATE_INT) ?: 0,
            ];
            $ok = $quickLinkModel->add($data);
            header('Content-Type: application/json');
            echo json_encode(['success' => $ok]);
            exit();
        }
        break;

    case 'updateDigestQuickLink':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && $_SESSION['user']['usertype'] === 'admin') {
            $uuid = filter_input(INPUT_POST, 'uuid', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $data = [
                'title'       => filter_input(INPUT_POST, 'title',       FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'description' => filter_input(INPUT_POST, 'description', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
                'cta_text'    => filter_input(INPUT_POST, 'cta_text',    FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?: 'Learn More',
                'url'         => filter_input(INPUT_POST, 'url',         FILTER_SANITIZE_URL),
                'col_side'    => filter_input(INPUT_POST, 'col_side',    FILTER_SANITIZE_FULL_SPECIAL_CHARS) === 'right' ? 'right' : 'left',
                'sort_order'  => filter_input(INPUT_POST, 'sort_order',  FILTER_VALIDATE_INT) ?: 0,
                'status'      => filter_input(INPUT_POST, 'status',      FILTER_SANITIZE_FULL_SPECIAL_CHARS) === 'inactive' ? 'inactive' : 'active',
            ];
            $ok = $quickLinkModel->update($uuid, $data);
            header('Content-Type: application/json');
            echo json_encode(['success' => $ok]);
            exit();
        }
        break;

    case 'deleteDigestQuickLink':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && $_SESSION['user']['usertype'] === 'admin') {
            $uuid = filter_input(INPUT_POST, 'uuid', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $ok   = $quickLinkModel->delete($uuid);
            header('Content-Type: application/json');
            echo json_encode(['success' => $ok]);
            exit();
        }
        break;

    case 'reorderDigestQuickLinks':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user']) && $_SESSION['user']['usertype'] === 'admin') {
            $json  = filter_input(INPUT_POST, 'items', FILTER_DEFAULT);
            $items = json_decode($json ?? '', true);
            $ok    = is_array($items) ? $quickLinkModel->reorder($items) : false;
            header('Content-Type: application/json');
            echo json_encode(['success' => $ok]);
            exit();
        }
        break;

    case 'getNewsForPreview':
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['usertype'], ['admin', 'editor'])) {
            http_response_code(403); echo json_encode(['error' => 'Access denied']); exit();
        }
        $rawMonth = filter_input(INPUT_GET, 'month', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        if (preg_match('/^(\d{4})-(\d{2})$/', $rawMonth ?? '', $m)) {
            $dYear = (int)$m[1]; $dMonth = (int)$m[2];
        } else {
            $dYear  = (int)date('Y', strtotime('first day of last month'));
            $dMonth = (int)date('n', strtotime('first day of last month'));
        }
        $groupId   = filter_input(INPUT_GET, 'group_id', FILTER_VALIDATE_INT) ?: null;
        $cardModel = $cardController->getCardModel();
        $items     = $cardModel->getNewsForMonth($news_id, $dYear, $dMonth, $groupId);
        header('Content-Type: application/json');
        echo json_encode($items);
        exit();

    case 'updateNewsSection':
        $sectionController->updateSection($news_id, $_POST['section_title'], $_POST['section_description'], $_POST['section_image'], 'news');
        
        // Send email notification if checkbox was checked and groups were selected
        if (isset($_POST['send_notification']) && $_POST['send_notification'] && !empty($_POST['email_groups'])) {
            $updateDetails = [
                'title' => $_POST['section_title'],
                'description' => $_POST['section_description']
            ];
            $emailSent = $notificationService->sendUpdateNotification('news', $updateDetails, $_POST['email_groups']);
            
            if ($emailSent) {
                header('Location: index.php?action=news&notif=update&email=sent');
            } else {
                header('Location: index.php?action=news&notif=update&email=failed');
            }
            exit();
        }
        break;
  
    //Services Catalog
    case 'services':
        $cardController->listCard('services', $services_id);
        break;
    case 'updateService':
        $sectionController->updateSection($services_id, $_POST['section_title'], $_POST['section_description'], $_POST['section_image'], 'services');
        
        // Send email notification if checkbox was checked and groups were selected
        if (isset($_POST['send_notification']) && $_POST['send_notification'] && !empty($_POST['email_groups'])) {
            $updateDetails = [
                'title' => $_POST['section_title'],
                'description' => $_POST['section_description']
            ];
            $emailSent = $notificationService->sendUpdateNotification('services', $updateDetails, $_POST['email_groups']);
            
            if ($emailSent) {
                header('Location: index.php?action=services&notif=update&email=sent');
            } else {
                header('Location: index.php?action=services&notif=update&email=failed');
            }
            exit();
        }
        break;
    case 'addService':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check for email notification first
            $shouldSendEmail = isset($_POST['send_service_notification']) && $_POST['send_service_notification'] && !empty($_POST['service_email_groups']);
            
            if ($shouldSendEmail) {
                // Add card first
                $content_type = $_POST['content_type'];
                $open_new_tab = isset($_POST['open_new_tab']) ? 1 : 0;
                $enable_multiple_links = isset($_POST['enable_multiple_links']) ? 1 : 0;
                $cardController->getCardModel()->addCard($services_id, $_POST['card_title'], $_POST['card_description'], $_POST['card_link'], $_POST['card_video'], $_POST['card_image'], '', $content_type, $open_new_tab, $enable_multiple_links, 0);
                
                // Send email notification
                require_once 'services/NotificationService.php';
                $notificationService = new NotificationService($db);
                
                $updateDetails = [
                    'title' => $_POST['card_title'],
                    'link' => $_POST['card_link']
                ];
                $emailSent = $notificationService->sendUpdateNotification('services', $updateDetails, $_POST['service_email_groups']);
                
                if ($emailSent) {
                    header('Location: index.php?action=services&notif=add&email=sent');
                } else {
                    header('Location: index.php?action=services&notif=add&email=failed');
                }
                exit();
            } else {
                // No email notification, use regular card controller
                $cardController->addCard($services_id, $_POST['card_title'], $_POST['card_description'], $_POST['card_link'], $_POST['card_video'],$_POST['card_image'], '', 'services');
            }
        } else {
            $cardController->listCard('services', $services_id);
            include 'views/services.php';
        }
        break;
    case 'editService':
        $cardController->editCard($_GET['id'], 'services', $services_id);
        break;
    case 'updateCardService':
        // Check for email notification first
        $shouldSendEmail = isset($_POST['send_service_notification']) && $_POST['send_service_notification'] && !empty($_POST['service_email_groups']);

        if ($shouldSendEmail) {
            // Update card first
            $content_type = $_POST['content_type'] ?? null;
            $open_new_tab = isset($_POST['open_new_tab']) ? 1 : 0;
            $enable_multiple_links = isset($_POST['enable_multiple_links']) ? 1 : 0;
            $cardController->getCardModel()->updateCard($_POST['card_title'], $_POST['card_description'], $_POST['card_link'], $_POST['card_video'], $_POST['card_image'], $_POST['card_text'] ?? '', $content_type, $open_new_tab, $enable_multiple_links, $_GET['id'], 0);
            
            // Send email notification
            require_once 'services/NotificationService.php';
            $notificationService = new NotificationService($db);
            
            $updateDetails = [
                'title' => $_POST['card_title'],
                'link' => $_POST['card_link']
            ];
            $emailSent = $notificationService->sendUpdateNotification('services', $updateDetails, $_POST['service_email_groups']);
            
            if ($emailSent) {
                header('Location: index.php?action=services&notif=update&email=sent');
            } else {
                header('Location: index.php?action=services&notif=update&email=failed');
            }
            exit();
        } else {
            // No email notification, use regular card controller
            $cardController->updateCard($_GET['id'], $_POST['card_title'], $_POST['card_description'], $_POST['card_link'], $_POST['card_video'], $_POST['card_image'], $_POST['card_text'] ?? '', 'services');
        }
        break;
    case 'deleteService':
        $cardController->deleteCard($_GET['id'], 'services');
        break;

    //References
    case 'references':
        $cardController->listCard('references', $reference_id);
        break;
    case 'addReferences':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Check for email notification first
            $shouldSendEmail = isset($_POST['send_reference_notification']) && $_POST['send_reference_notification'] && !empty($_POST['reference_email_groups']);
            
            if ($shouldSendEmail) {
                // Add card first
                $content_type = $_POST['content_type'];
                $open_new_tab = isset($_POST['open_new_tab']) ? 1 : 0;
                $enable_multiple_links = isset($_POST['enable_multiple_links']) ? 1 : 0;
                $cardController->getCardModel()->addCard($reference_id, $_POST['card_title'], $_POST['card_description'], $_POST['card_link'], $_POST['card_video'], $_POST['card_image'], '', $content_type, $open_new_tab, $enable_multiple_links, 0);
                
                // Send email notification
                require_once 'services/NotificationService.php';
                $notificationService = new NotificationService($db);
                
                $updateDetails = [
                    'title' => $_POST['card_title'],
                    'link' => $_POST['card_link']
                ];
                $emailSent = $notificationService->sendUpdateNotification('references', $updateDetails, $_POST['reference_email_groups']);
                
                if ($emailSent) {
                    header('Location: index.php?action=references&notif=add&email=sent');
                } else {
                    header('Location: index.php?action=references&notif=add&email=failed');
                }
                exit();
            } else {
                // No email notification, use regular card controller
                $cardController->addCard($reference_id, $_POST['card_title'], $_POST['card_description'], $_POST['card_link'], $_POST['card_video'], $_POST['card_image'], '','references');
            }
        } else {
            $cardController->listCard('references', $reference_id);
            include 'views/references.php';
        }
        break;
    case 'editReferences':
        $cardController->editCard($_GET['id'], 'references', $reference_id);
        break;
    case 'updateReferences':
        // Check for email notification first
        $shouldSendEmail = isset($_POST['send_reference_notification']) && $_POST['send_reference_notification'] && !empty($_POST['reference_email_groups']);

        if ($shouldSendEmail) {
            // Update card first
            $content_type = $_POST['content_type'] ?? null;
            $open_new_tab = isset($_POST['open_new_tab']) ? 1 : 0;
            $enable_multiple_links = isset($_POST['enable_multiple_links']) ? 1 : 0;
            $cardController->getCardModel()->updateCard($_POST['card_title'], $_POST['card_description'], $_POST['card_link'], $_POST['card_video'], $_POST['card_image'], $_POST['card_text'] ?? '', $content_type, $open_new_tab, $enable_multiple_links, $_GET['id'], 0);
            
            // Send email notification
            require_once 'services/NotificationService.php';
            $notificationService = new NotificationService($db);
            
            $updateDetails = [
                'title' => $_POST['card_title'],
                'link' => $_POST['card_link']
            ];
            $emailSent = $notificationService->sendUpdateNotification('references', $updateDetails, $_POST['reference_email_groups']);
            
            if ($emailSent) {
                header('Location: index.php?action=references&notif=update&email=sent');
            } else {
                header('Location: index.php?action=references&notif=update&email=failed');
            }
            exit();
        } else {
            // No email notification, use regular card controller
            $cardController->updateCard($_GET['id'], $_POST['card_title'], $_POST['card_description'], $_POST['card_link'], $_POST['card_video'], $_POST['card_image'], $_POST['card_text'] ?? '', 'references');
        }
        break;
    case 'deleteReferences':
        $cardController->deleteCard($_GET['id'], 'references');
        break;
    case 'updateReferenceSection':
        $sectionController->updateSection($reference_id, $_POST['section_title'], $_POST['section_description'], $_POST['section_image'], 'references');
        
        // Send email notification if checkbox was checked and groups were selected
        if (isset($_POST['send_notification']) && $_POST['send_notification'] && !empty($_POST['email_groups'])) {
            $updateDetails = [
                'title' => $_POST['section_title'],
                'description' => $_POST['section_description']
            ];
            $emailSent = $notificationService->sendUpdateNotification('references', $updateDetails, $_POST['email_groups']);
            
            if ($emailSent) {
                header('Location: index.php?action=references&notif=update&email=sent');
            } else {
                header('Location: index.php?action=references&notif=update&email=failed');
            }
            exit();
        }
        break;
    case 'sortCard':
        $cardController->sortCard($_GET['order']);
        break;
    case 'toggleHomeDisplay':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $card_uuid = filter_input(INPUT_POST, 'card_uuid', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $display_value = filter_input(INPUT_POST, 'display_value', FILTER_VALIDATE_INT);

            if ($card_uuid && ($display_value === 0 || $display_value === 1)) {
                $result = $cardController->toggleHomeDisplay($card_uuid, $display_value);
                $response = ['success' => $result];
                if ($result && $display_value === 1) {
                    $card = $cardController->getCardModel()->getCardByUUId($card_uuid);
                    if ($card && !empty($card['archive_date'])) {
                        $archiveTs = strtotime($card['archive_date']);
                        if ($archiveTs !== false && $archiveTs < time()) {
                            $response['archive_expired'] = true;
                        }
                    }
                }
                echo json_encode($response);
            } else {
                echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
            }
            exit();
        }
        break;

    //Overview
    case 'overview':
        $pageController->editPage(2, 'home');
        break;
    case 'updateOverview':
        $pageController->updatePage(2, $_POST['page_title'], $_POST['page_description'], $_POST['page_banner'], $_POST['page_iframe'], 'overview');
        break;
    
    //Subpages
    //case 'subpages':
        //$pageController->listPages();
        //break;
    //case 'addSection':
    //    $sectionController->addSection('Explore References');
    //    break;
   //case 'addPage':
   //    $page_title = isset($_POST['page_title']) && trim($_POST['page_title']) !== '' ? $_POST['page_title'] : '';
   //    $page_leadtext = isset($_POST['page_leadtext']) && trim($_POST['page_leadtext']) !== '' ? $_POST['page_leadtext'] : '';
   //    $page_description = isset($_POST['page_description']) && trim($_POST['page_description']) !== '' ? $_POST['page_description'] : '';
   //    $page_banner = isset($_POST['page_banner']) && trim($_POST['page_banner']) !== '' ? $_POST['page_banner'] : '';
   //    $page_iframe = isset($_POST['page_iframe']) && trim($_POST['page_iframe']) !== '' ? $_POST['page_iframe'] : '';

   //    $pageController->addPage($page_title, $page_leadtext, $page_description, $page_banner, $page_iframe, 'subpages');
   //    break;
    case 'editPage':
        $pageController->editPage(2);
        break;
    default:
        include 'views/login.php';
        break;
}

