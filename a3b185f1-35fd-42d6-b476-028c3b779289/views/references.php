<?php
    //if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit();
        }
    require 'shared/header.php';
    $section_id = 20;
?>
<main id="home" class="admin-page dashboard d-flex flex-nowrap">
    <?php require 'shared/menu.php'; ?>
    <div id="main-content" class="p-3">
        <div class="d-flex w-100 justify-content-between align-items-center">
            <h2><i class="bi bi-cardpaper"></i> <?php echo $section['section_title'] ?: 'Explore More'; ?></h2>
        </div>
        <hr>
        <?php
            if(isset($section)) {
                $title = $section['section_title'];
                $description = $section['section_description'];
                $banner = $section['section_image'];
                $action = 'index.php?action=updateReferenceSection';
            } else {
                $title = '';
                $description = '';
                $banner = '';
                $action = 'index.php?action=references';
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
                <input type="hidden" name="section_image" value="">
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
                <h3>Cards</h3>
                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#cardCanvas" aria-controls="cardCanvas"><i class="bi bi-file-earmark-plus"></i> Add New</button>
            </div>
            <div id="saved-message" class="alert alert-info" role="alert" style="display:none;">Card saved!</div>
            <table id="dpsTable" class="table">
                <thead>
                    <tr>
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
                        <td><?php echo $n['card_title']; ?></td>
                        <td><?php echo $n['card_description']; ?></td>
                        <td><a href="<?php echo $n['card_link']; ?>" target="_blank"><?php echo $n['card_link']; ?></a></td>
                        <td style="width: 150px;">
                            <a href="index.php?action=editReferences&id=<?php echo $n['card_uuid']; ?>" class="btn btn-outline-secondary mx-2"><i class="bi bi-pen"></i></a>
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
        $formtitle = "Edit References";
        $name = $new['card_title'];
        $description = $new['card_description'];
        $link = $new['card_link'];
        $video = $new['card_video'];
        $logo = $new['card_image'];
        $action = 'index.php?action=updateReferences&id=' . $new['card_uuid'];
    } else {
        $formtitle = "Add References";
        $name = '';
        $description = '';
        $link = '';
        $video = '';
        $logo = '';
        $action = 'index.php?action=addReferences';
    }
?>
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasRightLabel"><?php echo $formtitle; ?></h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form id="form_ref" class="border p-3" action="<?php echo $action; ?>" method="POST">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" value="<?php echo $name; ?>" name="card_title" required />
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" name="enable_multiple_links" id="enableMultipleLinks" <?php echo (isset($new['enable_multiple_links']) && $new['enable_multiple_links']) ? 'checked' : ''; ?>>
            <label class="form-check-label" for="enableMultipleLinks">Enable Multiple Links </label>
        </div>
        <div class="mb-3" id="descriptionContainer">
            <label class="form-label">Description</label>
            <div id="editor2"></div>
            <input type="hidden" name="card_description" id="card_description" value="<?php echo htmlspecialchars($description); ?>">
        </div>
        <div class="mb-3" id="linkFieldsContainer">
            <label class="form-label">Link</label>
            <input type="url" class="form-control" value="<?php echo $link; ?>" name="card_link" />
            
            <div class="form-check mt-2">
                <input type="checkbox" class="form-check-input" name="open_new_tab" id="openNewTab" 
                    <?php echo (isset($new['open_new_tab']) && $new['open_new_tab']) ? 'checked' : ''; ?>>
                <label class="form-check-label" for="openNewTab">Open link in new tab</label>
            </div>
        </div>
        <input type="hidden" name="content_type" value="link">
        <input type="hidden" class="form-control" value="<?php echo $video; ?>" name="card_video" />
        <input type="hidden" name="card_image" id="uploaded_file" value="<?php echo $logo; ?>">
        
        <!-- Email Notification for Individual Reference Card -->
        <div class="mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="sendReferenceNotification" name="send_reference_notification" style="transform: scale(1.2);">
                            <label class="form-check-label fw-semibold text-primary" for="sendReferenceNotification">
                                <i class="bi bi-envelope-at me-2"></i>Push this update to selected group
                            </label>
                        </div>
                    </div>
                    <div class="text-muted small mt-1 ms-4">
                        Send email notifications to selected email groups about this reference update
                    </div>
                </div>
            </div>
        </div>
        <div id="referenceEmailGroupsContainer" class="mb-3" style="display: none;">
            <div class="card email-groups-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="email-groups-header mb-3">
                        <i class="bi bi-people-fill"></i>
                        <span>Select Email Groups</span>
                    </div>
                    <select id="referenceEmailGroupsSelect" name="reference_email_groups[]" class="form-select" multiple="multiple" style="width: 100%;">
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
                        <span>Choose one or more groups to receive email notifications about this reference update</span>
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

