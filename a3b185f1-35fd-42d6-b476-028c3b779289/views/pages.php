
<?php
    //if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
    if (!isset($_SESSION['user'])) {
        header('Location: index.php');
        exit();
    }
    require 'shared/header.php';
?>
<main id="packages" class="admin-page dashboard d-flex flex-nowrap">
    <?php require 'shared/menu.php'; ?>
    <div id="main-content" class="p-3">
        <div class="d-flex w-100 justify-content-between align-items-center">
            <h2><i class="bi bi-file-earmark"></i> Subpages</h2>
            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#cardCanvas" aria-controls="cardCanvas"><i class="bi bi-file-earmark-plus"></i> Add New</button>  
        </div>
        <hr>
        <?php
            if (!empty($_GET['notif'])) {
                $notif = $_GET['notif'];
                if ($notif === 'add') {
                    echo '<div class="alert alert-info" role="alert">Page saved!</div>';
                } elseif ($notif === 'update') {
                    echo '<div class="alert alert-warning" role="alert">Page updated!</div>';
                } elseif ($notif === 'deleted') {
                    echo '<div class="alert alert-danger" role="alert">Page deleted!</div>';
                }
            }
        ?>
        <div id="saved-message" class="alert alert-info" role="alert" style="display:none;">Card saved!</div>
        <table id="dpsTable">
            <thead>
                <tr>
                    <th></th>
                    <th>Title</th>
                    <th>Date Created</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pages as $p): ?>
                <tr data-id="<?php echo $p['page_uuid']; ?>">
                    <td>
                        <?php if(!empty($p['page_banner'])){ ?>
                            <img src="../logos/<?php echo $p['page_banner']; ?>" width="100" />
                        <?php } else { ?>
                            <svg class="bd-placeholder-img img-thumbnail" width="100" height="100" xmlns="http://www.w3.org/2000/svg" role="img"preserveAspectRatio="xMidYMid slice">
                                <rect width="100%" height="100%" fill="#868e96"></rect>
                                <text x="50%" y="50%" fill="#dee2e6" dy=".3em" text-anchor="middle">No Image</text>
                            </svg>
                        <?php } ?>
                    </td>
                    <td><?php echo $p['page_title']; ?></td>
                    <td><?php echo $p['page_added']; ?></td>
                    <td><?php echo $p['page_status']; ?></td>
                    <td style="width: 200px;">
                        <a href="index.php?action=editPage&id=<?php echo $p['page_uuid']; ?>" class="btn btn-outline-secondary mx-1"><i class="bi bi-pen"></i></a>
                        <button type="button" class="btn btn-outline-danger mx-1" data-bs-toggle="modal" data-bs-target="#confirmModal" data-bs-id="<?php echo $p['page_uuid']; ?>" data-bs-title="<?php echo $p['page_title']; ?>"><i class="bi bi-trash3"></i></button>
                        <a href="../page.php?id=<?php echo $p['page_uuid']; ?>" class="btn btn-outline-success mx-1"><i class="bi bi-box-arrow-up-right"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>


<div id="cardCanvas" class="offcanvas offcanvas-end" tabindex="-1" aria-labelledby="offcanvasRightLabel" data-bs-scroll="true" data-bs-backdrop="true">
<?php
    if(isset($new)) {
        $formtitle = "Edit Page";
        $name = $new['page_title'];
        $page_leadtext = $new['page_leadtext'];
        $description = $new['page_description'];
        $link = $new['page_iframe'];
        $video = $new['page_banner'];
        $action = 'index.php?action=updatePage&id=' . $new['page_uuid'];
    } else {
        $formtitle = "Add Page";
        $name = '';
        $page_leadtext = '';
        $description = '';
        $link = '';
        $video = '';
        $logo = '';
        $action = 'index.php?action=addPage';
    }
?>
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasRightLabel"><?php echo $formtitle; ?></h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form class="border p-3" action="<?php echo $action; ?>" method="POST">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" value="<?php echo $name; ?>" name="page_title" />
        </div>
        <div class="mb-3">
            <label class="form-label">Lead Text</label>
            <input type="text" class="form-control" value="<?php echo $page_leadtext; ?>" name="page_leadtext" />
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="page_description"><?php echo $description; ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Link</label>
            <input type="text" class="form-control" value="<?php echo $link; ?>" name="page_iframe" />
        </div>
        <div class="mb-3">
            <label class="form-label">Image</label>
            <?php
                if(!empty($logo)) {
                    echo '<img src="../logos/' . $logo . '" class="img-fluid my-3" />';
                }
            ?>
            <input type="hidden" name="page_banner" id="uploaded_file" value="<?php echo $logo; ?>">
            <div id="file-uploader">
                <button class="btn btn-sm btn-info" id="pick-files">Select File</button>
                <button class="btn btn-sm btn-primary" id="upload-files">Upload</button>
                <div id="file-list"></div>
            </div>
        </div>
        <hr class="my-3">
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-lg btn-primary btn-with-upload">Save</button>
        </div>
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
        if (getUrlParameter('action') === 'editPackage') {
            var myOffcanvas = new bootstrap.Offcanvas($('#cardCanvas')[0]);
            myOffcanvas.show();
        }

        $('#confirmModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const itemId = button.attr('data-bs-id');
            const title = button.attr('data-bs-title');
            const deleteUrl = `index.php?action=deletePackage&id=${itemId}`;
            const modal = $(this);
            modal.find('.modal-body #cardToDelete').text(title);
            modal.find('#confirmDeleteLink').attr('href', deleteUrl);
        });

        initializeSelect2('#accountable_leader', 'getMember', 'accountable leader', true);
        //initializeSelect2('#pm', 'getMember', 'pm', true);
        initializeSelect2('#pmo_owner', 'getMember', 'pmo owner', true);
        initializeSelect2('#consulting_owner', 'getMember', 'consulting owner', true);
    });
</script>
