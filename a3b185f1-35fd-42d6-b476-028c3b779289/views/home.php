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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Page</h2>
            <?php
            $fe_link = (isset($_GET['action']) && $_GET['action'] === 'overview')
                ? 'https://services-hub.deltek.com/dps-service-hub/overview.php'
                : 'https://services-hub.deltek.com/dps-service-hub/index.php';
            ?>
            <a class="btn btn-primary" href="<?php echo $fe_link; ?>" target="_blank">View Page</a>
        </div>
        <hr>
        <?php
            $title = $page['page_title'] ?? '';
            $description = $page['page_description'] ?? '';
            $banner = $page['page_banner'] ?? '';
            $iframe = $page['page_iframe'] ?? '';  
            $isHome = ($_GET['action'] ?? '') === 'home';   
            if (isset($page)) {
                $action = $isHome ? 'index.php?action=updateHome' : 'index.php?action=updateOverview';
            } else {
                $action = $isHome ? 'index.php?action=addHome' : 'index.php?action=addOverview';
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
        <form id="home_form" class="border p-3" action="<?php echo $action; ?>" method="POST">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input id="home-title" type="text" class="form-control" value="<?php echo $title; ?>" name="page_title" />
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <div class="editor"><?php echo $description; ?></div>
                <input type="hidden" name="page_description" id="page_description" value="<?php echo $description; ?>" />
            </div>
            <input type="hidden" name="page_banner" id="uploaded_file" value="<?php echo $banner; ?>">
            <?php if(isset($_GET['action']) && $_GET['action'] == 'home'){ ?>
            <div class="mb-3">
                <label class="form-label">Banner Image</label>
                <div id="deletedimgmsg" class="alert alert-danger" role="alert" style="display: none;">
                    Image deleted. Please click the Save button.
                </div>
                <?php
                    if(!empty($banner)) {
                        echo '<img src="../logos/' . $banner . '" id="bannerimage" class="img-fluid my-3" />';
                    }
                ?>
                <div id="file-uploader">
                    <button class="btn btn-sm btn-info" id="pick-files">Select Files</button>
                    <button class="btn btn-sm btn-primary" id="upload-files">Upload</button>
                    <?php if(!empty($banner)) { ?>
                        <button type="button" class="btn btn-sm btn-danger" id="deleteimg" data-bs-toggle="modal" data-bs-target="#confirmModal">Delete Image</button>
                    <?php } ?>
                    <div id="file-list"></div>
                </div>
                
                <input type="hidden" name="page_iframe" value="">
            </div>
            <?php } else { ?>
                <div class="mb-3">
                    <label class="form-label">iFrame URL</label>
                    <input type="text" class="form-control" value="<?php echo $iframe; ?>" name="page_iframe" />
                </div>
            <?php } ?>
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
            <button type="submit" class="btn btn-success">Save</button>
        </form>
    </div>
</main>
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModal" aria-hidden="true">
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
                <button type="button" id="confirmDeleteLink" class="btn btn-danger">Delete</button>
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
    $(document).ready(function(){
        const quill = new Quill('.editor', {
            theme: 'snow'
        });
        $('#home_form').on('submit', function (e) {
            let html = quill.root.innerHTML.trim();
            if (html === '<p><br></p>' || html === '<br>') {
                html = '';
            }
            $('#page_description').val(html);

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
        $('#confirmDeleteLink').on('click', function (e) {
            e.preventDefault();
            $('#confirmModal').modal('hide');
            $('#bannerimage').hide();
            $('#uploaded_file').val('');
            $('#deletedimgmsg').show();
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

        // Handle email confirmation modal
        $('#emailConfirmYes').on('click', function() {
            $('#emailConfirmModal').modal('hide');
            $('#home_form')[0].submit(); // Submit the form
        });

        $('#emailConfirmNo').on('click', function() {
            $('#emailConfirmModal').modal('hide');
            $('#sendNotification').prop('checked', false); // Uncheck the notification checkbox
            $('#emailGroupsContainer').hide(); // Hide the email groups container
        });
    });
</script>