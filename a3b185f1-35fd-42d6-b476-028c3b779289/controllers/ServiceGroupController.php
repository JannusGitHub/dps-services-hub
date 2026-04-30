<?php
require_once __DIR__ . '/../models/ServiceGroup.php';

class ServiceGroupController {
    private $db;
    private $servicegroupModel;

    public function __construct($db) {
        $this->servicegroupModel = new ServiceGroup($db);
    }

    public function getSGModel() {
        return $this->servicegroupModel;
    }

    public function listServiceGroup() {
        $service_group = $this->servicegroupModel->getAllServiceGroup();
        include 'views/service-group.php';
    }

    public function addServiceGroup($service_name, $service_description) {
        $this->servicegroupModel->addServiceGroup($service_name, $service_description);
        header('Location: index.php?action=service_group&notif=add');
    }

    public function editServiceGroup($id) {
        $service_group = $this->servicegroupModel->getAllServiceGroup();
        $single_sg = $this->servicegroupModel->getServiceGroupByUUId($id);
        include 'views/service-group.php';
    }

    public function updateServiceGroup($name, $description, $id) {
        if (isset($_POST['service_name'])) {
            $updateResult = $this->servicegroupModel->updateServiceGroup($name, $description, $id);
            header('Location: index.php?action=service_group&notif=update');
        }
    }

    public function deleteServiceGroup($id) {
        $this->servicegroupModel->deleteServiceGroup($id);
        header('Location: index.php?action=service_group&notif=deleted');
    }
    
}
