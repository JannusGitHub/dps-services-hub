<?php
    //if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit();
        }
    require 'shared/header.php';
?>
<main id="home" class="admin-page dashboard d-flex flex-nowrap">
    <?php require 'shared/menu.php'; ?>
    <div id="main-content" class="p-3">
        <div class="d-flex w-100 justify-content-between align-items-center">
            <h2><i class="bi bi-cardpaper"></i> Services Catalog</h2>
        </div>
        <hr>
        <?php
            if(isset($section)) {
                $title = $section['section_title'];
                $description = $section['section_description'];
                $banner = $section['section_image'];
                $action = 'index.php?action=updateService';
            } else {
                $title = '';
                $description = '';
                $banner = '';
                $action = 'index.php?action=services';
            }
            if (!empty($_GET['notif'])) {
                $notif = $_GET['notif'];
                if ($notif === 'add') {
                    echo '<div class="alert alert-info" role="alert">Details saved!</div>';
                } elseif ($notif === 'update') {
                    echo '<div class="alert alert-warning" role="alert">Details updated!</div>';
                } elseif ($notif === 'deleted') {
                    echo '<div class="alert alert-danger" role="alert">Details deleted!</div>';
                }
                
                // Email notification messages
                if (!empty($_GET['email'])) {
                    $emailStatus = $_GET['email'];
                    if ($emailStatus === 'sent') {
                        echo '<div class="alert alert-success" role="alert"><i class="bi bi-check-circle"></i> Email notification sent successfully to selected groups!</div>';
                    } elseif ($emailStatus === 'failed') {
                        echo '<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle"></i> Email notification failed to send. Please check the error logs.</div>';
                    }
                }
            }
        ?>
        <form id="form_section" class="border p-3" action="<?php echo $action; ?>" method="POST">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input id="home-title" type="text" class="form-control" value="<?php echo $title; ?>" name="section_title" />
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <div id="editor1"><?php echo $description; ?></div>
                <input type="hidden" name="section_description" id="section_description" value="<?php echo $description; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Section Image</label>
                <div id="deletedimgmsg" class="alert alert-danger" role="alert" style="display: none;">
                    Image deleted. Please click the Save button.
                </div>
                <?php
                    if(!empty($banner)) {
                        echo '<img id="bannerimage" src="../logos/' . $banner . '" class="img-fluid my-3" width="200" />';
                    }
                ?>
                <input type="hidden" name="section_image" id="uploaded_file" value="<?php echo $banner; ?>">
                <div id="file-uploader">
                    <button class="btn btn-sm btn-info" id="pick-files">Select Files</button>
                    <button class="btn btn-sm btn-primary" id="upload-files">Upload</button>
                    <?php if(!empty($banner)) { ?>
                        <button type="button" class="btn btn-sm btn-danger" id="deleteimg" data-bs-toggle="modal" data-bs-target="#deleteImage">Delete Image</button>
                    <?php } ?>
                    <div id="file-list"></div>
                </div>
            </div>
            <div class="mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="sendNotification" name="send_notification" style="transform: scale(1.2);">
                                <label class="form-check-label fw-semibold text-primary" for="sendNotification">
                                    <i class="bi bi-envelope-at me-2"></i>Push this update to selected group
                                </label>
                            </div>
                        </div>
                        <div class="text-muted small mt-1 ms-4">
                            Send email notifications to selected email groups about this update
                        </div>
                    </div>
                </div>
            </div>
            <div id="emailGroupsContainer" class="mb-3" style="display: none;">
                <div class="card email-groups-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="email-groups-header mb-3">
                            <i class="bi bi-people-fill"></i>
                            <span>Select Email Groups</span>
                        </div>
                        <select id="emailGroupsSelect" name="email_groups[]" class="form-select" multiple="multiple" style="width: 100%;">
                            <?php
                            require_once __DIR__ . '/../controllers/EmailGroupController.php';
                            $db = getDB();
                            $emailGroupController = new EmailGroupController($db);
                            $emailGroups = $emailGroupController->getEmailGroupsForDropdown();
                            foreach ($emailGroups as $group) {
                                echo '<option value="' . htmlspecialchars($group['uuid']) . '">' . htmlspecialchars($group['group_name']) . '</option>';
                            }
                            ?>
                        </select>
                        <div class="email-groups-help-text">
                            <i class="bi bi-lightbulb"></i>
                            <span>Choose one or more groups to receive email notifications about this update</span>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-lg btn-primary">Save Section</button>
        </form>
        <div class="p-3 my-4 border">
            <div class="d-flex w-100 justify-content-between align-items-center pt-3">
                <h3>Services</h3>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#cardCanvas" aria-controls="cardCanvas"><i class="bi bi-file-earmark-plus"></i> Add Service</button>
            </div>
            <div id="saved-message" class="alert alert-info" role="alert" style="display:none;">Service saved!</div>
            <table id="dpsTable" class="table">
                <thead>
                    <tr>
                        <th></th>
                        <th></th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Link</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($card as $n): ?>
                    <tr data-id="<?php echo $n['card_id']; ?>">
                        <td><i class="bi bi-grip-vertical sort-icon"></i></td>
                        <td><img src="../logos/<?php echo $n['card_image']; ?>" class="img-fluid" width="150" /></td>
                        <td><?php echo $n['card_title']; ?></td>
                        <td><?php echo $n['card_description']; ?></td>
                        <td><a href="<?php echo $n['card_link']; ?>" target="_blank"><?php echo $n['card_link']; ?></a></td>
                        <td style="width: 150px;">
                            <a href="index.php?action=editService&id=<?php echo $n['card_uuid']; ?>" class="btn btn-outline-secondary mx-2"><i class="bi bi-pen"></i></a>
                            <button type="button" class="btn btn-outline-danger mx-2" data-bs-toggle="modal" data-bs-target="#confirmModal" data-bs-id="<?php echo $n['card_uuid']; ?>" data-bs-title="<?php echo $n['card_title']; ?>"><i class="bi bi-trash3"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>


