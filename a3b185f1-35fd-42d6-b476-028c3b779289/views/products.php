<?php
    //if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit();
        }
    require 'shared/header.php';
?>

<main id="products" class="admin-page dashboard d-flex flex-nowrap">
    <?php require 'shared/menu.php'; ?>
    <div id="main-content" class="p-3">
        <h2><i class="bi bi-plugin"></i> Products</h2>
        <hr>
        <div class="row">
            <div class="col">
            <?php
                if (!empty($_GET['notif'])) {
                    $notif = $_GET['notif'];
                    if ($notif === 'add') {
                        echo '<div class="alert alert-info" role="alert">Product saved!</div>';
                    } elseif ($notif === 'update') {
                        echo '<div class="alert alert-warning" role="alert">Product updated!</div>';
                    } elseif ($notif === 'deleted') {
                        echo '<div class="alert alert-danger" role="alert">Product deleted!</div>';
                    }
                }
            ?>
            <table id="dpsTable">
                <thead>
                    <tr>
                        <th>Logo</th>
                        <th>Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><img src="../logos/<?php echo $p['logo']; ?>" class="img-fluid" width="200" /></td>
                        <td><?php echo $p['product_name']; ?></td>
                        <td>
                            <a href="index.php?action=editProduct&id=<?php echo $p['product_uuid']; ?>" class="btn btn-outline-secondary mx-1"><i class="bi bi-pen"></i></a>
                            <a href="#" class="btn btn-outline-danger mx-1" data-bs-toggle="modal" data-bs-target="#confirmModal" data-bs-id="<?php echo $p['product_uuid']; ?>" data-bs-title="<?php echo $p['product_name']; ?>"><i class="bi bi-trash3"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            </div>
            <div class="col-4">
                <?php
                    if(isset($product)) {
                        echo "<h3>Edit Product</h3>";
                        $name = $product['product_name'];
                        $logo = $product['logo'];
                        $action = 'index.php?action=updateProduct&id=' . $product['product_uuid'];
                    } else {
                        echo "<h3>Add Product</h3>";
                        $name = '';
                        $logo = '';
                        $action = 'index.php?action=addProduct';
                    }
                ?>

                <form class="border p-3" action="<?php echo $action; ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control" value="<?php echo $name; ?>" name="product_name" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Logo</label>
                        <div id="deletedimgmsg" class="alert alert-danger" role="alert" style="display: none;">
                            Image deleted. Please click the Save button.
                        </div>
                        <?php
                            if(!empty($logo)) {
                                echo '<img id="bannerimage" src="../logos/' . $logo . '" class="img-fluid my-3" />';
                            }
                        ?>
                        <input type="hidden" name="uploaded_file" id="uploaded_file" value="<?php echo $logo; ?>">
                        <div id="file-uploader">
                            <button class="btn btn-sm btn-info" id="pick-files">Select Files</button>
                            <button class="btn btn-sm btn-primary" id="upload-files">Upload</button>
                            <?php if(!empty($logo)) { ?>
                                <button type="button" class="btn btn-sm btn-danger" id="deleteimg" data-bs-toggle="modal" data-bs-target="#deleteImage">Delete Image</button>
                            <?php } ?>
                            <div id="file-list"></div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">Save</button>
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
<div class="modal fade" id="deleteImage" tabindex="-1" aria-labelledby="confirmModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="confirmModal">Delete Image</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this image</b>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirmDeleteImage" class="btn btn-danger">Delete</button>
            </div>
        </div>
    </div>
</div>
<?php require 'shared/footer.php'; ?>
<script>
    jQuery(document).ready(function() {
        $('#confirmModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const itemId = button.attr('data-bs-id');
            const title = button.attr('data-bs-title');
            const deleteUrl = `index.php?action=deleteProduct&id=${itemId}`;
            const modal = $(this);
            modal.find('.modal-body #cardToDelete').text(title);
            modal.find('#confirmDeleteLink').attr('href', deleteUrl);
        });
        $('#confirmDeleteImage').on('click', function (e) {
            e.preventDefault();
            $('#deleteImage').modal('hide');
            $('#bannerimage').hide();
            $('#uploaded_file').val('');
            $('#deletedimgmsg').show();
        });
    });
</script>
