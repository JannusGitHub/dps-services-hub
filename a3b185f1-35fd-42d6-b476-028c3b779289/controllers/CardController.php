<?php
require_once __DIR__ . '/../models/Card.php';
require_once __DIR__ . '/../models/Section.php';

class CardController {
    private $db;
    private $cardModel;
    private $sectionModel;

    public function __construct($db) {
        $this->cardModel = new Card($db);
        $this->sectionModel = new Section($db);
    }

    private function convertUserTZToUTC($user_datetime, $user_tz_name) {
        try {
            $userTz = new DateTimeZone($user_tz_name);
            $utcTz = new DateTimeZone('UTC');
            $dt = DateTime::createFromFormat('Y-m-d\TH:i', $user_datetime, $userTz);
            if ($dt === false) {
                return null;
            }
            $dt->setTimezone($utcTz);
            return $dt->format('Y-m-d H:i:s');
        } catch (Exception $e) {
            return null;
        }
    }

    private function convertUTCToUserTZ($utc_datetime, $user_tz_name) {
        try {
            $utcTz = new DateTimeZone('UTC');
            $userTz = new DateTimeZone($user_tz_name);
            $dt = DateTime::createFromFormat('Y-m-d H:i:s', $utc_datetime, $utcTz);
            if ($dt === false) {
                return null;
            }
            $dt->setTimezone($userTz);
            return $dt->format('Y-m-d\TH:i');
        } catch (Exception $e) {
            return null;
        }
    }

    public function getCardModel() {
        return $this->cardModel;
    }

    public function listCard($section_title, $section_id) {
        $section        = $this->sectionModel->getSectionById($section_id);
        $card           = $this->cardModel->getAllCard($section_id);
        $cardGroupNames = $this->cardModel->getGroupNamesForSection($section_id);
        $pendingCards   = $this->cardModel->getPendingCards($section_id);
        $rejectedCards  = $this->cardModel->getRejectedCards($section_id);
        $pendingCount   = $this->cardModel->countPendingCards($section_id);
        $cardModel      = $this->cardModel;

        $pendingProductNames  = $this->cardModel->getProductNamesForCards(array_column($pendingCards, 'card_id'));
        $rejectedProductNames = $this->cardModel->getProductNamesForCards(array_column($rejectedCards, 'card_id'));

        include 'views/' . $section_title . '.php';
    }

    public function getAllCard($section_id, $limit) {
        $card = $this->cardModel->getAllCard($section_id, $limit);
        return $card;
    }

    public function addCard($section_id, $card_title, $card_description, $card_link, $card_video, $card_image, $card_text, $section) {
        $content_type = $_POST['content_type'];
        $open_new_tab = isset($_POST['open_new_tab']) ? 1 : 0;
        $enable_multiple_links = isset($_POST['enable_multiple_links']) ? 1 : 0;
        $display_on_home = isset($_POST['display_on_home']) ? 1 : 0;
        $product_id = null; // No longer stored in cards table
        $auto_notify = isset($_POST['auto_notify']) ? 1 : 0;

        // Handle publish_date and archive_date with timezone conversion
        $publish_date = null;
        $archive_date = null;
        $user_timezone = !empty($_POST['user_timezone']) ? $_POST['user_timezone'] : 'UTC';

        if (!empty($_POST['publish_date'])) {
            $publish_date = $this->convertUserTZToUTC($_POST['publish_date'], $user_timezone);
        }
        if (!empty($_POST['archive_date'])) {
            $archive_date = $this->convertUserTZToUTC($_POST['archive_date'], $user_timezone);
            if ($archive_date !== null) {
                $archiveDT = new DateTime($archive_date, new DateTimeZone('UTC'));
                if ($archiveDT->getTimestamp() < time()) {
                    header('Location: index.php?action=' . $section . '&notif=archive_past');
                    exit();
                }
            }
        }

        $result = $this->cardModel->addCard($section_id, $card_title, $card_description, $card_link, $card_video, $card_image, $card_text, $content_type, $open_new_tab, $enable_multiple_links, $display_on_home, $product_id, $publish_date, $archive_date, $auto_notify);

        if ($result === false) {
            header('Location: index.php?action=' . $section . '&notif=error');
            exit();
        }

        // Save multiple products to junction table
        $product_ids = array_filter(array_map('intval', $_POST['product_ids'] ?? []));
        $applies_to_all = isset($_POST['applies_to_all_products']) ? 1 : 0;
        $this->cardModel->saveCardProducts($result, $product_ids, $applies_to_all);

        // Store inserted card_id so index.php can save email groups
        $GLOBALS['_lastInsertedCardId'] = $result;

        header('Location: index.php?action=' . $section . '&notif=add');
    }