<!-- Save Confirmation Modal -->
<div class="modal fade" id="saveConfirmModal" tabindex="-1" aria-labelledby="saveConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="saveConfirmModalLabel">Confirm Save</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to save this reference?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="saveConfirmNo" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveConfirmYes">Save</button>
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
        if (getUrlParameter('action') === 'editReferences') {
            var myOffcanvas = new bootstrap.Offcanvas($('#cardCanvas')[0]);
            myOffcanvas.show();
        }

        $('#confirmModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const itemId = button.attr('data-bs-id');
            const title = button.attr('data-bs-title');
            const deleteUrl = `index.php?action=deleteReferences&id=${itemId}`;
            const modal = $(this);
            modal.find('.modal-body #cardToDelete').text(title);
            modal.find('#confirmDeleteLink').attr('href', deleteUrl);
        });

        // Initialize Quill editors
        const quill1 = new Quill('#editor1', { theme: 'snow' });

        // Initialize Quill with custom link handler
        const quill2 = new Quill('#editor2', {
            theme: 'snow',
            modules: {
                toolbar: {
                    container: [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline'],
                        ['link'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        ['clean']
                    ],
                    handlers: {
                        link: function(value) {
                            if (value) {
                                const range = this.quill.getSelection();
                                if (range) {
                                    if (range.length > 0) {
                                        // Apply link to selected text
                                        this.quill.format('link', value);
                                    } else {
                                        // Prompt for link if no text selected
                                        const url = prompt('Enter the URL');
                                        if (url) {
                                            this.quill.format('link', url);
                                        }
                                    }
                                }
                            } else {
                                this.quill.format('link', false);
                            }
                        }
                    }
                }
            }
        });

        // Function to toggle the link button visibility
        function toggleLinkButton(enable) {
            const toolbar = quill2.getModule('toolbar');
            const linkButton = toolbar.container.querySelector('.ql-link');
            
            if (linkButton) {
                linkButton.style.display = enable ? '' : 'none';
            }
        }

        // Function to toggle fields based on checkbox
        function toggleFields() {
            const isChecked = $('#enableMultipleLinks').is(':checked');
            
            // Show description field
            $('#descriptionContainer').show();
            
            // Toggle link fields visibility
            $('#linkFieldsContainer').toggle(!isChecked);
            
            // Toggle link button in toolbar
            toggleLinkButton(isChecked);
            
            // If disabling multiple links, remove all links from content
            if (!isChecked) {
                const content = quill2.getContents();
                content.ops.forEach(op => {
                    if (op.attributes && op.attributes.link) {
                        delete op.attributes.link;
                    }
                });
                quill2.setContents(content);
            }
        }

        // Initialize on page load
        if(<?php echo isset($new) ? 'true' : 'false'; ?>) {
            // For editing existing reference
            $('#descriptionContainer').show();
            
            // Load content
            quill2.clipboard.dangerouslyPasteHTML(`<?php echo isset($new) ? addslashes($description) : ''; ?>`);
            
            // Set initial state based on checkbox
            toggleLinkButton($('#enableMultipleLinks').is(':checked'));
            toggleFields();
        } else {
            // For new reference - show description but hide link button initially
            $('#descriptionContainer').show();
            $('#enableMultipleLinks').prop('checked', false);
            toggleFields();
        }

        // Handle checkbox change
        $('#enableMultipleLinks').change(function() {
            $('#descriptionContainer').show();
            toggleFields();
        });
        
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

        $('#form_ref').on('submit', function() {
            let html = quill2.root.innerHTML.trim();
            if (html === '<p><br></p>' || html === '<br>') {
                html = '';
            }
            $('#card_description').val(html);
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

        // Initialize enhanced Select2 for individual reference email groups
        $('#referenceEmailGroupsSelect').select2({
            placeholder: '🎯 Choose email groups to notify...',
            allowClear: true,
            closeOnSelect: false,
            selectionCssClass: 'email-groups-select2',
            dropdownCssClass: 'email-groups-select2',
            width: '100%',
            theme: 'default'
        });

        $('#sendReferenceNotification').on('change', function() {
            if (this.checked) {
                $('#referenceEmailGroupsContainer').slideDown(300);
            } else {
                $('#referenceEmailGroupsContainer').slideUp(300);
                $('#referenceEmailGroupsSelect').val(null).trigger('change'); // Clear selections
            }
        });

        // Form submission handler for individual references
        $('#form_ref').on('submit', function (e) {
            let html = quill2.root.innerHTML.trim();
            if (html === '<p><br></p>' || html === '<br>') {
                html = '';
            }
            $('#card_description').val(html);

            // Check if reference notification checkbox is checked
            if ($('#sendReferenceNotification').is(':checked')) {
                e.preventDefault(); // Prevent form submission
                
                // Get selected group names from Select2
                const selectedGroups = [];
                const selectedValues = $('#referenceEmailGroupsSelect').val();
                
                if (selectedValues && selectedValues.length > 0) {
                    $('#referenceEmailGroupsSelect option:selected').each(function() {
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
                    $('#referenceEmailGroupsContainer').prepend(alertHtml);
                    setTimeout(() => {
                        $('.alert').alert('close');
                    }, 3000);
                }
            } else {
                // Show confirmation prompt for regular save action
                e.preventDefault();
                $('#saveConfirmModal').modal('show');
            }
        });

        // Handle email confirmation modal
        $('#emailConfirmYes').on('click', function() {
            $('#emailConfirmModal').modal('hide');
            // Check which form triggered the modal and submit accordingly
            if ($('#sendNotification').is(':checked')) {
                $('#form_section')[0].submit(); // Submit the section form
            } else if ($('#sendReferenceNotification').is(':checked')) {
                $('#form_ref')[0].submit(); // Submit the reference form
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
            if ($('#sendReferenceNotification').is(':checked')) {
                $('#sendReferenceNotification').prop('checked', false);
                $('#referenceEmailGroupsContainer').hide();
                $('#referenceEmailGroupsSelect').val(null).trigger('change');
            }
        });

        // Handle save confirmation modal
        $('#saveConfirmYes').on('click', function() {
            $('#saveConfirmModal').modal('hide');
            $('#form_ref')[0].submit(); // Submit the form
        });

        $('#saveConfirmNo').on('click', function() {
            $('#saveConfirmModal').modal('hide');
            // Do nothing - user cancelled the save
        });

    });
</script>
