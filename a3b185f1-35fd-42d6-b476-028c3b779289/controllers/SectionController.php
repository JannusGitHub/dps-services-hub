<?php
require_once __DIR__ . '/../models/Section.php';

class SectionController {
    private $db;
    private $sectionModel;

    public function __construct($db) {
        $this->sectionModel = new Section($db);
    }

    public function getSectionModel() {
        return $this->sectionModel;
    }

    public function addSection($card_title) {
        $this->sectionModel->addSection($card_title);
        header('Location: index.php?action=card&notif=add');
    }

    public function editSection($id) {
        $section = $this->sectionModel->getSectionById($id);
    }

    public function updateSection($id, $section_title, $section_description, $section_image, $section) {
        if (isset($_POST['section_title'])) {
            $this->sectionModel->updateSection($section_title, $section_description, $section_image, $id);
            header('Location: index.php?action=' . $section . '&notif=update');
        }
    }
}