    public function editCard($id, $section_title, $section_id) {
        $section = $this->sectionModel->getSectionById($section_id);
        $card = $this->cardModel->getAllCard($section_id);
        $cardGroupNames = $this->cardModel->getGroupNamesForSection($section_id);
        $pendingCards = $this->cardModel->getPendingCards($section_id);
        $rejectedCards = $this->cardModel->getRejectedCards($section_id);
        $pendingCount = $this->cardModel->countPendingCards($section_id);
        $cardModel = $this->cardModel;
        $pendingProductNames  = $this->cardModel->getProductNamesForCards(array_column($pendingCards, 'card_id'));
        $rejectedProductNames = $this->cardModel->getProductNamesForCards(array_column($rejectedCards, 'card_id'));
        $new = $this->cardModel->getCardByUUId($id);

        // Store UTC values as data attributes for JavaScript to convert
        // JavaScript will detect the user's timezone and convert on page load
        $publish_date_utc = $new['publish_date'] ?? '';
        $archive_date_utc = $new['archive_date'] ?? '';

        // Initialize display variables (will be set by JavaScript after timezone detection)
        $publish_date_display = '';
        $archive_date_display = '';

        include 'views/' . $section_title . '.php';
    }

    public function updateCard($id, $card_title, $card_description, $card_link, $card_video, $card_image, $card_text, $section) {
    if (isset($_POST['card_title'])) {
        $content_type = $_POST['content_type'] ?? null;
        $open_new_tab = isset($_POST['open_new_tab']) ? 1 : 0;
        $enable_multiple_links = isset($_POST['enable_multiple_links']) ? 1 : 0;
        $display_on_home = isset($_POST['display_on_home']) ? 1 : 0;
        $product_id = null; // No longer stored in cards table
        $auto_notify = isset($_POST['auto_notify']) ? 1 : 0;

        // Handle publish_date and archive_date with timezone conversion
        $publish_date = null;
        $archive_date = null;
        $user_timezone = !empty($_POST['user_timezone']) ? $_POST['user_timezone'] : 'UTC';

        if (!empty($_POST['publish_date'])) {
            $publish_date = $this->convertUserTZToUTC($_POST['publish_date'], $user_timezone);
        }
        if (!empty($_POST['archive_date'])) {
            $archive_date = $this->convertUserTZToUTC($_POST['archive_date'], $user_timezone);
            if ($archive_date !== null) {
                $archiveDT = new DateTime($archive_date, new DateTimeZone('UTC'));
                if ($archiveDT->getTimestamp() < time()) {
                    $existing = $this->cardModel->getCardByUUId($id);
                    if (!$existing || $existing['archive_date'] !== $archive_date) {
                        header('Location: index.php?action=editNews&id=' . $id . '&notif=archive_past');
                        exit();
                    }
                }
            }
        }

        $updateResult = $this->cardModel->updateCard($card_title, $card_description, $card_link, $card_video, $card_image, $card_text, $content_type, $open_new_tab, $enable_multiple_links, $id, $display_on_home, $product_id, $publish_date, $archive_date, $auto_notify);

        // Save multiple products to junction table
        $card = $this->cardModel->getCardByUUId($id);
        if ($card && !is_string($card)) {
            $product_ids = array_filter(array_map('intval', $_POST['product_ids'] ?? []));
            $applies_to_all = isset($_POST['applies_to_all_products']) ? 1 : 0;
            $this->cardModel->saveCardProducts($card['card_id'], $product_ids, $applies_to_all);
        }

        header('Location: index.php?action=' . $section . '&notif=update');
    }
}

    public function deleteCard($id, $section) {
        $this->cardModel->deleteCard($id);
        header('Location: index.php?action=' . $section . '&notif=deleted');
    }

    public function sortCard($order) {
        $this->cardModel->sortCard($order);
    }

    public function toggleHomeDisplay($card_uuid, $display_value) {
        return $this->cardModel->toggleHomeDisplay($card_uuid, $display_value);
    }
}
