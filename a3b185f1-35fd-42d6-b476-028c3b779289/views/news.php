<?php
    //if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit();
        }
    require 'shared/header.php';
    $section_id = 19;

    // Initialize date display variables (will be set by editCard if editing)
    $publish_date_display = $publish_date_display ?? '';
    $archive_date_display = $archive_date_display ?? '';

    // $cardGroupNames is set by CardController::listCard() via getGroupNamesForSection()
    if (!isset($cardGroupNames))       $cardGroupNames       = [];
    if (!isset($pendingCards))         $pendingCards         = [];
    if (!isset($rejectedCards))        $rejectedCards        = [];
    if (!isset($pendingCount))         $pendingCount         = 0;
    if (!isset($pendingProductNames))  $pendingProductNames  = [];
    if (!isset($rejectedProductNames)) $rejectedProductNames = [];
?>
<main id="home" class="admin-page dashboard d-flex flex-nowrap">
    <?php require 'shared/menu.php'; ?>
    <div id="main-content" class="p-3">
        <div class="d-flex w-100 justify-content-between align-items-center">
            <h2><i class="bi bi-cardpaper"></i> <?php echo $section['section_title'] ?: 'News and Announcements'; ?></h2>
        </div>
        <hr>
        <?php
            if(isset($section)) {
                $title = $section['section_title'];
                $description = $section['section_description'];
                $banner = $section['section_image'];
                $action = 'index.php?action=updateNewsSection';
            } else {
                $title = '';
                $description = '';
                $banner = '';
                $action = 'index.php?action=news';
            }
            // Save section description NOW before the offcanvas PHP block overwrites $description
            $sectionDesc = $description;
            if (!empty($_GET['notif'])) {
                $notif = $_GET['notif'];
                if ($notif === 'add') {
                    echo '<div class="alert alert-info" role="alert">Details saved!</div>';
                } elseif ($notif === 'update') {
                    echo '<div class="alert alert-warning" role="alert">Details updated!</div>';
                } elseif ($notif === 'deleted') {
                    echo '<div class="alert alert-danger" role="alert">Details deleted!</div>';
                } elseif ($notif === 'approved') {
                    echo '<div class="alert alert-success" role="alert"><i class="bi bi-check-circle me-1"></i> Submission approved and published!</div>';
                } elseif ($notif === 'rejected') {
                    echo '<div class="alert alert-warning" role="alert"><i class="bi bi-x-circle me-1"></i> Submission rejected. The submitter has been notified.</div>';
                } elseif ($notif === 'archive_past') {
                    echo '<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-1"></i> <strong>Archive date must be a future date.</strong> Please update the archive date and try again.</div>';
                } elseif ($notif === 'error') {
                    echo '<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle"></i> An error occurred. Please check your input and try again. If the problem persists, contact your administrator.</div>';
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

            // Monthly Digest send result
            if (!empty($_GET['digest'])) {
                $digestMsg = $_SESSION['digest_result'] ?? '';
                unset($_SESSION['digest_result']);
                if ($_GET['digest'] === 'sent') {
                    echo '<div class="alert alert-success" role="alert"><i class="bi bi-envelope-check me-2"></i>' . htmlspecialchars($digestMsg) . '</div>';
                } elseif ($_GET['digest'] === 'failed') {
                    echo '<div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-triangle me-2"></i>' . htmlspecialchars($digestMsg) . '</div>';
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
                <div id="editor1"></div>
                <input type="hidden" name="section_description" id="section_description" value="<?php echo htmlspecialchars($sectionDesc, ENT_QUOTES); ?>">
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

            <!-- Tab navigation -->
            <ul class="nav nav-tabs mt-3 mb-3" id="newsTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-cards-btn" data-bs-toggle="tab" data-bs-target="#tab-cards" type="button" role="tab">
                        Active
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-pending-btn" data-bs-toggle="tab" data-bs-target="#tab-pending" type="button" role="tab">
                        Pending
                        <?php if ($pendingCount > 0): ?>
                            <span class="badge bg-warning text-dark ms-1"><?php echo $pendingCount; ?></span>
                        <?php endif; ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-rejected-btn" data-bs-toggle="tab" data-bs-target="#tab-rejected" type="button" role="tab">
                        Rejected
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="newsTabsContent">

                <!-- ── All Cards tab ── -->
                <div class="tab-pane fade show active" id="tab-cards" role="tabpanel">
                    <div id="saved-message" class="alert alert-info" role="alert" style="display:none;">Card saved!</div>
                    <table id="dpsTable" class="table">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Order</th>
                                <th></th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Type</th>
                                <th style="max-width:120px;">Link</th>
                                <th style="max-width:120px;">Video</th>
                                <th>News</th>
                                <th>Month</th>
                                <th>Resource Group</th>
                                <th>Display on Home</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $order = 1;
                            foreach ($card as $n):
                            ?>
                            <tr data-id="<?php echo $n['card_id']; ?>">
                                <td><i class="bi bi-grip-vertical sort-icon"></i></td>
                                <td class="text-center">
                                    <span class="badge bg-primary" style="font-size: 0.9rem;"><?php echo $order; ?></span>
                                </td>
                                <td>
                                    <?php if(!empty($n['card_image'])): ?>
                                        <img src="../logos/<?php echo $n['card_image']; ?>" class="img-fluid" width="150" />
                                    <?php else: ?>
                                        <div style="width:150px; height:100px; background:#f0f0f0; display:flex; align-items:center; justify-content:center; color:#999;">
                                            No Image
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $n['card_title']; ?></td>
                                <td><?php echo $n['card_description']; ?></td>
                                <td><?php echo $n['content_type']; ?></td>
                                <td style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    <?php if(!empty($n['card_link'])): ?>
                                        <a href="<?php echo htmlspecialchars($n['card_link']); ?>" target="_blank" title="<?php echo htmlspecialchars($n['card_link']); ?>"><?php echo htmlspecialchars($n['card_link']); ?></a>
                                    <?php endif; ?>
                                </td>
                                <td style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    <?php if(!empty($n['card_video'])): ?>
                                        <a href="<?php echo htmlspecialchars($n['card_video']); ?>" target="_blank" title="<?php echo htmlspecialchars($n['card_video']); ?>"><?php echo htmlspecialchars($n['card_video']); ?></a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($n['content_type'] === 'news' && !empty($n['card_text'])): ?>
                                        <button class="btn btn-sm btn-outline-secondary view-content"
                                                data-title="<?php echo htmlspecialchars($n['card_title'], ENT_QUOTES); ?>"
                                                data-content="<?php echo htmlspecialchars($n['card_text'], ENT_QUOTES); ?>">
                                            View Content
                                        </button>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary" style="font-size:0.8rem;">
                                        <?php echo !empty($n['card_added']) ? date('M Y', strtotime($n['card_added'])) : '—'; ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $groups = $cardGroupNames[$n['card_id']] ?? [];
                                    if (!empty($groups)) {
                                        foreach ($groups as $_gname) {
                                            echo '<span class="badge bg-warning text-dark me-1">' . htmlspecialchars($_gname) . '</span>';
                                        }
                                    } else {
                                        echo '<span class="text-muted small">—</span>';
                                    }
                                    ?>
                                </td>
                                <td class="text-center">
                                    <div class="form-check form-switch d-flex justify-content-center">
                                        <input class="form-check-input home-display-toggle"
                                               type="checkbox"
                                               role="switch"
                                               data-card-uuid="<?php echo $n['card_uuid']; ?>"
                                               <?php echo (isset($n['display_on_home']) && $n['display_on_home'] == 1) ? 'checked' : ''; ?>
                                               style="cursor: pointer; transform: scale(1.2);">
                                    </div>
                                </td>
                                <td>
                                    <a href="index.php?action=editNews&id=<?php echo $n['card_uuid']; ?>" class="btn btn-outline-secondary mx-2"><i class="bi bi-pen"></i></a>
                                    <button type="button" class="btn btn-outline-danger mx-2" data-bs-toggle="modal" data-bs-target="#confirmModal" data-bs-id="<?php echo $n['card_uuid']; ?>" data-bs-title="<?php echo $n['card_title']; ?>" data-archive-date="<?php echo $n['archive_date'] ?? ''; ?>"><i class="bi bi-trash3"></i></button>
                                </td>
                            </tr>
                            <?php
                            $order++;
                            endforeach;
                            ?>
                        </tbody>
                    </table>
                </div>

                <!-- ── Pending tab ── -->
                <div class="tab-pane fade" id="tab-pending" role="tabpanel">
                    <?php if (empty($pendingCards)): ?>
                        <p class="text-muted py-4 text-center">No pending submissions.</p>
                    <?php else: ?>
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Submitter</th>
                                <th>Email</th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Product</th>
                                <th>Resource Groups</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pendingCards as $p): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($p['submitter_name'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars($p['submitter_email'] ?? '—'); ?></td>
                                <td><?php echo htmlspecialchars($p['card_title']); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($p['content_type'] ?? '—'); ?></span></td>
                                <td>
                                    <?php
                                    $_pProds = $pendingProductNames[$p['card_id']] ?? [];
                                    if (!empty($_pProds)) {
                                        foreach ($_pProds as $_pp) {
                                            echo '<span class="badge bg-primary me-1">' . htmlspecialchars($_pp) . '</span>';
                                        }
                                    } elseif (!empty($p['applies_to_all_products'])) {
                                        echo '<span class="badge bg-info text-dark">All Products</span>';
                                    } else {
                                        echo '<span class="text-muted small">—</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    $pGroups = $cardGroupNames[$p['card_id']] ?? [];
                                    if (!empty($pGroups)) {
                                        foreach ($pGroups as $_pg) {
                                            echo '<span class="badge bg-warning text-dark me-1">' . htmlspecialchars($_pg) . '</span>';
                                        }
                                    } else {
                                        echo '<span class="text-muted small">—</span>';
                                    }
                                    ?>
                                </td>
                                <td class="text-nowrap"><?php echo !empty($p['card_added']) ? date('M d, Y', strtotime($p['card_added'])) : '—'; ?></td>
                                <td class="text-nowrap">
                                    <?php
                                    $_pProdNames = $pendingProductNames[$p['card_id']] ?? [];
                                    $_pProdStr   = !empty($p['applies_to_all_products']) ? 'All Products' : implode(', ', $_pProdNames);
                                    ?>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary review-pending-btn me-1"
                                            data-uuid="<?php echo $p['card_uuid']; ?>"
                                            data-title="<?php echo htmlspecialchars($p['card_title'], ENT_QUOTES); ?>"
                                            data-description="<?php echo htmlspecialchars($p['card_description'] ?? '', ENT_QUOTES); ?>"
                                            data-type="<?php echo htmlspecialchars($p['content_type'] ?? '', ENT_QUOTES); ?>"
                                            data-image="<?php echo htmlspecialchars($p['card_image'] ?? '', ENT_QUOTES); ?>"
                                            data-link="<?php echo htmlspecialchars($p['card_link'] ?? '', ENT_QUOTES); ?>"
                                            data-video="<?php echo htmlspecialchars($p['card_video'] ?? '', ENT_QUOTES); ?>"
                                            data-text="<?php echo htmlspecialchars($p['card_text'] ?? '', ENT_QUOTES); ?>"
                                            data-submitter="<?php echo htmlspecialchars($p['submitter_name'] ?? '', ENT_QUOTES); ?>"
                                            data-email="<?php echo htmlspecialchars($p['submitter_email'] ?? '', ENT_QUOTES); ?>"
                                            data-product="<?php echo htmlspecialchars($_pProdStr, ENT_QUOTES); ?>"
                                            data-groups="<?php echo htmlspecialchars(implode(', ', $cardGroupNames[$p['card_id']] ?? []), ENT_QUOTES); ?>"
                                            data-submitted="<?php echo !empty($p['card_added']) ? date('M d, Y', strtotime($p['card_added'])) : '—'; ?>">
                                        <i class="bi bi-eye"></i> Review
                                    </button>
                                    <a href="index.php?action=approvePendingNews&id=<?php echo $p['card_uuid']; ?>"
                                       class="btn btn-sm btn-outline-success me-1"
                                       onclick="return confirm('Approve this submission and publish it?')">
                                        <i class="bi bi-check-lg"></i> Approve
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger reject-btn"
                                            data-uuid="<?php echo $p['card_uuid']; ?>"
                                            data-title="<?php echo htmlspecialchars($p['card_title'], ENT_QUOTES); ?>">
                                        <i class="bi bi-x-lg"></i> Reject
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>

                <!-- ── Rejected tab ── -->
                <div class="tab-pane fade" id="tab-rejected" role="tabpanel">
                    <?php if (empty($rejectedCards)): ?>
                        <p class="text-muted py-4 text-center">No rejected submissions.</p>
                    <?php else: ?>
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Submitter</th>
                                <th>Title</th>
                                <th>Type</th>
                                <th>Product</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rejectedCards as $r): ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($r['submitter_name'] ?? '—'); ?>
                                    <?php if (!empty($r['submitter_email'])): ?>
                                        <br><small class="text-muted"><?php echo htmlspecialchars($r['submitter_email']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($r['card_title']); ?></td>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($r['content_type'] ?? '—'); ?></span></td>
                                <td>
                                    <?php
                                    $_rProds = $rejectedProductNames[$r['card_id']] ?? [];
                                    if (!empty($_rProds)) {
                                        foreach ($_rProds as $_rp) {
                                            echo '<span class="badge bg-primary me-1">' . htmlspecialchars($_rp) . '</span>';
                                        }
                                    } elseif (!empty($r['applies_to_all_products'])) {
                                        echo '<span class="badge bg-info text-dark">All Products</span>';
                                    } else {
                                        echo '<span class="text-muted small">—</span>';
                                    }
                                    ?>
                                </td>
                                <td class="text-nowrap"><?php echo !empty($r['card_added']) ? date('M d, Y', strtotime($r['card_added'])) : '—'; ?></td>
                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#confirmModal"
                                            data-bs-id="<?php echo $r['card_uuid']; ?>"
                                            data-bs-title="<?php echo htmlspecialchars($r['card_title'], ENT_QUOTES); ?>">
                                        <i class="bi bi-trash3"></i> Delete
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>

            </div><!-- /tab-content -->
        </div>

    </div>
</main>


<div id="cardCanvas" class="offcanvas offcanvas-end" tabindex="-1" aria-labelledby="offcanvasRightLabel" data-bs-scroll="true" data-bs-backdrop="true">
<?php
    if(isset($new)) {
        $formtitle = "Edit News/Announcements";
        $name = $new['card_title'];
        $description = $new['card_description'];
        $link = $new['card_link'];
        $video = $new['card_video'];
        $logo = $new['card_image'];
        $text = $new['card_text'];
        $product_id = $new['product_id'] ?? null;
        $action = 'index.php?action=updateNews&id=' . $new['card_uuid'];
    } else {
        $formtitle = "Add News/Announcements";
        $name = '';
        $description = '';
        $link = '';
        $video = '';
        $logo = '';
        $text = '';
        $product_id = null;
        $action = 'index.php?action=addNews';
    }
?>
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasRightLabel"><?php echo $formtitle; ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form id="form_news" class="border p-3" action="<?php echo $action; ?>" method="POST" enctype="multipart/form-data">
            <div id="newsFormError" class="alert alert-danger py-2 px-3 mb-3 small" style="display:none;"></div>
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" value="<?php echo $name; ?>" name="card_title" required />
            </div>
            <div class="mb-3">
                <label class="form-label">Description <small class="text-muted fw-normal">(max 20 characters)</small></label>
                <div id="editor2"></div>
                <div class="d-flex justify-content-between align-items-center mt-1">
                    <small id="descCharWarning" class="text-danger" style="display:none;"><i class="bi bi-exclamation-triangle me-1"></i>Description exceeds the 20-character limit.</small>
                    <small id="descCharCount" class="text-muted ms-auto">0 / 20</small>
                </div>
                <input type="hidden" name="card_description" id="card_description" value="<?php echo htmlspecialchars($description); ?>">
            </div>

            <!-- Cover Image Section (shown for all content types) -->
            <div class="mb-3">
                <label class="form-label">Cover Image</label>
                <div id="deletedimgmsg" class="alert alert-danger" role="alert" style="display: none;">
                    Image deleted. Please click the Save button.
                </div>
                <?php if(!empty($logo)): ?>
                    <img id="bannerimage" src="../logos/<?php echo $logo; ?>" class="img-fluid my-3" style="max-height: 200px;" />
                <?php endif; ?>
                <input type="hidden" name="card_image" id="uploaded_file" value="<?php echo $logo; ?>">
                <div id="file-uploader">
                    <button class="btn btn-sm btn-info" id="pick-files">Select File</button>
                    <button class="btn btn-sm btn-primary" id="upload-files">Upload</button>
                    <?php if(!empty($logo)): ?>
                        <button type="button" class="btn btn-sm btn-danger" id="deleteimg" data-bs-toggle="modal" data-bs-target="#deleteImage">Delete Image</button>
                    <?php endif; ?>
                    <div id="file-list"></div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Content Type</label>
                <select class="form-select" id="contentType" name="content_type" required>
                    <?php if (!isset($new)): ?>
                        <option value="" selected disabled>Select Content Type</option>
                    <?php endif; ?>
                    <option value="link" <?php echo (isset($new['content_type']) && $new['content_type'] === 'link') ? 'selected' : ''; ?>>Link</option>
                    <option value="news" <?php echo (isset($new['content_type']) && $new['content_type'] === 'news') ? 'selected' : ''; ?>>News</option>
                    <option value="video" <?php echo (isset($new['content_type']) && $new['content_type'] === 'video') ? 'selected' : ''; ?>>Video</option>
                </select>
            </div>
            
            <!-- Link Fields (shown when Link is selected) -->
            <div id="linkFields" class="content-fields" style="display: none;">
                <div class="mb-3">
                    <label class="form-label">Link URL</label>
                    <input type="url" class="form-control" value="<?php echo $link; ?>" name="card_link" />
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="open_new_tab" id="openNewTab" <?php echo (isset($new['open_new_tab']) && $new['open_new_tab']) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="openNewTab">Open link in new tab</label>
                </div>
            </div>
            
            <!-- News Fields (shown when News is selected) -->
            <div id="newsFields" class="content-fields" style="display: none;">
                <div class="mb-3">
                    <label class="form-label">Text Content</label>
                    <div id="editor3"></div>
                    <input type="hidden" name="card_text" id="card_text" value="<?php echo htmlspecialchars($text); ?>">
                </div>
            </div>
            
            <!-- Video Fields (shown when Video is selected) -->
            <div id="videoFields" class="content-fields" style="display: none;">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Video URL</label>
                    <div class="input-group">
                        <input type="url" class="form-control" id="videoUrlInput" value="<?php echo $video; ?>" name="card_video" placeholder="Paste video URL here..." />
                        <button class="btn btn-outline-secondary" type="button" id="clearVideoUrl" title="Clear" style="display:none;"><i class="bi bi-x-lg"></i></button>
                    </div>
                    <small class="text-muted">URL must be a direct video file link ending in <strong>.mp4, .mov, .mkv, .webm,</strong> or <strong>.avi</strong> — not a general page link.</small>
                    <div id="videoUrlFormatError" class="invalid-feedback" style="display:none;">Invalid video URL. The link must end in .mp4, .mov, .mkv, .webm, or .avi (e.g. https://education.deltek.com/.../video.mp4).</div>
                </div>

                <div class="mb-3">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="toggleVideoUploader">
                        <i class="bi bi-cloud-upload me-1"></i> Upload a video file
                    </button>
                </div>

                <div id="videoUploaderArea" style="display:none;" class="card border-0 shadow-sm mb-3" style="background:#f8f9fa;">
                    <div class="card-body p-3">

                        <!-- IDLE: drop zone -->
                        <div id="videoStateIdle">
                            <div id="videoDrop" class="text-center py-4 px-3 rounded"
                                 style="border:2px dashed #ced4da; cursor:pointer; transition:border-color .2s, background .2s;">
                                <i class="bi bi-film" style="font-size:2.5rem; color:#6c757d;"></i>
                                <p class="fw-semibold mt-2 mb-1">Drag &amp; drop your video here</p>
                                <p class="text-muted small mb-3">MP4, MOV, MKV, WebM, AVI &mdash; up to 200 MB</p>
                                <button type="button" class="btn btn-primary btn-sm px-3" id="browseVideoBtn">
                                    <i class="bi bi-folder2-open me-1"></i> Browse File
                                </button>
                                <input type="file" id="videoFileInput" accept="video/*" style="display:none;" />
                            </div>
                        </div>

                        <!-- UPLOADING: progress -->
                        <div id="videoStateProgress" style="display:none;" class="text-center py-3">
                            <i class="bi bi-cloud-upload" style="font-size:2.2rem; color:#0d6efd;"></i>
                            <p class="fw-semibold mt-2 mb-1" id="videoUploadingLabel">Uploading...</p>
                            <p id="videoFileName" class="text-muted small text-truncate mb-3" style="max-width:100%;"></p>
                            <div class="progress mb-1" style="height:10px; border-radius:6px;">
                                <div id="videoProgressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                                     style="width:0%; border-radius:6px;"></div>
                            </div>
                            <small id="videoUploadPercent" class="text-muted">0%</small>
                        </div>

                        <!-- SUCCESS -->
                        <div id="videoStateSuccess" style="display:none;" class="text-center py-3">
                            <i class="bi bi-check-circle-fill text-success" style="font-size:2.5rem;"></i>
                            <p class="fw-semibold mt-2 mb-1">Upload complete!</p>
                            <p class="text-muted small mb-3">The Video URL field above has been filled in.</p>
                            <div class="d-flex gap-2 justify-content-center flex-wrap">
                                <button type="button" class="btn btn-sm btn-success" id="copyVideoUrl">
                                    <i class="bi bi-clipboard me-1"></i> Copy URL
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="uploadAnotherVideo">
                                    <i class="bi bi-arrow-repeat me-1"></i> Upload another
                                </button>
                            </div>
                        </div>

                        <!-- ERROR -->
                        <div id="videoStateError" style="display:none;" class="text-center py-3">
                            <i class="bi bi-exclamation-circle-fill text-danger" style="font-size:2.5rem;"></i>
                            <p class="fw-semibold mt-2 mb-1">Upload failed</p>
                            <p id="videoUploadErrorMsg" class="text-muted small mb-3"></p>
                            <button type="button" class="btn btn-sm btn-outline-danger" id="retryVideoUpload">
                                <i class="bi bi-arrow-repeat me-1"></i> Try again
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Product Selection (Multi-select) -->
            <div class="mb-3">
                <label class="form-label">Products <span class="text-danger">*</span></label>
                <div class="card border-0 shadow-sm mb-2" style="background: #f8f9fa;">
                    <div class="card-body p-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="appliesToAllProducts" name="applies_to_all_products" style="transform: scale(1.2);" <?php echo (isset($new['applies_to_all_products']) && $new['applies_to_all_products'] == 1) ? 'checked' : ''; ?>>
                            <label class="form-check-label fw-semibold text-primary" for="appliesToAllProducts">
                                <i class="bi bi-check-all me-2"></i>Applies to All Products
                            </label>
                        </div>
                        <p class="text-muted small mt-2 mb-0">When checked, this card is relevant to all products and won't require a specific product selection.</p>
                    </div>
                </div>
                <select class="form-select" id="productSelect" name="product_ids[]" multiple="multiple" style="width:100%;" required>
                    <?php
                    require_once __DIR__ . '/../controllers/ProductController.php';
                    $db = getDB();
                    $productController = new ProductController($db);
                    $products = $productController->getProductModel()->getAllProducts();
                    $existingProductIds = [];
                    if (isset($new)) {
                        $_productIds = $cardModel->getCardProductIds((int)$new['card_id']);
                        $existingProductIds = array_map('intval', $_productIds);
                    }
                    foreach ($products as $product) {
                        $selected = in_array((int)$product['product_id'], $existingProductIds) ? 'selected' : '';
                        echo '<option value="' . (int)$product['product_id'] . '" ' . $selected . '>' . htmlspecialchars($product['product_name']) . '</option>';
                    }
                    ?>
                </select>
                <small class="form-text text-muted d-block mt-2">Select one or more products. If "Applies to All Products" is checked, product selection is ignored.</small>
            </div>

            <!-- Resource Group (multi-select) -->
            <div class="mb-3">
                <label class="form-label">Resource Group <span class="text-danger">*</span></label>
                <select class="form-select" id="emailGroupFilterSelect" name="email_group_ids[]" multiple="multiple" style="width:100%;" required>
                    <?php
                    require_once __DIR__ . '/../controllers/EmailGroupController.php';
                    $_egdb = getDB();
                    $_egCtrl = new EmailGroupController($_egdb);
                    $_egGroups = $_egCtrl->getEmailGroupsForDropdown();
                    $_existingGroupIds = [];
                    if (isset($new)) {
                        require_once __DIR__ . '/../models/Card.php';
                        $_cgModel = new Card($_egdb);
                        $_existingGroupIds = $_cgModel->getCardEmailGroupIds((int)$new['card_id']);
                        unset($_cgModel);
                    }
                    foreach ($_egGroups as $_grp) {
                        $selected = in_array((int)$_grp['id'], array_map('intval', $_existingGroupIds)) ? 'selected' : '';
                        echo '<option value="' . (int)$_grp['id'] . '" ' . $selected . '>' . htmlspecialchars($_grp['group_name']) . '</option>';
                    }
                    unset($_egdb, $_egCtrl, $_egGroups, $_existingGroupIds, $_grp);
                    ?>
                </select>
            </div>

            <!-- Publish Date -->
            <div class="mb-3">
                <label for="publishDate" class="form-label">Publish Date</label>
                <input type="datetime-local" class="form-control" id="publishDate" name="publish_date"
                       data-utc="<?php echo htmlspecialchars($publish_date_utc ?? ''); ?>"
                       value="<?php echo htmlspecialchars($publish_date_display ?? ''); ?>" />
                <small class="form-text text-muted d-block mt-1"><span id="publishTZ"></span></small>
                <small class="form-text text-muted d-block">
                    Before this date, the card is in <strong>staging</strong> and is hidden from both the Homepage and News Hub.
                    Once the publish date is reached, it automatically appears on the Homepage and in the News Hub.
                    Leave empty to publish immediately.
                </small>
            </div>

            <!-- Archive Date -->
            <div class="mb-3">
                <label for="archiveDate" class="form-label">Archive Date</label>
                <input type="datetime-local" class="form-control" id="archiveDate" name="archive_date"
                       data-utc="<?php echo htmlspecialchars($archive_date_utc ?? ''); ?>"
                       value="<?php echo htmlspecialchars($archive_date_display ?? ''); ?>" />
                <div class="invalid-feedback">Archive date must be a future date.</div>
                <small class="form-text text-muted d-block mt-1"><span id="archiveTZ"></span></small>
                <small class="form-text text-muted d-block">
                    Before this date, the card is in <strong>staging</strong> and is hidden from both the Homepage and News Hub.
                    Once the publish date is reached, it automatically appears on the Homepage and in the News Hub.
                    Leave empty to publish immediately.
                </small>
                <div id="archiveExpiredWarning" class="alert alert-warning py-2 px-3 small mt-2 mb-0" style="display:none;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Archive date has already passed.</strong>
                    This card won't appear on the homepage until you set a future archive date.
                </div>
            </div>

            <!-- Hidden field: user's timezone (filled by JavaScript) -->
            <input type="hidden" id="userTimezone" name="user_timezone" />

            <!-- Display on Home Option -->
            <div class="mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="displayOnHome" name="display_on_home" <?php echo (isset($new['display_on_home']) && $new['display_on_home'] == 1) ? 'checked' : ''; ?> style="transform: scale(1.2);">
                                <label class="form-check-label fw-semibold text-primary" for="displayOnHome">
                                    <i class="bi bi-house-door me-2"></i>Display this card on homepage
                                </label>
                            </div>
                        </div>
                        <div class="text-muted small mt-1 ms-4">
                            Enable this to show this card in the News and Announcements section on the main homepage
                        </div>
                    </div>
                </div>
            </div>

            <!-- Auto-notification toggle -->
            <div class="mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="autoNotifyCard" name="auto_notify" <?php echo (isset($new) && !empty($new['auto_notify'])) ? 'checked' : ''; ?> style="transform: scale(1.2);">
                                <label class="form-check-label fw-semibold text-success" for="autoNotifyCard">
                                    <i class="bi bi-envelope-check me-2"></i>Auto-notification enabled
                                </label>
                            </div>
                        </div>
                        <div class="text-muted small mt-1 ms-4">
                            When enabled, an email is automatically sent to <strong>all assigned Resource Groups</strong> on save. Disable to make changes without notifying anyone.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Push to additional groups (outside assigned Resource Groups) -->
            <div class="mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="sendNotificationCard" name="send_notification" style="transform: scale(1.2);">
                                <label class="form-check-label fw-semibold text-primary" for="sendNotificationCard">
                                    <i class="bi bi-envelope-at me-2"></i>Push to additional groups
                                </label>
                            </div>
                        </div>
                        <div class="text-muted small mt-1 ms-4">
                            Also send this update to groups <strong>outside</strong> the assigned Resource Groups
                        </div>
                        <div id="additionalGroupsContainer" class="mt-3" style="display:none;">
                            <select id="additionalEmailGroupsSelect" name="email_groups[]" class="form-select" multiple="multiple" style="width:100%;">
                                <?php
                                $_addlCtrl = new EmailGroupController(getDB());
                                foreach ($_addlCtrl->getEmailGroupsForDropdown() as $_ag) {
                                    echo '<option value="' . htmlspecialchars($_ag['uuid']) . '">' . htmlspecialchars($_ag['group_name']) . '</option>';
                                }
                                unset($_addlCtrl, $_ag);
                                ?>
                            </select>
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
<div class="modal fade" id="newsContentModal" tabindex="-1" aria-labelledby="newsContentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="newsContentModalLabel">News Content</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="newsContentBody"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Reject Submission Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="rejectForm" method="POST" action="">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Reject Submission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to reject <strong><span id="rejectCardTitle"></span></strong>?</p>
                    <div class="mb-3">
                        <label class="form-label">Reason <span class="text-muted small">(optional, will be included in the submitter's notification email)</span></label>
                        <textarea class="form-control" name="reason" rows="3" placeholder="Provide feedback for the submitter..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-x-lg me-1"></i>Reject</button>
                </div>
            </form>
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

<style>
.review-meta-label {
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: #5e6e8c;
    margin-bottom: .25rem;
}
.review-meta-value {
    color: #0d1a52;
    font-size: .9375rem;
}
#reviewPendingModal .modal-content {
    border-radius: 16px;
    border: none;
    box-shadow: 0 20px 60px rgba(7,13,99,.18);
    overflow: hidden;
}
#reviewPendingModal .modal-header {
    background: linear-gradient(135deg, #070d63 0%, #1742f5 100%);
    padding: 1.4rem 1.75rem 1.25rem;
    border: none;
    align-items: flex-start;
}
#reviewPendingModal .review-submitter-bar {
    background: #f0f4ff;
    border-bottom: 1px solid #dce4fb;
    padding: .875rem 1.75rem;
}
#reviewPendingModal .review-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1742f5, #3895ff);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}
#reviewPendingModal .review-body-inner {
    padding: 1.5rem 1.75rem 1rem;
}
#reviewPendingModal .review-section-divider {
    border: none;
    border-top: 1px solid #dce4fb;
    margin: 1rem 0;
}
#reviewPendingModal .review-article-body {
    background: #f8faff;
    border: 1px solid #dce4fb;
    border-radius: 10px;
    padding: 1rem 1.25rem;
    font-size: .9375rem;
    line-height: 1.75;
    min-height: 80px;
}
#reviewPendingModal .modal-footer {
    border-top: 1px solid #dce4fb;
    padding: .875rem 1.75rem;
}
</style>

<!-- Review Pending Submission Modal -->
<div class="modal fade" id="reviewPendingModal" tabindex="-1" aria-labelledby="reviewPendingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <div class="flex-grow-1 me-3">
                    <span class="badge rounded-pill mb-2"
                          style="background:rgba(255,255,255,.18);color:#fff;font-size:.68rem;letter-spacing:.05em;font-weight:600;">
                        <i class="bi bi-hourglass-split me-1"></i>PENDING REVIEW
                    </span>
                </div>
                <button type="button" class="btn-close btn-close-white flex-shrink-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-0">

                <!-- Submitter bar -->
                <div class="review-submitter-bar d-flex align-items-center gap-3">
                    <div class="review-avatar"><i class="bi bi-person-fill"></i></div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-semibold text-truncate" id="reviewSubmitter" style="color:#0d1a52;"></div>
                        <div class="small text-truncate" id="reviewEmail" style="color:#5e6e8c;"></div>
                    </div>
                    <div class="text-end flex-shrink-0 ms-2">
                        <div class="review-meta-label">Submitted</div>
                        <div class="fw-semibold small" id="reviewSubmitted" style="color:#0d1a52;"></div>
                    </div>
                </div>

                <!-- Cover image -->
                <div id="reviewImageContainer" style="display:none;">
                    <img id="reviewImage" src="" alt="" class="w-100" style="max-height:260px;object-fit:cover;" />
                </div>

                <!-- Meta fields -->
                <div class="review-body-inner">
                    <div class="row g-3 mb-1">
                        <div class="col-12">
                            <div class="review-meta-label">Title</div>
                            <div class="review-meta-value fw-semibold" id="reviewTitle"></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="review-meta-label">Content Type</div>
                            <div id="reviewType"></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="review-meta-label">Product</div>
                            <div class="review-meta-value" id="reviewProduct"></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="review-meta-label">Resource Groups</div>
                            <div class="review-meta-value" id="reviewGroups"></div>
                        </div>
                        <div class="col-12">
                            <div class="review-meta-label">Description</div>
                            <div class="review-meta-value" id="reviewDescription"></div>
                        </div>
                    </div>

                    <!-- Link / Video (conditional) -->
                    <div id="reviewLinkRow" style="display:none;" class="mt-3">
                        <div class="review-meta-label"><i class="bi bi-link-45deg me-1"></i>Link URL</div>
                        <div class="review-meta-value text-break" id="reviewLink"></div>
                    </div>
                    <div id="reviewVideoRow" style="display:none;" class="mt-3">
                        <div class="review-meta-label"><i class="bi bi-play-circle me-1"></i>Video URL</div>
                        <div class="review-meta-value text-break" id="reviewVideo"></div>
                    </div>

                    <!-- Article body (news type) -->
                    <div id="reviewTextContainer" style="display:none;" class="mt-3">
                        <hr class="review-section-divider">
                        <div class="review-meta-label mb-2"><i class="bi bi-file-text me-1"></i>Article Content</div>
                        <div id="reviewText" class="review-article-body"></div>
                    </div>
                </div>

            </div><!-- /modal-body -->

            <div class="modal-footer justify-content-between">
                <a id="reviewEditBtn" href="#" class="btn btn-sm btn-outline-secondary px-3">
                    <i class="bi bi-pen me-1"></i> Edit
                </a>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-danger px-3" id="reviewRejectBtn">
                        <i class="bi bi-x-lg me-1"></i> Reject
                    </button>
                    <a id="reviewApproveBtn" href="#" class="btn btn-sm btn-success px-3"
                       onclick="return confirm('Approve this submission and publish it?')">
                        <i class="bi bi-check-lg me-1"></i> Approve &amp; Publish
                    </a>
                </div>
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

    function checkArchiveExpiredWarning() {
        const isDisplayOnHome = $('#displayOnHome').is(':checked');
        const archiveVal = $('#archiveDate').val();
        if (isDisplayOnHome && archiveVal) {
            const archiveDate = new Date(archiveVal);
            if (archiveDate < new Date()) {
                $('#archiveExpiredWarning').show();
                return;
            }
        }
        $('#archiveExpiredWarning').hide();
    }

    // Show/hide fields based on content type selection
    function toggleContentFields() {
        // Hide all fields first
        $('.content-fields').hide();
        
        // Show fields based on selection
        const contentType = $('#contentType').val();
        if (contentType === 'link') {
            $('#linkFields').show();
        } else if (contentType === 'news') {
            $('#newsFields').show();
        } else if (contentType === 'video') {
            $('#videoFields').show();
        }
    }

    jQuery(document).ready(function() {
        // Restore active tab from URL ?tab= parameter
        var activeTab = getUrlParameter('tab');
        if (activeTab) $('#tab-' + activeTab + '-btn').trigger('click');

        // Review pending submission modal
        $(document).on('click', '.review-pending-btn', function() {
            var uuid      = $(this).data('uuid');
            var title     = $(this).data('title');
            var desc      = $(this).data('description');
            var type      = $(this).data('type');
            var image     = $(this).data('image');
            var link      = $(this).data('link');
            var video     = $(this).data('video');
            var text      = $(this).data('text');
            var submitter = $(this).data('submitter');
            var email     = $(this).data('email');
            var product   = $(this).data('product');
            var groups    = $(this).data('groups');
            var submitted = $(this).data('submitted');

            $('#reviewSubmitter').text(submitter || '—');
            $('#reviewEmail').text(email || '—');
            $('#reviewSubmitted').text(submitted || '—');
            $('#reviewTitle').text(title || '—');
            $('#reviewDescription').html(desc || '<span class="text-muted">—</span>');
            var typeMeta = {
                news:  { color: '#1742f5', icon: 'bi-newspaper' },
                video: { color: '#6f42c1', icon: 'bi-play-circle-fill' },
                link:  { color: '#0d9488', icon: 'bi-link-45deg' }
            };
            var tm = typeMeta[type] || { color: '#6c757d', icon: 'bi-card-text' };
            $('#reviewType').html('<span class="badge rounded-pill px-3 py-2" style="background:' + tm.color + ';font-size:.78rem;"><i class="bi ' + tm.icon + ' me-1"></i>' + (type || '—') + '</span>');
            $('#reviewProduct').text(product || '—');
            $('#reviewGroups').text(groups || '—');

            if (image) {
                $('#reviewImage').attr('src', '../logos/' + image);
                $('#reviewImageContainer').show();
            } else {
                $('#reviewImageContainer').hide();
            }

            $('#reviewLinkRow, #reviewVideoRow, #reviewTextContainer').hide();
            if (type === 'link' && link) {
                $('#reviewLink').html('<a href="' + $('<span>').text(link).html() + '" target="_blank" rel="noopener">' + $('<span>').text(link).html() + '</a>');
                $('#reviewLinkRow').show();
            }
            if (type === 'video' && video) {
                $('#reviewVideo').html('<a href="' + $('<span>').text(video).html() + '" target="_blank" rel="noopener">' + $('<span>').text(video).html() + '</a>');
                $('#reviewVideoRow').show();
            }
            if (type === 'news' && text) {
                $('#reviewText').html(text);
                $('#reviewTextContainer').show();
            }

            $('#reviewEditBtn').attr('href', 'index.php?action=editNews&id=' + uuid + '&tab=pending');
            $('#reviewApproveBtn').attr('href', 'index.php?action=approvePendingNews&id=' + uuid);
            $('#reviewRejectBtn').off('click').on('click', function() {
                $('#reviewPendingModal').modal('hide');
                $('#rejectCardTitle').text(title);
                $('#rejectForm').attr('action', 'index.php?action=rejectPendingNews&id=' + uuid);
                $('#rejectForm textarea[name="reason"]').val('');
                $('#rejectModal').modal('show');
            });

            $('#reviewPendingModal').modal('show');
        });

        // Reject submission modal
        $(document).on('click', '.reject-btn', function() {
            var uuid  = $(this).data('uuid');
            var title = $(this).data('title');
            $('#rejectCardTitle').text(title);
            $('#rejectForm').attr('action', 'index.php?action=rejectPendingNews&id=' + uuid);
            $('#rejectForm textarea[name="reason"]').val('');
            $('#rejectModal').modal('show');
        });

         // Set initial state
         toggleContentFields();

        if (getUrlParameter('action') === 'editNews') {
            var myOffcanvas = new bootstrap.Offcanvas($('#cardCanvas')[0]);
            myOffcanvas.show();
        }

        // Detect and display user timezone
        var userTZ = Intl.DateTimeFormat().resolvedOptions().timeZone;
        $('#userTimezone').val(userTZ);

        // Save timezone to localStorage for persistence across page loads
        localStorage.setItem('userTimezone', userTZ);

        var formatter = new Intl.DateTimeFormat('en-US', {
            timeZoneName: 'short',
            timeZone: userTZ
        });
        var parts = formatter.formatToParts(new Date());
        var tzPart = parts.find(function(p) { return p.type === 'timeZoneName'; });
        var tzAbbr = tzPart ? tzPart.value : userTZ;

        $('#publishTZ').text('Your timezone: ' + tzAbbr);
        $('#archiveTZ').text('Your timezone: ' + tzAbbr);

        // Convert UTC values stored in data attributes to user timezone
        function convertUTCToUserDisplay(utcStr, userTZ) {
            if (!utcStr) return '';
            try {
                // Parse UTC datetime: "2026-04-17 19:07:00"
                var dateTimeParts = utcStr.split(' ');
                var dateParts = dateTimeParts[0].split('-');
                var timeParts = dateTimeParts[1].split(':');

                // Create UTC date
                var utcDate = new Date(Date.UTC(
                    parseInt(dateParts[0]),
                    parseInt(dateParts[1]) - 1,
                    parseInt(dateParts[2]),
                    parseInt(timeParts[0]),
                    parseInt(timeParts[1]),
                    parseInt(timeParts[2])
                ));

                // Create formatter for user timezone to get the date/time parts
                var formatter = new Intl.DateTimeFormat('en-US', {
                    year: 'numeric',
                    month: '2-digit',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false,
                    timeZone: userTZ
                });

                var formattedParts = formatter.formatToParts(utcDate);
                var year = null, month = null, day = null, hour = null, minute = null;

                for (var i = 0; i < formattedParts.length; i++) {
                    var part = formattedParts[i];
                    if (part.type === 'year') year = part.value;
                    if (part.type === 'month') month = part.value;
                    if (part.type === 'day') day = part.value;
                    if (part.type === 'hour') hour = part.value;
                    if (part.type === 'minute') minute = part.value;
                }

                if (year && month && day && hour && minute) {
                    return year + '-' + month + '-' + day + 'T' + hour + ':' + minute;
                }
                return '';
            } catch (e) {
                console.error('Timezone conversion error:', e);
                return '';
            }
        }

        // Update form inputs with converted values
        var publishUTC = $('#publishDate').data('utc');
        if (publishUTC) {
            $('#publishDate').val(convertUTCToUserDisplay(publishUTC, userTZ));
        }

        var archiveUTC = $('#archiveDate').data('utc');
        if (archiveUTC) {
            $('#archiveDate').val(convertUTCToUserDisplay(archiveUTC, userTZ));
        }
        var _archiveDateDirty = false;

        // Run on load in case form opens in edit mode with a past archive date + display_on_home checked
        checkArchiveExpiredWarning();
        $('#displayOnHome').on('change', checkArchiveExpiredWarning);
        $('#archiveDate').on('change', function() {
            _archiveDateDirty = true;
            checkArchiveExpiredWarning();
            if ($(this).val() && new Date($(this).val()) >= new Date()) {
                $(this).removeClass('is-invalid');
            }
        });

        // Handle content type change
        $('#contentType').change(function() {
            toggleContentFields();
        });
        
        // Add New: reset form in-place when currently in edit mode
        $('button[data-bs-target="#cardCanvas"]').on('click', function() {
            if (getUrlParameter('action') !== 'editNews') return;

            $('#offcanvasRightLabel').text('Add News/Announcements');
            $('#form_news').attr('action', 'index.php?action=addNews');
            $('#form_news input[name="card_title"]').val('');
            quill2.setContents([]);
            $('#card_description').val('');
            $('#bannerimage').hide().attr('src', '');
            $('#uploaded_file').val('');
            $('#deleteimg').hide();
            $('#deletedimgmsg').hide();
            if ($('#contentType option[value=""]').length === 0) {
                $('#contentType').prepend('<option value="" selected disabled>Select Content Type</option>');
            }
            $('#contentType').val('').trigger('change');
            $('#form_news input[name="card_link"]').val('');
            $('#videoUrlInput').val('').trigger('input');
            quill3.setContents([]);
            $('#card_text').val('');
            $('#appliesToAllProducts').prop('checked', false);
            $('#productSelect').val(null).trigger('change');
            $('#emailGroupFilterSelect').val(null).trigger('change');
            $('#publishDate').val('');
            $('#archiveDate').val('').removeClass('is-invalid');
            _archiveDateDirty = false;
            $('#displayOnHome').prop('checked', false);
            $('#archiveExpiredWarning').hide();
            $('#sendNotificationCard').prop('checked', false);
            $('#additionalGroupsContainer').hide();
            $('#additionalEmailGroupsSelect').val(null).trigger('change');
            $('#newsFormError').hide();
        });

        $('#confirmModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const itemId = button.attr('data-bs-id');
            const title = button.attr('data-bs-title');
            const archiveDateRaw = button.attr('data-archive-date') || '';
            const deleteUrl = `index.php?action=deleteNews&id=${itemId}`;
            const modal = $(this);
            modal.find('.modal-body #cardToDelete').text(title);
            modal.find('#confirmDeleteLink').attr('href', deleteUrl);

            const $archiveWarning = modal.find('#archiveDeleteWarning');
            $archiveWarning.remove();
            if (archiveDateRaw) {
                const archiveDate = new Date(archiveDateRaw.replace(' ', 'T') + 'Z');
                if (archiveDate < new Date()) {
                    modal.find('.modal-body').append(
                        '<div id="archiveDeleteWarning" class="alert alert-warning mt-3 mb-0 small">' +
                        '<i class="bi bi-exclamation-triangle-fill me-2"></i>' +
                        '<strong>This announcement is archived.</strong> It is no longer shown on the homepage but is still accessible on the News Hub. ' +
                        'Deleting it will remove it permanently from the archive.' +
                        '</div>'
                    );
                }
            }
        });

        const quill1 = new Quill('#editor1', { theme: 'snow' });
        const quill2 = new Quill('#editor2', { theme: 'snow' });
        const quill3 = new Quill('#editor3', { theme: 'snow' });

        const DESC_LIMIT = 20;
        function updateDescCounter() {
            const len = Math.max(0, quill2.getLength() - 1);
            $('#descCharCount').text(len + ' / ' + DESC_LIMIT);
            if (len > DESC_LIMIT) {
                $('#descCharCount').removeClass('text-muted').addClass('text-danger fw-semibold');
                $('#descCharWarning').show();
            } else {
                $('#descCharCount').removeClass('text-danger fw-semibold').addClass('text-muted');
                $('#descCharWarning').hide();
            }
        }
        quill2.on('text-change', updateDescCounter);

        // Populate section description editor with saved content
        <?php if (!empty($sectionDesc)): ?>
            quill1.clipboard.dangerouslyPasteHTML(<?php echo json_encode($sectionDesc); ?>);
        <?php endif; ?>

        <?php if(isset($new)): ?>
            <?php if(!empty($description)): ?>
                quill2.clipboard.dangerouslyPasteHTML(<?php echo json_encode($description); ?>);
                updateDescCounter();
            <?php endif; ?>
            <?php if(!empty($text)): ?>
                quill3.clipboard.dangerouslyPasteHTML(<?php echo json_encode($text); ?>);
            <?php endif; ?>
        <?php endif; ?>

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

        $('#form_news').on('submit', function (e) {
            let html2 = quill2.root.innerHTML.trim();
            if (html2 === '<p><br></p>' || html2 === '<br>') html2 = '';
            let html3 = quill3.root.innerHTML.trim();
            if (html3 === '<p><br></p>' || html3 === '<br>') html3 = '';
            $('#card_description').val(html2);
            $('#card_text').val(html3);

            // Validate required fields
            const errors = [];
            const isApplyToAll = $('#appliesToAllProducts').is(':checked');
            if (!isApplyToAll && (!$('#productSelect').val() || $('#productSelect').val().length === 0)) {
                errors.push('Product is required (unless "Applies to All Products" is checked).');
                $('#productSelect').addClass('is-invalid');
            } else {
                $('#productSelect').removeClass('is-invalid');
            }
            if (!$('#emailGroupFilterSelect').val()) {
                errors.push('Resource Group is required.');
                $('#emailGroupFilterSelect').addClass('is-invalid');
            } else {
                $('#emailGroupFilterSelect').removeClass('is-invalid');
            }
            const descLen = Math.max(0, quill2.getLength() - 1);
            if (descLen > DESC_LIMIT) {
                errors.push('Description must be ' + DESC_LIMIT + ' characters or fewer (' + descLen + ' entered).');
                $('#editor2').addClass('border border-danger rounded');
            } else {
                $('#editor2').removeClass('border border-danger rounded');
            }
            if (errors.length) {
                e.preventDefault();
                $('#newsFormError').html('<i class="bi bi-exclamation-circle me-1"></i>' + errors.join(' ')).show();
                $('#newsFormError')[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
                return;
            }
            $('#newsFormError').hide();

            // Validate archive date only when the user actively changed it
            const archiveDateVal = $('#archiveDate').val();
            if (archiveDateVal && _archiveDateDirty && new Date(archiveDateVal) < new Date()) {
                e.preventDefault();
                $('#archiveDate').addClass('is-invalid').focus();
                $('#archiveDate')[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            $('#archiveDate').removeClass('is-invalid');

            // Require Video URL when content type is video
            if ($('#contentType').val() === 'video') {
                const videoUrl = $('#videoUrlInput').val().trim();
                const validVideoExts = /\.(mp4|mov|mkv|webm|avi)(\?.*)?$/i;
                if (!videoUrl) {
                    e.preventDefault();
                    $('#videoUrlInput').addClass('is-invalid').focus();
                    $('#videoUrlFormatError').hide();
                    if (!$('#videoUrlInput').next('.invalid-feedback').length) {
                        $('#videoUrlInput').after('<div class="invalid-feedback">Video URL is required. Paste a link or upload a file above.</div>');
                    }
                    return;
                }
                if (!validVideoExts.test(videoUrl)) {
                    e.preventDefault();
                    $('#videoUrlInput').addClass('is-invalid').focus();
                    $('#videoUrlFormatError').show();
                    $('#newsFormError').html('<i class="bi bi-exclamation-circle me-1"></i>Invalid video URL. The link must point directly to a video file (.mp4, .mov, .mkv, .webm, .avi).').show();
                    $('#newsFormError')[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
                    return;
                }
                $('#videoUrlInput').removeClass('is-invalid');
                $('#videoUrlFormatError').hide();
            }
        });

        $('#confirmDeleteImage').on('click', function (e) {
            e.preventDefault();
            $('#deleteImage').modal('hide');
            $('#bannerimage').hide();
            $('#uploaded_file').val('');
            $('#deletedimgmsg').show();
        });

        // View News Content
        $('.view-content').on('click', function() {
            const title = $(this).data('title');  
            const content = $(this).data('content');  

            // Set the modal title to the card title
            $('#newsContentModalLabel').text(title);

            // Populate the modal with the content
            $('#newsContentBody').html(content);

            // Show the modal
            $('#newsContentModal').modal('show');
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

        // Products multi-select Select2
        $('#productSelect').select2({
            placeholder: 'Select one or more products...',
            allowClear: true,
            closeOnSelect: false,
            width: '100%',
            dropdownParent: $('#cardCanvas')
        });

        // Toggle product selection based on "Applies to All Products" checkbox
        $('#appliesToAllProducts').on('change', function() {
            if (this.checked) {
                $('#productSelect').prop('disabled', true).val(null).trigger('change');
            } else {
                $('#productSelect').prop('disabled', false);
            }
        });

        // Initialize state on page load
        if ($('#appliesToAllProducts').is(':checked')) {
            $('#productSelect').prop('disabled', true);
        }

        // Resource Group multi-select Select2
        $('#emailGroupFilterSelect').select2({
            placeholder: 'Select resource groups...',
            allowClear: true,
            closeOnSelect: false,
            width: '100%'
        });

        // Additional groups (outside assigned) toggle
        $('#sendNotificationCard').on('change', function() {
            if (this.checked) {
                $('#additionalGroupsContainer').slideDown(300);
            } else {
                $('#additionalGroupsContainer').slideUp(300);
                $('#additionalEmailGroupsSelect').val(null).trigger('change');
            }
        });

        // Additional groups Select2
        $('#additionalEmailGroupsSelect').select2({
            placeholder: 'Select additional groups...',
            allowClear: true,
            closeOnSelect: false,
            width: '100%',
            dropdownParent: $('#cardCanvas')
        });

        // Handle email confirmation modal (section-level notification)
        $('#emailConfirmYes').on('click', function() {
            $('#emailConfirmModal').modal('hide');
            $('#form_section')[0].submit();
        });

        $('#emailConfirmNo').on('click', function() {
            $('#emailConfirmModal').modal('hide');
            $('#sendNotification').prop('checked', false);
            $('#emailGroupsContainer').hide();
        });

        // Function to update order numbers after sorting
        function updateOrderNumbers() {
            $('#dpsTable tbody tr').each(function(index) {
                $(this).find('.badge.bg-primary').text(index + 1);
            });
        }

        // If using sortable for drag-and-drop, update order numbers after sort
        if (typeof $.fn.sortable !== 'undefined' && $('#dpsTable tbody').sortable('instance')) {
            $('#dpsTable tbody').on('sortstop', function(event, ui) {
                updateOrderNumbers();
            });
        }

        // ── Video Uploader ──────────────────────────────────────────────────────
        function setVideoState(state) {
            $('#videoStateIdle, #videoStateProgress, #videoStateSuccess, #videoStateError').hide();
            if (state === 'idle')     $('#videoStateIdle').show();
            if (state === 'progress') $('#videoStateProgress').show();
            if (state === 'success')  $('#videoStateSuccess').show();
            if (state === 'error')    $('#videoStateError').show();
        }

        $('#toggleVideoUploader').on('click', function () {
            const area = $('#videoUploaderArea');
            if (area.is(':visible')) {
                area.slideUp(250);
                $(this).html('<i class="bi bi-cloud-upload me-1"></i> Upload a video file');
            } else {
                setVideoState('idle');
                $('#videoFileInput').val('');
                $('#videoProgressBar').css('width', '0%').addClass('progress-bar-striped progress-bar-animated');
                area.slideDown(250);
                $(this).html('<i class="bi bi-x-circle me-1"></i> Hide uploader');
            }
        });

        // Clear URL button + remove validation error on input
        $('#videoUrlInput').on('input', function () {
            $('#clearVideoUrl').toggle($(this).val().length > 0);
            if (!$(this).val().trim()) {
                $(this).removeClass('is-invalid');
                $('#videoUrlFormatError').hide();
            }
        });

        $('#videoUrlInput').on('blur', function () {
            const val = $(this).val().trim();
            const validVideoExts = /\.(mp4|mov|mkv|webm|avi)(\?.*)?$/i;
            if (val && !validVideoExts.test(val)) {
                $(this).addClass('is-invalid');
                $('#videoUrlFormatError').show();
            } else {
                $(this).removeClass('is-invalid');
                $('#videoUrlFormatError').hide();
            }
        });
        $('#clearVideoUrl').on('click', function () {
            $('#videoUrlInput').val('').trigger('input').focus();
        });
        if ($('#videoUrlInput').val()) $('#clearVideoUrl').show();

        $('#browseVideoBtn').on('click', function () {
            $('#videoFileInput').val('').click();
        });

        $('#uploadAnotherVideo').on('click', function () {
            setVideoState('idle');
            $('#videoFileInput').val('');
        });

        $('#retryVideoUpload').on('click', function () {
            setVideoState('idle');
            $('#videoFileInput').val('');
        });

        const videoDropZone = document.getElementById('videoDrop');
        videoDropZone.addEventListener('dragover', function (e) {
            e.preventDefault();
            $(this).css({ borderColor: '#0d6efd', background: '#eef3ff' });
        });
        videoDropZone.addEventListener('dragleave', function () {
            $(this).css({ borderColor: '#ced4da', background: '' });
        });
        videoDropZone.addEventListener('drop', function (e) {
            e.preventDefault();
            $(this).css({ borderColor: '#ced4da', background: '' });
            if (e.dataTransfer.files.length > 0) uploadVideoFile(e.dataTransfer.files[0]);
        });

        $('#videoFileInput').on('change', function () {
            if (this.files.length > 0) uploadVideoFile(this.files[0]);
        });

        $('#contentType').on('change', function () {
            if ($(this).val() !== 'video') {
                $('#videoUploaderArea').hide();
                $('#toggleVideoUploader').html('<i class="bi bi-cloud-upload me-1"></i> Upload a video file');
                setVideoState('idle');
                $('#videoFileInput').val('');
            }
        });

        function uploadVideoFile(file) {
            const videoExts = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv', 'webm', 'mpeg', 'mpg'];
            const ext = file.name.split('.').pop().toLowerCase();
            if (!videoExts.includes(ext)) {
                setVideoState('error');
                $('#videoUploadErrorMsg').text('Invalid file type. Please select a video file (MP4, MOV, MKV, etc.).');
                return;
            }
            if (file.size > 200 * 1024 * 1024) {
                setVideoState('error');
                $('#videoUploadErrorMsg').text('File exceeds the 200 MB size limit.');
                return;
            }

            const formData = new FormData();
            formData.append('files[]', file);
            formData.append('folder', 'DPS');

            $('#videoFileName').text(file.name);
            $('#videoUploadPercent').text('0%');
            $('#videoUploadingLabel').text('Uploading...');
            $('#videoProgressBar').css('width', '0%').addClass('progress-bar-striped progress-bar-animated');
            setVideoState('progress');

            const xhr = new XMLHttpRequest();

            xhr.upload.addEventListener('progress', function (e) {
                if (e.lengthComputable) {
                    const pct = Math.round((e.loaded / e.total) * 100);
                    $('#videoProgressBar').css('width', pct + '%');
                    $('#videoUploadPercent').text(pct + '%');
                    if (pct === 100) {
                        $('#videoUploadingLabel').text('Processing...');
                        $('#videoProgressBar').removeClass('progress-bar-animated');
                    }
                }
            });

            xhr.addEventListener('load', function () {
                try {
                    const res = JSON.parse(xhr.responseText);
                    if (res.success && res.data && res.data.files && res.data.files[0] && res.data.files[0].success) {
                        const url = 'https://education.deltek.com/web/content/DPS/' + res.data.files[0].uploaded_name;
                        $('#videoUrlInput').val(url).trigger('input');
                        setVideoState('success');

                        $('#copyVideoUrl').off('click').on('click', function () {
                            navigator.clipboard.writeText(url).then(function () {
                                $('#copyVideoUrl').html('<i class="bi bi-check me-1"></i> Copied!');
                                setTimeout(function () {
                                    $('#copyVideoUrl').html('<i class="bi bi-clipboard me-1"></i> Copy URL');
                                }, 2000);
                            });
                        });
                    } else {
                        setVideoState('error');
                        $('#videoUploadErrorMsg').text(res.message || 'Upload failed. Please try again.');
                    }
                } catch (e) {
                    setVideoState('error');
                    $('#videoUploadErrorMsg').text('Unexpected error. Please try again.');
                }
            });

            xhr.addEventListener('error', function () {
                setVideoState('error');
                $('#videoUploadErrorMsg').text('Network error. Please check your connection and try again.');
            });

            xhr.open('POST', '/file-uploads/upload_multiple.php');
            xhr.send(formData);
        }
        // ── End Video Uploader ──────────────────────────────────────────────────

        // Also listen for any table updates that might reorder rows
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList' && mutation.target.tagName === 'TBODY') {
                    updateOrderNumbers();
                }
            });
        });

        const tableBody = document.querySelector('#dpsTable tbody');
        if (tableBody) {
            observer.observe(tableBody, { childList: true });
        }

        // Handle Home Display Toggle
        $('.home-display-toggle').on('change', function() {
            const checkbox = $(this);
            const cardUuid = checkbox.data('card-uuid');
            const displayValue = checkbox.is(':checked') ? 1 : 0;

            // Send AJAX request to update the display status
            $.ajax({
                url: 'index.php?action=toggleHomeDisplay',
                method: 'POST',
                data: {
                    card_uuid: cardUuid,
                    display_value: displayValue
                },
                success: function(response) {
                    try {
                        const result = JSON.parse(response);
                        if (result.success) {
                            if (result.archive_expired) {
                                const alertHtml = `
                                    <div class="alert alert-warning alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 340px;">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                        <strong>Archive date has already passed.</strong><br>
                                        This card won't appear on the homepage until you extend the archive date to a future date.
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                `;
                                $('body').append(alertHtml);
                            } else {
                                const message = displayValue === 1 ? 'Card will now be displayed on homepage' : 'Card removed from homepage display';
                                const alertClass = displayValue === 1 ? 'alert-success' : 'alert-warning';
                                const iconClass = displayValue === 1 ? 'bi-check-circle' : 'bi-exclamation-triangle';
                                const alertHtml = `
                                    <div class="alert ${alertClass} alert-dismissible fade show" role="alert" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                                        <i class="bi ${iconClass} me-2"></i>${message}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                `;
                                $('body').append(alertHtml);
                                setTimeout(() => { $('.alert').alert('close'); }, 3000);
                            }
                        } else {
                            alert('Failed to update display status');
                            checkbox.prop('checked', !checkbox.is(':checked'));
                        }
                    } catch (e) {
                        alert('Error processing response');
                        checkbox.prop('checked', !checkbox.is(':checked'));
                    }
                },
                error: function() {
                    alert('Error updating display status');
                    // Revert the checkbox state
                    checkbox.prop('checked', !checkbox.is(':checked'));
                }
            });
        });
    });
</script>
