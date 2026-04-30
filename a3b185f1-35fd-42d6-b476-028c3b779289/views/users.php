<?php
   if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
        header('Location: index.php');
        exit();
    }
    require 'shared/header.php';
?>
<main id="users" class="admin-page dashboard d-flex flex-nowrap">
    <?php require 'shared/menu.php'; ?>
    <div id="main-content" class="p-3">
        <div class="d-flex w-100 justify-content-between align-items-center">
            <h2><i class="bi bi-person-circle"></i> Users </h2>
            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#cardCanvas" aria-controls="cardCanvas"><i class="bi bi-file-earmark-plus"></i> Add New</button>  
        </div>
        <hr>
        <?php
            if (!empty($_GET['notif'])) {
                $notif = $_GET['notif'];
                if ($notif === 'add') {
                    echo '<div class="alert alert-info" role="alert">User Saved!</div>';
                } elseif ($notif === 'update') {
                    echo '<div class="alert alert-warning" role="alert">User Updated!</div>';
                } elseif ($notif === 'deleted') {
                    echo '<div class="alert alert-danger" role="alert">User Deleted!</div>';
                } elseif ($notif === 'deactivated') {
                    echo '<div class="alert alert-warning" role="alert">User Deactivated!</div>';
                } elseif ($notif === 'activated') {
                    echo '<div class="alert alert-success" role="alert">User Activated!</div>';
                }
            }
        ?>
        <table id="dpsTable">
        <thead>
                <tr>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?php echo $u['username']; ?></td>
                    <td><?php echo $u['password']; ?></td>
                    <td><?php echo $u['usertype']; ?></td>
                    <td>
                        <span class="badge bg-<?php echo $u['user_status'] === 'active' ? 'success' : 'warning'; ?>">
                            <?php echo ucfirst($u['user_status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="index.php?action=editUser&id=<?php echo $u['uuid']; ?>" class="btn btn-outline-secondary mx-2" title="Edit"><i class="bi bi-pen"></i></a>
                        <?php if ($u['user_status'] === 'active'): ?>
                            <a href="index.php?action=deactivateUser&id=<?php echo $u['uuid']; ?>" class="btn btn-outline-warning mx-2" title="Deactivate"><i class="bi bi-pause-circle"></i></a>
                        <?php else: ?>
                            <a href="index.php?action=activateUser&id=<?php echo $u['uuid']; ?>" class="btn btn-outline-success mx-2" title="Activate"><i class="bi bi-play-circle"></i></a>
                        <?php endif; ?>
                        <button type="button" class="btn btn-outline-danger mx-2" data-bs-toggle="modal" data-bs-target="#confirmModal" data-bs-id="<?php echo $u['uuid']; ?>" data-bs-title="<?php echo $u['username']; ?>" title="Delete"><i class="bi bi-trash3"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<div id="cardCanvas" class="offcanvas offcanvas-end" tabindex="-1" aria-labelledby="offcanvasRightLabel" data-bs-scroll="true" data-bs-backdrop="true">
    <?php
        if(isset($user)) {
            $formtitle = "Edit User";
            $name = $user['username'];
            $password = $user['password'];
            $usertype = $user['usertype'];
            $action = 'index.php?action=updateUser&id=' . $user['uuid'];
        } else {
            $formtitle = "Add User";
            $name = '';
            $password = '';
            $usertype = '';
            $action = 'index.php?action=addUser';
        }
    ?>
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasRightLabel"><?php echo $formtitle; ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form class="border p-3" action="<?php echo $action; ?>" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" value="<?php echo $name; ?>" name="username" placeholder="Enter Username" required />
            </div>
            <div class="mb-3">
                <label class="form-label"><?php echo isset($user) ? 'New Password' : 'Password'; ?></label>
                <input type="text" class="form-control italic-placeholder" value="" name="password" 
                placeholder="<?php echo isset($user) ? 'Leave blank to keep current password' : 'Enter password'; ?>" />
            </div>
            <div class="mb-3">
                <label class="form-label">Type</label>
                <select class="form-select" name="usertype" required>
                    <?php 
                    $allUserTypes = ['admin', 'editor', 'user']; 
                    
                    foreach ($allUserTypes as $type) { 
                        $selected = ($type == $usertype) ? 'selected' : '';
                        echo "<option value='$type' $selected>$type</option>";
                    } 
                    ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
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
        if (getUrlParameter('action') === 'editUser') {
            var myOffcanvas = new bootstrap.Offcanvas($('#cardCanvas')[0]);
            myOffcanvas.show();
        }
        $('#confirmModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const itemId = button.attr('data-bs-id');
            const title = button.attr('data-bs-title');
            const deleteUrl = `index.php?action=deleteUser&id=${itemId}`;
            const modal = $(this);
            modal.find('.modal-body #cardToDelete').text(title);
            modal.find('#confirmDeleteLink').attr('href', deleteUrl);
        });

    });
</script>