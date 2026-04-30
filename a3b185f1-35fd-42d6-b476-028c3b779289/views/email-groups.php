<?php
   if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
        header('Location: index.php');
        exit();
    }
    require 'shared/header.php';
?>
<style>
/* Custom Select2 styling for email addresses */
.select2-container--default .select2-selection--multiple {
    border: 1px solid #dee2e6 !important;
    border-radius: 0.375rem !important;
    min-height: 38px !important;
    padding: 4px !important;
}

.select2-container--default .select2-selection--multiple:focus {
    border-color: #86b7fe !important;
    outline: 0 !important;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #1742f5 !important;
    border: 1px solid #1742f5 !important;
    color: white !important;
    border-radius: 0.25rem !important;
    padding: 2px 8px 2px 20px !important;
    margin: 2px !important;
    font-size: 0.875rem !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: white !important;
    margin-right: 5px !important;
    font-weight: bold !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #f8d7da !important;
}

.select2-dropdown {
    border: 1px solid #dee2e6 !important;
    border-radius: 0.375rem !important;
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
    background: linear-gradient(to right, #1742f5, #070d63) !important;
}

.select2-container--default .select2-search--inline .select2-search__field {
    margin-top: 4px !important;
    margin-bottom: 4px !important;
}

/* Email address validation styling */
.select2-container--default .select2-results__option[data-select2-tag="true"] {
    color: #198754 !important;
    font-style: italic;
}

.email-groups-selection .form-check {
    margin-bottom: 8px;
}

.email-list .badge {
    margin-right: 4px;
    margin-bottom: 4px;
}
</style>
<main id="email-groups" class="admin-page dashboard d-flex flex-nowrap">
    <?php require 'shared/menu.php'; ?>
    <div id="main-content" class="p-3">
        <div class="d-flex w-100 justify-content-between align-items-center">
            <h2><i class="bi bi-envelope-at"></i> Resource Group Management </h2>
            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#cardCanvas" aria-controls="cardCanvas"><i class="bi bi-file-earmark-plus"></i> Add New</button>  
        </div>
        <hr>
        <?php
            if (!empty($_GET['notif'])) {
                $notif = $_GET['notif'];
                if ($notif === 'add') {
                    echo '<div class="alert alert-info" role="alert">Resource Group Saved!</div>';
                } elseif ($notif === 'update') {
                    echo '<div class="alert alert-warning" role="alert">Resource Group Updated!</div>';
                } elseif ($notif === 'deleted') {
                    echo '<div class="alert alert-danger" role="alert">Resource Group Deleted!</div>';
                } elseif ($notif === 'error') {
                    $errMsg = htmlspecialchars($_GET['msg'] ?? 'An error occurred.');
                    echo '<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-circle me-1"></i>' . $errMsg . '</div>';
                }
            }
        ?>
        <table id="dpsTable">
        <thead>
                <tr>
                    <th>Group Name</th>
                    <th>Email Addresses</th>
                    <th>Subscribed News</th>
                    <th class="text-center" title="Groups marked here receive the automated Monthly Digest email">
                        Monthly Digest <i class="bi bi-info-circle text-muted" style="font-size:0.8rem;"></i>
                    </th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($emailGroups as $group): ?>
                <tr>
                    <td><?php echo htmlspecialchars($group['group_name']); ?></td>
                    <td>
                        <div class="email-list">
                            <?php
                            $emails = explode(',', $group['email_addresses']);
                            foreach ($emails as $email) {
                                $email = trim($email);
                                if (!empty($email)) {
                                    echo '<span class="badge me-1 mb-1" style="background:linear-gradient(to right,#1742f5,#070d63);">' . htmlspecialchars($email) . '</span>';
                                }
                            }
                            ?>
                        </div>
                    </td>
                    <td>
                        <?php if (!empty($group['news_cards'])): ?>
                            <?php foreach ($group['news_cards'] as $nc): ?>
                                <span class="badge bg-warning text-dark me-1 mb-1"><?php echo htmlspecialchars($nc['card_title']); ?></span>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <span class="badge bg-secondary me-1">All news (default)</span>
                            <div class="text-muted mt-1" style="font-size:0.75rem;">
                                <i class="bi bi-info-circle me-1"></i>No specific news assigned — this group will receive <strong>all active news</strong> for the month in the digest.
                            </div>
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <div class="form-check form-switch d-flex justify-content-center" title="Toggle Monthly Digest subscription">
                            <input class="form-check-input digest-toggle"
                                   type="checkbox"
                                   role="switch"
                                   data-group-uuid="<?php echo htmlspecialchars($group['uuid']); ?>"
                                   <?php echo (!empty($group['for_digest'])) ? 'checked' : ''; ?>
                                   style="cursor:pointer; transform:scale(1.2);">
                        </div>
                    </td>
                    <td>
                        <a href="index.php?action=editEmailGroup&id=<?php echo $group['uuid']; ?>" class="btn btn-outline-secondary mx-2" title="Edit"><i class="bi bi-pen"></i></a>
                        <button type="button" class="btn btn-outline-danger mx-2" data-bs-toggle="modal" data-bs-target="#confirmModal" data-bs-id="<?php echo $group['uuid']; ?>" data-bs-title="<?php echo htmlspecialchars($group['group_name']); ?>" title="Delete"><i class="bi bi-trash3"></i></button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<div id="cardCanvas" class="offcanvas offcanvas-end" tabindex="-1" aria-labelledby="offcanvasRightLabel" data-bs-scroll="true" data-bs-backdrop="true">
    <?php
        if(isset($emailGroup)) {
            $formtitle = "Edit Resource Group";
            $groupName = $emailGroup['group_name'];
            $emailAddresses = $emailGroup['email_addresses'];
            $action = 'index.php?action=updateEmailGroup&id=' . $emailGroup['uuid'];
        } else {
            $formtitle = "Add Resource Group";
            $groupName = '';
            $emailAddresses = '';
            $action = 'index.php?action=addEmailGroup';
        }
    ?>
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasRightLabel"><?php echo $formtitle; ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form class="border p-3" id="emailGroupForm" action="<?php echo $action; ?>" method="POST">
            <div id="formValidationError" class="alert alert-danger py-2 px-3 mb-3 small" style="display:none;"></div>
            <div class="mb-3">
                <label class="form-label">Group Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="groupNameInput" value="<?php echo htmlspecialchars($groupName); ?>" name="group_name" placeholder="Enter Group Name" />
            </div>
            <div class="mb-3">
                <label class="form-label">Email Addresses <span class="text-danger">*</span></label>
                <select class="form-select" id="emailAddressesSelect" name="email_addresses_select[]" multiple="multiple" style="width: 100%;">
                    <?php
                    if (!empty($emailAddresses)) {
                        $emails = explode(',', $emailAddresses);
                        foreach ($emails as $email) {
                            $email = trim($email);
                            if (!empty($email)) {
                                echo '<option value="' . htmlspecialchars($email) . '" selected>' . htmlspecialchars($email) . '</option>';
                            }
                        }
                    }
                    ?>
                </select>
                <input type="hidden" name="email_addresses" id="emailAddressesHidden" value="<?php echo htmlspecialchars($emailAddresses); ?>">
                <div id="emailValidationError" class="alert alert-warning py-2 px-3 mt-2 mb-0 small" style="display:none;"></div>
                <div class="form-text">
                    <strong>How to add emails:</strong>
                    <ul class="mb-1 mt-1">
                        <li>Type an email address and press Enter or comma/space to add</li>
                        <li>Click the ✕ next to any email address to remove it</li>
                        <li>Paste multiple emails separated by commas, spaces, or semicolons</li>
                    </ul>
                </div>
                
                <!-- Bulk Import Section -->
                <div class="mt-3">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#bulkImport">
                        <i class="bi bi-plus-circle"></i> Bulk Import Emails
                    </button>
                    <div class="collapse mt-2" id="bulkImport">
                        <div class="card card-body">
                            <label class="form-label">Paste multiple email addresses:</label>
                            <textarea class="form-control" id="bulkEmailInput" rows="3" 
                                placeholder="Paste emails separated by commas, spaces, or line breaks..."></textarea>
                            <button type="button" class="btn btn-primary btn-sm mt-2" onclick="importBulkEmails()">
                                Import Emails
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="confirmModal">Delete Resource Group</h1>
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
        if (getUrlParameter('action') === 'editEmailGroup') {
            var myOffcanvas = new bootstrap.Offcanvas($('#cardCanvas')[0]);
            myOffcanvas.show();
        }
        $('#confirmModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const itemId = button.attr('data-bs-id');
            const title = button.attr('data-bs-title');
            const deleteUrl = `index.php?action=deleteEmailGroup&id=${itemId}`;
            const modal = $(this);
            modal.find('.modal-body #cardToDelete').text(title);
            modal.find('#confirmDeleteLink').attr('href', deleteUrl);
        });

        // ── Email validation helpers ──────────────────────────────────
        // Requires at least one dot in the domain (e.g. user@example.com — rejects mich@test)
        var emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)+$/;
        var emailErrorTimeout = null;

        function showEmailError(message) {
            clearTimeout(emailErrorTimeout);
            $('#emailValidationError').text(message).show();
            emailErrorTimeout = setTimeout(function() {
                $('#emailValidationError').fadeOut();
            }, 3500);
        }

        function clearEmailError() {
            clearTimeout(emailErrorTimeout);
            $('#emailValidationError').hide().text('');
        }

        // Track whether the user is actively committing a tag (Enter / separator key)
        var userCommitting = false;
        $(document).on('keydown', '.select2-search__field', function(e) {
            if (e.key === 'Enter' || e.key === ',' || e.key === ' ' || e.key === ';') {
                userCommitting = true;
            }
        });

        // ── Select2 init ──────────────────────────────────────────────
        $('#emailAddressesSelect').select2({
            tags: true,
            tokenSeparators: [',', ' ', ';'],
            placeholder: 'Type an email and press Enter to add',
            allowClear: true,
            createTag: function(params) {
                var term = $.trim(params.term);
                if (term === '') return null;

                if (!emailRegex.test(term)) {
                    // Only show the error when the user actually tries to commit
                    if (userCommitting) {
                        showEmailError('Invalid email format: ' + term);
                        userCommitting = false;
                    }
                    return null;
                }

                var existing = $('#emailAddressesSelect').val() || [];
                if (existing.indexOf(term) !== -1) {
                    if (userCommitting) {
                        showEmailError('Email already added: ' + term);
                        userCommitting = false;
                    }
                    return null;
                }

                userCommitting = false;
                clearEmailError();
                return { id: term, text: term, newTag: true };
            },
            templateResult: function(data) {
                if (!data.id) return data.text;
                var $el = $('<span>').text(data.text);
                if (data.newTag) $el.append(' <small class="text-success">(press Enter to add)</small>');
                return $el;
            },
            templateSelection: function(data) { return data.text; }
        });

        // Sync hidden field whenever Select2 changes
        $('#emailAddressesSelect').on('change', function() {
            var vals = $(this).val();
            $('#emailAddressesHidden').val(vals ? vals.join(', ') : '');
            // Clear email error once a valid tag is added
            if (vals && vals.length) clearEmailError();
        });

        // Trigger on load to sync hidden field for edit mode
        $('#emailAddressesSelect').trigger('change');

        // ── Form submit validation ────────────────────────────────────
        $('#emailGroupForm').on('submit', function(e) {
            var errors = [];
            var groupName = $('#groupNameInput').val().trim();
            var emails    = $('#emailAddressesSelect').val();

            $('#groupNameInput').removeClass('is-invalid');
            $('#emailAddressesSelect').next('.select2-container').find('.select2-selection').css('border-color', '');
            $('#formValidationError').hide().html('');

            if (!groupName) {
                errors.push('Group Name is required.');
                $('#groupNameInput').addClass('is-invalid');
            }
            if (!emails || emails.length === 0) {
                errors.push('At least one email address is required.');
                // Highlight the Select2 container
                $('#emailAddressesSelect').next('.select2-container').find('.select2-selection').css('border-color', '#dc3545');
            }

            if (errors.length) {
                e.preventDefault();
                $('#formValidationError').html('<i class="bi bi-exclamation-circle me-1"></i>' + errors.join(' ')).show();
                return false;
            }
        });

        // Bulk import function
        window.importBulkEmails = function() {
            var bulkText = $('#bulkEmailInput').val();
            if (!bulkText.trim()) {
                showValidationMessage('Please enter email addresses to import');
                return;
            }
            
            // Split by various separators and clean up
            var emails = bulkText.split(/[,;\s\n\r]+/)
                .map(function(email) { return email.trim(); })
                .filter(function(email) { return email.length > 0; });
            
            var validEmails = [];
            var invalidEmails = [];
            var duplicateEmails = [];
            var existingValues = $('#emailAddressesSelect').val() || [];
            
            // Email validation regex
            // Requires at least one dot in the domain (e.g. user@example.com — rejects mich@test)
        var emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)+$/;
            
            emails.forEach(function(email) {
                if (!emailRegex.test(email)) {
                    invalidEmails.push(email);
                } else if (existingValues.indexOf(email) !== -1 || validEmails.indexOf(email) !== -1) {
                    duplicateEmails.push(email);
                } else {
                    validEmails.push(email);
                }
            });
            
            // Add valid emails to Select2
            validEmails.forEach(function(email) {
                var newOption = new Option(email, email, true, true);
                $('#emailAddressesSelect').append(newOption);
            });
            
            $('#emailAddressesSelect').trigger('change');
            
            // Show summary message
            var summaryMessage = '';
            if (validEmails.length > 0) {
                summaryMessage += validEmails.length + ' email(s) imported successfully. ';
            }
            if (invalidEmails.length > 0) {
                summaryMessage += invalidEmails.length + ' invalid email(s) skipped. ';
            }
            if (duplicateEmails.length > 0) {
                summaryMessage += duplicateEmails.length + ' duplicate(s) skipped. ';
            }
            
            if (summaryMessage) {
                var alertType = validEmails.length > 0 ? 'alert-success' : 'alert-warning';
                var $alert = $('<div class="alert ' + alertType + ' alert-dismissible fade show mt-2" role="alert">' +
                    '<small>' + summaryMessage + '</small>' +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                    '</div>');
                
                $('#bulkImport .card-body').append($alert);
                
                // Auto-dismiss after 5 seconds
                setTimeout(function() {
                    $alert.alert('close');
                }, 5000);
            }
            
            // Clear the textarea
            $('#bulkEmailInput').val('');
            
            // Collapse the bulk import section
            setTimeout(function() {
                $('#bulkImport').collapse('hide');
            }, 2000);
        };

        // Monthly Digest toggle
        $('.digest-toggle').on('change', function() {
            const checkbox  = $(this);
            const groupUuid = checkbox.data('group-uuid');
            const flagValue = checkbox.is(':checked') ? 1 : 0;

            $.ajax({
                url: 'index.php?action=toggleDigestGroup',
                method: 'POST',
                data: { group_uuid: groupUuid, flag_value: flagValue },
                success: function(response) {
                    try {
                        const result = JSON.parse(response);
                        if (result.success) {
                            const label   = flagValue ? 'Group added to Monthly Digest list.' : 'Group removed from Monthly Digest list.';
                            const cls     = flagValue ? 'alert-success' : 'alert-warning';
                            const $alert  = $(`<div class="alert ${cls} alert-dismissible fade show" role="alert"
                                style="position:fixed;top:20px;right:20px;z-index:9999;min-width:300px;">
                                ${label}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>`);
                            $('body').append($alert);
                            setTimeout(() => $alert.alert('close'), 3000);
                        } else {
                            alert('Failed to update digest setting.');
                            checkbox.prop('checked', !checkbox.is(':checked'));
                        }
                    } catch(e) {
                        alert('Error processing response.');
                        checkbox.prop('checked', !checkbox.is(':checked'));
                    }
                },
                error: function() {
                    alert('Error updating digest setting.');
                    checkbox.prop('checked', !checkbox.is(':checked'));
                }
            });
        });

        // Add email count display
        $('#emailAddressesSelect').on('change', function() {
            var count = $(this).val() ? $(this).val().length : 0;
            var countText = count + ' email address' + (count !== 1 ? 'es' : '') + ' added';
            
            // Remove existing count display
            $('.email-count').remove();
            
            // Add new count display
            if (count > 0) {
                $(this).parent().find('.form-text').after(
                    '<div class="email-count"><small class="text-muted">' + countText + '</small></div>'
                );
            }
        });
    });
</script>