<div id="cardCanvas" class="offcanvas offcanvas-end" tabindex="-1" aria-labelledby="offcanvasRightLabel" data-bs-scroll="true" data-bs-backdrop="true">
<?php
    if(isset($new)) {
        $formtitle = "Edit Service";
        $name = $new['card_title'];
        $description = $new['card_description'];
        $link = $new['card_link'];
        $video = $new['card_video'];
        $logo = $new['card_image'];
        $action = 'index.php?action=updateCardService&id=' . $new['card_uuid'];
    } else {
        $formtitle = "Add Service";
        $name = '';
        $description = '';
        $link = '';
        $video = '';
        $logo = '';
        $action = 'index.php?action=addService';
    }
?>
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasRightLabel"><?php echo $formtitle; ?></h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form id="form_sc" class="border p-3" action="<?php echo $action; ?>" method="POST">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" value="<?php echo $name; ?>" name="card_title" />
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <div id="editor2"><?php echo $description; ?></div>
            <input type="hidden" name="card_description" id="card_description" value="<?php echo $description; ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Link</label>
            <input type="text" class="form-control" value="<?php echo $link; ?>" name="card_link" />
        </div>
        <input type="hidden" class="form-control" value="<?php echo $video; ?>" name="card_video" />
        <div class="mb-3">
            <label class="form-label">Cover Image</label>
            <div id="deletedimgmsg2" class="alert alert-danger" role="alert" style="display: none;">
                Image deleted. Please click the Save button.
            </div>
            <?php
                if(!empty($logo)) {
                    echo '<img id="logoimg" src="../logos/' . $logo . '" class="img-fluid my-3" />';
                }
            ?>
            <input type="hidden" name="card_image" id="uploaded_file_two" value="<?php echo $logo; ?>">
            <div id="file-uploader-two">
                <button class="btn btn-sm btn-info" id="pick-files-two">Select File</button>
                <button class="btn btn-sm btn-primary" id="upload-files-two">Upload</button>
                <?php if(!empty($logo)) { ?>
                    <button type="button" class="btn btn-sm btn-danger" id="deleteimg2" data-bs-toggle="modal" data-bs-target="#deleteImage2">Delete Image</button>
                <?php } ?>
                <div id="file-list-two"></div>
            </div>
        </div>
        
        <!-- Email Notification for Individual Service -->
        <div class="mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="sendServiceNotification" name="send_service_notification" style="transform: scale(1.2);">
                            <label class="form-check-label fw-semibold text-primary" for="sendServiceNotification">
                                <i class="bi bi-envelope-at me-2"></i>Push this update to selected group
                            </label>
                        </div>
                    </div>
                    <div class="text-muted small mt-1 ms-4">
                        Send email notifications to selected email groups about this service update
                    </div>
                </div>
            </div>
        </div>
        <div id="serviceEmailGroupsContainer" class="mb-3" style="display: none;">
            <div class="card email-groups-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="email-groups-header mb-3">
                        <i class="bi bi-people-fill"></i>
                        <span>Select Email Groups</span>
                    </div>
                    <select id="serviceEmailGroupsSelect" name="service_email_groups[]" class="form-select" multiple="multiple" style="width: 100%;">
                        <?php
                        require_once __DIR__ . '/../controllers/EmailGroupController.php';
                        $db = getDB();
                        $emailGroupController = new EmailGroupController($db);
                        $emailGroups = $emailGroupController->getEmailGroupsForDropdown();
                        foreach ($emailGroups as $group) {
                            echo '<option value="' . htmlspecialchars($group['uuid']) . '">' . htmlspecialchars($group['group_name']) . '</option>';
                        }
                        ?>
                    </select>
                    <div class="email-groups-help-text">
                        <i class="bi bi-lightbulb"></i>
                        <span>Choose one or more groups to receive email notifications about this service update</span>
                    </div>
                </div>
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
<div class="modal fade" id="deleteImage2" tabindex="-1" aria-labelledby="confirmModal" aria-hidden="true">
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
                <button type="button" id="confirmDeleteImage2" class="btn btn-danger">Delete</button>
            </div>
        </div>
    </div>
