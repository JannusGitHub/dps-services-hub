<?php
    //if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit();
        }
    require 'shared/header.php';
?>
<main id="service-group" class="admin-page dashboard d-flex flex-nowrap">
    <?php require 'shared/menu.php'; ?>
    <div id="main-content" class="p-3">
        <div class="d-flex w-100 justify-content-between align-items-center">
            <h2><i class="bi bi-collection"></i> Service Groups</h2>
            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#cardCanvas" aria-controls="cardCanvas"><i class="bi bi-file-earmark-plus"></i> Add New</button>
        </div>
        <hr>
        <?php
            if (!empty($_GET['notif'])) {
                $notif = $_GET['notif'];
                if ($notif === 'add') {
                    echo '<div class="alert alert-info" role="alert">Item saved!</div>';
                } elseif ($notif === 'update') {
                    echo '<div class="alert alert-warning" role="alert">Item updated!</div>';
                } elseif ($notif === 'deleted') {
                    echo '<div class="alert alert-danger" role="alert">Item deleted!</div>';
                }
            }
        ?>
        <table id="dpsTable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($service_group as $sg): ?>
                <tr>
                    <td><?php echo $sg['service_name']; ?></td>
                    <td><?php echo $sg['service_description']; ?></td>
                    <td>
                        <a href="index.php?action=editServiceGroup&id=<?php echo $sg['service_uuid']; ?>" class="btn btn-outline-secondary mx-2"><i class="bi bi-pen"></i></a>
                        <button type="button" class="btn btn-outline-danger mx-2" data-bs-toggle="modal" data-bs-target="#confirmModal" data-bs-id="<?php echo $sg['service_uuid']; ?>" data-bs-title="<?php echo $sg['service_name']; ?>"><i class="bi bi-trash3"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>
<?php
    if(isset($single_sg)) {
        $formtitle = "Edit a Service Group";
        $name = $single_sg['service_name'];
        $description = $single_sg['service_description'];
        $action = 'index.php?action=updateServiceGroup&id=' . $single_sg['service_uuid'];
    } else {
        $formtitle = "Add a Service Group";
        $name = '';
        $description = '';
        $action = 'index.php?action=addServiceGroup';
    }
?>
<div id="cardCanvas" class="offcanvas offcanvas-end" tabindex="-1" aria-labelledby="offcanvasRightLabel" data-bs-scroll="true" data-bs-backdrop="true">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasRightLabel"><?php echo $formtitle; ?></h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form id="form" class="border p-3" action="<?php echo $action; ?>" method="POST">
        <div class="mb-3">
            <label class="form-label">Service Group Name</label>
            <input type="text" class="form-control" value="<?php echo $name; ?>" name="service_name" />
        </div>
        <div class="mb-3">
            <label class="form-label">Service Group Description</label>
            <div class="editor"><?php echo $description; ?></div>
            <input type="hidden" name="service_description" id="service_description" value="<?php echo $description; ?>" />
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
  </div>
</div>
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="confirmModal">Delete Card</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete <b><span id="cardToDelete"></span></b>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="" id="confirmDeleteLink" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>
<?php require 'shared/footer.php'; ?>
<script>
    function getUrlParameter(name) {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.get(name);
    }
    jQuery(document).ready(function() {
        if (getUrlParameter('action') === 'editServiceGroup') {
            var myOffcanvas = new bootstrap.Offcanvas($('#cardCanvas')[0]);
            myOffcanvas.show();
        }
        $('#confirmModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const itemId = button.attr('data-bs-id');
            const title = button.attr('data-bs-title');
            const deleteUrl = `index.php?action=deleteServiceGroup&id=${itemId}`;
            const modal = $(this);
            modal.find('.modal-body #cardToDelete').text(title);
            modal.find('#confirmDeleteLink').attr('href', deleteUrl);
        });

        const quill = new Quill('.editor', {
            theme: 'snow'
        });
        $('#form').on('submit', function () {
            let html = quill.root.innerHTML.trim();
            if (html === '<p><br></p>' || html === '<br>') {
                html = '';
            }
            $('#service_description').val(html);
        });
    });
</script>
