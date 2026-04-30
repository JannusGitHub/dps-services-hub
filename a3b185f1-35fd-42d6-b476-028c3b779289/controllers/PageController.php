<?php
require_once __DIR__ . '/../models/Page.php';

class PageController {
    private $db;
    private $pageModel;

    public function __construct($db) {
        $this->pageModel = new Page($db);
    }
    
    public function getPageModel() {
        return $this->pageModel;
    }

    public function listPages() {
        $pages = $this->pageModel->getAllPages();
        include 'views/pages.php';
    }
    
    public function editPage($id, $page_title) {
        $page = $this->pageModel->getPageById($id);
        include 'views/' . $page_title .'.php';
    }

    public function addPage($page_title, $page_description, $page_banner, $page_iframe, $page) {
        $this->pageModel->addPage($page_title, $page_description, $page_banner, $page_iframe);
        header('Location: index.php?action=' . $page . '&notif=add');
    }

    public function updatePage($id, $page_title, $page_description, $page_banner, $page_iframe, $page) {
        if (isset($_POST['page_title'])) {
            $updateResult = $this->pageModel->updatePage($page_title, $page_description, $page_banner, $page_iframe, $id);
            header('Location: index.php?action=' . $page . '&notif=update');
        }
    }

    public function getAllPages() {
        $pages = $this->pageModel->getAllPages();
        return $pages;
    }
}