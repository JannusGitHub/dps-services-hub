<?php
    //if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
    if (!isset($_SESSION['user'])) {
        header('Location: index.php');
        exit();
    }
    require 'shared/header.php';
?>

<main id="brands" class="admin-page dashboard d-flex flex-nowrap">
    <?php require 'shared/menu.php'; ?>
    <div id="main-content" class="p-3">
        <h2><i class="bi bi-list-task"></i> Brands</h2>
        <hr>
        <div class="row">
            <div class="col">
            <?php
                if (!empty($_GET['notif'])) {
                    $notif = $_GET['notif'];
                    if ($notif === 'add') {
                        echo '<div class="alert alert-info" role="alert">Brand saved!</div>';
                    } elseif ($notif === 'update') {
                        echo '<div class="alert alert-warning" role="alert">Brand updated!</div>';
                    } elseif ($notif === 'deleted') {
                        echo '<div class="alert alert-danger" role="alert">Brand deleted!</div>';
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
                    <?php foreach ($brands as $b): ?>
                    <tr>
                        <td><?php echo $b['brand_name']; ?></td>
                        <td><?php echo $b['brand_description']; ?></td>
                        <td>
                            <a href="index.php?action=editBrand&id=<?php echo $b['brand_uuid']; ?>" class="btn btn-outline-secondary mx-2"><i class="bi bi-pen"></i></a>
                            <button type="button" class="btn btn-outline-danger mx-2" data-bs-toggle="modal" data-bs-target="#confirmModal" data-bs-id="<?php echo $b['brand_uuid']; ?>" data-bs-title="<?php echo $b['brand_name']; ?>"><i class="bi bi-trash3"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <div class="col-5">
                <?php
                    if(isset($brand)) {
                        echo "<h3>Edit a Brand</h3>";
                        $name = $brand['brand_name'];
                        $description = $brand['brand_description'];
                        $action = 'index.php?action=updateBrand&id=' . $brand['brand_uuid'];
                    } else {
                        echo "<h3>Add a Brand</h3>";
                        $name = '';
                        $description = '';
                        $action = 'index.php?action=addBrand';
                    }
                ?>

                <form id="brand_form" class="border p-3" action="<?php echo $action; ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Brand Name</label>
                        <input type="text" class="form-control" value="<?php echo $name; ?>" name="brand_name" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Brand Description</label>
                        <div class="editor"><?php echo $description; ?></div>
                        <input type="hidden" name="brand_description" id="brand_description" value="<?php echo $description; ?>" />
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
</main>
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
    $(document).ready(function(){
        const quill = new Quill('.editor', {
            theme: 'snow'
        });
        $('#brand_form').on('submit', function () {
            let html = quill.root.innerHTML.trim();
            if (html === '<p><br></p>' || html === '<br>') {
                html = '';
            }
            $('#brand_description').val(html);
        });
        $('#confirmModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const itemId = button.attr('data-bs-id');
            const title = button.attr('data-bs-title');
            const deleteUrl = `index.php?action=deleteBrand&id=${itemId}`;
            const modal = $(this);
            modal.find('.modal-body #cardToDelete').text(title);
            modal.find('#confirmDeleteLink').attr('href', deleteUrl);
        });
    });
</script>