</div>

<!-- Email Notification Confirmation Modal -->
<div class="modal fade" id="emailConfirmModal" tabindex="-1" aria-labelledby="emailConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="emailConfirmModalLabel">Confirm Email Notification</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Do you really want to push this update to the selected email group(s): <span id="selectedGroupNames" style="font-weight: bold; color: red;"></span>?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="emailConfirmNo" data-bs-dismiss="modal">No</button>
                <button type="button" class="btn btn-primary" id="emailConfirmYes">Yes</button>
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
        if (getUrlParameter('action') === 'editService') {
            var myOffcanvas = new bootstrap.Offcanvas($('#cardCanvas')[0]);
            myOffcanvas.show();
        }

        $('#confirmModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const itemId = button.attr('data-bs-id');
            const title = button.attr('data-bs-title');
            const deleteUrl = `index.php?action=deleteService&id=${itemId}`;
            const modal = $(this);
            modal.find('.modal-body #cardToDelete').text(title);
            modal.find('#confirmDeleteLink').attr('href', deleteUrl);
        });

        const quill1 = new Quill('#editor1', { theme: 'snow' });
        const quill2 = new Quill('#editor2', { theme: 'snow' });

        $('#form_section').on('submit', function (e) {
            let html = quill1.root.innerHTML.trim();
            if (html === '<p><br></p>' || html === '<br>') {
                html = '';
            }
            $('#section_description').val(html);

            // Check if notification checkbox is checked
            if ($('#sendNotification').is(':checked')) {
                e.preventDefault(); // Prevent form submission
                
                // Get selected group names from Select2
                const selectedGroups = [];
                const selectedValues = $('#emailGroupsSelect').val();
                
                if (selectedValues && selectedValues.length > 0) {
                    $('#emailGroupsSelect option:selected').each(function() {
                        selectedGroups.push($(this).text());
                    });
                    $('#selectedGroupNames').text(selectedGroups.join(', '));
                    $('#emailConfirmModal').modal('show');
                } else {
                    // Show a more styled alert
                    const alertHtml = `
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Please select at least one email group before saving.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;
                    $('#emailGroupsContainer').prepend(alertHtml);
                    setTimeout(() => {
                        $('.alert').alert('close');
                    }, 3000);
                }
            }
        });

        $('#form_sc').on('submit', function () {
            let html2 = quill2.root.innerHTML.trim();
            if (html2 === '<p><br></p>' || html2 === '<br>') {
                html2 = '';
            }
            $('#card_description').val(html2);
        });

        $('#confirmDeleteImage').on('click', function (e) {
            e.preventDefault();
            $('#deleteImage').modal('hide');
            $('#bannerimage').hide();
            $('#uploaded_file').val('');
            $('#deletedimgmsg').show();
        });

        $('#confirmDeleteImage2').on('click', function (e) {
            e.preventDefault();
            $('#deleteImage2').modal('hide');
            $('#logoimg').hide();
            $('#uploaded_file_two').val('');
            $('#deletedimgmsg2').show();
        });

        // Initialize enhanced Select2 for email groups
        $('#emailGroupsSelect').select2({
            placeholder: '🎯 Choose email groups to notify...',
            allowClear: true,
            closeOnSelect: false,
            selectionCssClass: 'email-groups-select2',
            dropdownCssClass: 'email-groups-select2',
            width: '100%',
            theme: 'default'
        });

        $('#sendNotification').on('change', function() {
            if (this.checked) {
                $('#emailGroupsContainer').slideDown(300);
            } else {
                $('#emailGroupsContainer').slideUp(300);
                $('#emailGroupsSelect').val(null).trigger('change'); // Clear selections
            }
        });

        // Initialize enhanced Select2 for individual service email groups
        $('#serviceEmailGroupsSelect').select2({
            placeholder: '🎯 Choose email groups to notify...',
            allowClear: true,
            closeOnSelect: false,
            selectionCssClass: 'email-groups-select2',
            dropdownCssClass: 'email-groups-select2',
            width: '100%',
            theme: 'default'
        });

        $('#sendServiceNotification').on('change', function() {
            if (this.checked) {
                $('#serviceEmailGroupsContainer').slideDown(300);
            } else {
                $('#serviceEmailGroupsContainer').slideUp(300);
                $('#serviceEmailGroupsSelect').val(null).trigger('change'); // Clear selections
            }
        });

        // Form submission handler for individual services
        $('#form_sc').on('submit', function (e) {
            let html = quill2.root.innerHTML.trim();
            if (html === '<p><br></p>' || html === '<br>') {
                html = '';
            }
            $('#card_description').val(html);

            // Check if service notification checkbox is checked
            if ($('#sendServiceNotification').is(':checked')) {
                e.preventDefault(); // Prevent form submission
                
                // Get selected group names from Select2
                const selectedGroups = [];
                const selectedValues = $('#serviceEmailGroupsSelect').val();
                
                if (selectedValues && selectedValues.length > 0) {
                    $('#serviceEmailGroupsSelect option:selected').each(function() {
                        selectedGroups.push($(this).text());
                    });
                    $('#selectedGroupNames').text(selectedGroups.join(', '));
                    $('#emailConfirmModal').modal('show');
                } else {
                    // Show a more styled alert
                    const alertHtml = `
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Please select at least one email group before saving.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;
                    $('#serviceEmailGroupsContainer').prepend(alertHtml);
                    setTimeout(() => {
                        $('.alert').alert('close');
                    }, 3000);
                }
            }
        });

        // Handle email confirmation modal
        $('#emailConfirmYes').on('click', function() {
            $('#emailConfirmModal').modal('hide');
            // Check which form triggered the modal and submit accordingly
            if ($('#sendNotification').is(':checked')) {
                $('#form_section')[0].submit(); // Submit the section form
            } else if ($('#sendServiceNotification').is(':checked')) {
                $('#form_sc')[0].submit(); // Submit the service form
            }
        });

        $('#emailConfirmNo').on('click', function() {
            $('#emailConfirmModal').modal('hide');
            // Uncheck whichever notification checkbox was checked
            if ($('#sendNotification').is(':checked')) {
                $('#sendNotification').prop('checked', false);
                $('#emailGroupsContainer').hide();
                $('#emailGroupsSelect').val(null).trigger('change');
            }
            if ($('#sendServiceNotification').is(':checked')) {
                $('#sendServiceNotification').prop('checked', false);
                $('#serviceEmailGroupsContainer').hide();
                $('#serviceEmailGroupsSelect').val(null).trigger('change');
            }
        });

    });
</script>
