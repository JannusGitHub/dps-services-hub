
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
            <h2><i class="bi bi-box-seam"></i> Packages</h2>
            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#cardCanvas" aria-controls="cardCanvas"><i class="bi bi-file-earmark-plus"></i> Add New</button>  
        </div>
        <hr>
        <?php
            if (!empty($_GET['notif'])) {
                $notif = $_GET['notif'];
                if ($notif === 'add') {
                    echo '<div class="alert alert-info" role="alert">Package saved!</div>';
                } elseif ($notif === 'update') {
                    echo '<div class="alert alert-warning" role="alert">Package updated!</div>';
                } elseif ($notif === 'deleted') {
                    echo '<div class="alert alert-danger" role="alert">Package deleted!</div>';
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
        <div id="saved-message" class="alert alert-info" role="alert" style="display:none;">Card saved!</div>
        <table id="dpsTable">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Brand Name</th>
                    <th>Package Name</th>
                    <th>Services Group</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($packages as $p): ?>
                <tr data-id="<?php echo $p['package_uuid']; ?>">
                    <td><?php echo $p['product_name']; ?></td>
                    <td><?php echo $p['brand_name']; ?></td>
                    <td><?php echo $p['package_name']; ?></td>
                    <td><?php echo $p['services']; ?></td>
                    <td style="width: 200px;">
                        <a href="index.php?action=editPackage&id=<?php echo $p['package_uuid']; ?>" class="btn btn-outline-secondary mx-1"><i class="bi bi-pen"></i></a>
                        <button type="button" class="btn btn-outline-danger mx-1" data-bs-toggle="modal" data-bs-target="#confirmModal" data-bs-id="<?php echo $p['package_uuid']; ?>" data-bs-title="<?php echo $p['package_name']; ?>"><i class="bi bi-trash3"></i></button>
                        <a href="../package.php?id=<?php echo $p['package_uuid']; ?>" class="btn btn-outline-success mx-1"><i class="bi bi-box-arrow-up-right"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>


<div id="cardCanvas" class="offcanvas offcanvas-end" tabindex="-1" aria-labelledby="offcanvasRightLabel" data-bs-scroll="true" data-bs-backdrop="true">
<?php
    function extractMemberIds($details) {
        $selected_ids = [];
        if (!empty($details)) {
            $members = explode(", ", $details);
            foreach ($members as $member) {
                $parts = explode(' - ', $member);
                if (isset($parts[1])) {
                    $selected_ids[] = $parts[1];
                }
            }
        }
        return $selected_ids;
    }

    if(isset($package)) {
        $formtitle = "Edit Package";
        $name = $package['package_name'];
        $action = 'index.php?action=updatePackage&id=' . $package['package_uuid'];
        $selectedProductId = $package['package_product'];
        $selectedBrandId = $package['package_brand'];
        $serviceNames = array_map('trim', explode(',', $package['services']));
        $serviceIds = array_map('intval', explode(',', $package['service_ids']));
        $package_flyer = $package['package_flyer'];
        $package_artefact = $package['package_artefact'];
        $selected_leader = extractMemberIds($package['accountable_leader_details']);
        $selected_pm = extractMemberIds($package['pm_details']);
        $selected_pmo = extractMemberIds($package['pmo_owner_details']);
        $selected_consultant = extractMemberIds($package['consulting_owner_details']);
    } else {
        $formtitle = "Add Package";
        $name = '';
        $action = 'index.php?action=addPackage';
        $selectedProductId = '';
        $selectedBrandId = '';
        $serviceNames = [];
        $serviceIds = [];
        $package_flyer = '';
        $package_artefact = '';
        $selected_leader = [];
        $selected_pm = [];
        $selected_pmo = [];
        $selected_consultant = [];
    }
?>
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasRightLabel"><?php echo $formtitle; ?></h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <form class="border p-3" action="<?php echo $action; ?>" method="POST">
        <div class="mb-3">
            <label class="form-label">Product</label>
            <select class="form-select" name="package_product" required>
                <?php if (!isset($package)): ?>
                    <option value="" selected disabled>Select Product</option>
                <?php endif; ?>
                <?php foreach ($products as $p) { ?>
                    <option value="<?php echo $p['product_id']; ?>" <?php echo ($p['product_id'] == $selectedProductId) ? 'selected' : ''; ?>>
                        <?php echo $p['product_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Brand</label>
            <select class="form-select" name="package_brand" required>
                <?php if (!isset($package)): ?>
                    <option value="" selected disabled>Select Brand</option>
                <?php endif; ?>
                <?php foreach ($brands as $b) { ?>
                    <option value="<?php echo $b['brand_id']; ?>" <?php echo ($b['brand_id'] == $selectedBrandId) ? 'selected' : ''; ?>>
                        <?php echo $b['brand_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Package Name</label>
            <input type="text" class="form-control" value="<?php echo $name; ?>" name="package_name" required />
        </div>
        <div class="mb-3">
            <label class="form-label">Service Group</label>
            <ul class="list-group">
                <?php foreach ($servicegroup as $sg) { ?>
                    <li class="list-group-item">
                        <?php $isChecked = in_array($sg['service_id'], $serviceIds) ? 'checked' : ''; ?>
                        <input class="form-check-input me-1" type="checkbox"
                            value="<?php echo $sg['service_id']; ?>"
                            name="service_group[]"
                            <?php echo $isChecked; ?>>
                        <label class="form-check-label"><?php echo htmlspecialchars($sg['service_name']); ?></label>
                    </li>
                <?php } ?>
            </ul>
        </div>
        <div class="mb-3">
            <label class="form-label">PM (POC)</label>
            <select id="pmo_owner" name="package_pmo_owner[]" multiple="multiple" class="form-control" style="width: 100%;">
                <?php
                if(!empty($pmo_owner_list)){
                    foreach ($pmo_owner_list as $member) {
                        $selected = (in_array($member['member_id'], $selected_pmo)) ? 'selected' : '';
                        echo '<option value="' . $member['member_id'] . '" ' . $selected . '>' . htmlspecialchars($member['member_name']) . '</option>';
                    }
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Consulting Owner (Lead SME)</label>
            <select id="consulting_owner" name="package_consulting_owner[]" multiple="multiple" class="form-control" style="width: 100%;">
                <?php
                    if(!empty($consulting_owner_list)){
                        foreach ($consulting_owner_list as $member) {
                            $selected = (in_array($member['member_id'], $selected_consultant)) ? 'selected' : '';
                            echo '<option value="' . $member['member_id'] . '" ' . $selected . '>' . htmlspecialchars($member['member_name']) . '</option>';
                        }
                    }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Accountable Leader</label>
            <select id="accountable_leader" name="package_accountable_leader[]" multiple="multiple" class="form-control" style="width: 100%;">
                <?php
                if(!empty($accountable_leader_list)){
                    foreach ($accountable_leader_list as $member) {
                        $selected = (in_array($member['member_id'], $selected_leader)) ? 'selected' : '';
                        echo '<option value="' . $member['member_id'] . '" ' . $selected . '>' . htmlspecialchars($member['member_name']) . '</option>';
                    }
                }
                ?>
            </select>
        </div>
        <!--<div class="mb-3">
            <label class="form-label">PM (Single Point of Contact)</label>
            <select id="pm" name="package_pm[]" multiple="multiple" class="form-control" style="width: 100%;">
                <?php
                if(!empty($pm_list)){
                    foreach ($pm_list as $member) {
                        $selected = (in_array($member['member_id'], $selected_pm)) ? 'selected' : '';
                        echo '<option value="' . $member['member_id'] . '" ' . $selected . '>' . htmlspecialchars($member['member_name']) . '</option>';
                    }
                }
                ?>
            </select>
        </div>-->
        
        
        <div class="mb-3">
            <label class="form-label">Package URL</label>
            <input type="text" class="form-control" 
                value="<?php echo $package_artefact; ?>" 
                name="package_artefact" 
                <?php echo ($_SESSION['user']['usertype'] === 'editor') ? 'disabled' : ''; ?> 
                style="<?php echo ($_SESSION['user']['usertype'] === 'editor') ? 'background-color: #f8f9fa; color: #6c757d;' : ''; ?>" />
                <?php if ($_SESSION['user']['usertype'] === 'editor'): ?>
                    <div class="alert alert-warning mb-3">
                        <small><i class="bi bi-info-circle"></i> Only administrators can access this field.</small>
                    </div>
                <?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Sales Flyer URL</label>
            <input type="text" class="form-control" value="<?php echo $package_flyer; ?>" name="package_flyer" />
        </div>
        
        <!-- Email Notification for Package -->
        <div class="mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="sendPackageNotification" name="send_package_notification" style="transform: scale(1.2);">
                            <label class="form-check-label fw-semibold text-primary" for="sendPackageNotification">
                                <i class="bi bi-envelope-at me-2"></i>Push this update to selected group
                            </label>
                        </div>
                    </div>
                    <div class="text-muted small mt-1 ms-4">
                        Send email notifications to selected email groups about this package update
                    </div>
                </div>
            </div>
        </div>
        <div id="packageEmailGroupsContainer" class="mb-3" style="display: none;">
            <div class="card email-groups-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="email-groups-header mb-3">
                        <i class="bi bi-people-fill"></i>
                        <span>Select Email Groups</span>
                    </div>
                    <select id="packageEmailGroupsSelect" name="package_email_groups[]" class="form-select" multiple="multiple" style="width: 100%;">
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
                        <span>Choose one or more groups to receive email notifications about this package update</span>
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

        // Initialize enhanced Select2 for package email groups
        $('#packageEmailGroupsSelect').select2({
            placeholder: '🎯 Choose email groups to notify...',
            allowClear: true,
            closeOnSelect: false,
            selectionCssClass: 'email-groups-select2',
            dropdownCssClass: 'email-groups-select2',
            width: '100%',
            theme: 'default'
        });

        $('#sendPackageNotification').on('change', function() {
            if (this.checked) {
                $('#packageEmailGroupsContainer').slideDown(300);
            } else {
                $('#packageEmailGroupsContainer').slideUp(300);
                $('#packageEmailGroupsSelect').val(null).trigger('change'); // Clear selections
            }
        });

        // Form submission handler for packages
        $('form').on('submit', function (e) {
            // Check if package notification checkbox is checked
            if ($('#sendPackageNotification').is(':checked')) {
                e.preventDefault(); // Prevent form submission
                
                // Get selected group names from Select2
                const selectedGroups = [];
                const selectedValues = $('#packageEmailGroupsSelect').val();
                
                if (selectedValues && selectedValues.length > 0) {
                    $('#packageEmailGroupsSelect option:selected').each(function() {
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
                    $('#packageEmailGroupsContainer').prepend(alertHtml);
                    setTimeout(() => {
                        $('.alert').alert('close');
                    }, 3000);
                }
            }
        });

        // Handle email confirmation modal
        $('#emailConfirmYes').on('click', function() {
            $('#emailConfirmModal').modal('hide');
            $('form')[0].submit(); // Submit the form
        });

        $('#emailConfirmNo').on('click', function() {
            $('#emailConfirmModal').modal('hide');
            $('#sendPackageNotification').prop('checked', false);
            $('#packageEmailGroupsContainer').hide();
            $('#packageEmailGroupsSelect').val(null).trigger('change');
        });

    });
</script>
