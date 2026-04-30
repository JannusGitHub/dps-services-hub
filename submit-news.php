<?php
require_once __DIR__ . '/a3b185f1-35fd-42d6-b476-028c3b779289/config/config.php';
require_once __DIR__ . '/a3b185f1-35fd-42d6-b476-028c3b779289/models/Card.php';
require_once __DIR__ . '/a3b185f1-35fd-42d6-b476-028c3b779289/controllers/ProductController.php';
require_once __DIR__ . '/a3b185f1-35fd-42d6-b476-028c3b779289/controllers/EmailGroupController.php';
require_once __DIR__ . '/a3b185f1-35fd-42d6-b476-028c3b779289/services/SubmissionMailer.php';

$db    = getDB();
$error = '';

function convertTZtoUTC(string $datetime, string $tz): ?string {
    try {
        $dt = DateTime::createFromFormat('Y-m-d\TH:i', $datetime, new DateTimeZone($tz));
        if ($dt === false) return null;
        $dt->setTimezone(new DateTimeZone('UTC'));
        return $dt->format('Y-m-d H:i:s');
    } catch (Exception $e) {
        return null;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submitter_name  = trim(filter_input(INPUT_POST, 'submitter_name',  FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '');
    $submitter_email = trim(filter_input(INPUT_POST, 'submitter_email', FILTER_SANITIZE_EMAIL) ?? '');
    $card_title      = filter_input(INPUT_POST, 'card_title',       FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $card_description= filter_input(INPUT_POST, 'card_description', FILTER_UNSAFE_RAW);
    $card_link       = filter_input(INPUT_POST, 'card_link',        FILTER_SANITIZE_URL);
    $card_video      = filter_input(INPUT_POST, 'card_video',       FILTER_SANITIZE_URL);
    $card_image      = filter_input(INPUT_POST, 'card_image',       FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $card_text       = filter_input(INPUT_POST, 'card_text',        FILTER_UNSAFE_RAW);
    $content_type    = filter_input(INPUT_POST, 'content_type',     FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $product_id      = null; // No longer stored in cards table
    $open_new_tab    = isset($_POST['open_new_tab'])    ? 1 : 0;
    $user_timezone   = filter_input(INPUT_POST, 'user_timezone', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?: 'UTC';
    $publish_date    = !empty($_POST['publish_date']) ? convertTZtoUTC($_POST['publish_date'], $user_timezone) : null;
    $archive_date    = !empty($_POST['archive_date']) ? convertTZtoUTC($_POST['archive_date'], $user_timezone) : null;
    $product_ids     = array_filter(array_map('intval', $_POST['product_ids'] ?? []));
    $applies_to_all  = isset($_POST['applies_to_all_products']) ? 1 : 0;
    $email_group_ids = array_filter(array_map('intval', $_POST['email_group_ids'] ?? []));

    // Server-side validation
    $errors = [];
    if (empty($submitter_name))                          $errors[] = 'Your name is required.';
    if (empty($submitter_email) || !filter_var($submitter_email, FILTER_VALIDATE_EMAIL))
                                                         $errors[] = 'A valid email address is required.';
    if (empty($card_title))                              $errors[] = 'Title is required.';
    if (empty($content_type))                            $errors[] = 'Content type is required.';
    if (!$applies_to_all && empty($product_ids))         $errors[] = 'Product is required (unless "Applies to All Products" is checked).';
    if (empty($email_group_ids))                         $errors[] = 'At least one Resource Group is required.';

    if (empty($errors)) {
        $cardModel = new Card($db);
        $newCardId = $cardModel->addPendingCard(
            19,
            $card_title,
            $card_description ?? '',
            $card_link        ?? '',
            $card_video       ?? '',
            $card_image       ?? '',
            $card_text        ?? '',
            $content_type,
            $open_new_tab,
            0,
            $product_id,
            $publish_date,
            $archive_date,
            $submitter_name,
            $submitter_email
        );

        if ($newCardId) {
            $cardModel->saveCardEmailGroups($newCardId, $email_group_ids);
            $cardModel->saveCardProducts($newCardId, $product_ids, $applies_to_all);
            $mailer = new SubmissionMailer();
            $mailer->sendConfirmation($submitter_email, $submitter_name, $card_title);
            header('Location: submit-news.php?submitted=1');
            exit();
        } else {
            $error = 'Something went wrong while saving your submission. Please try again.';
        }
    } else {
        $error = implode('<br>', $errors);
    }
}

$productController    = new ProductController($db);
$emailGroupController = new EmailGroupController($db);
$products             = $productController->getProductModel()->getAllProducts();
$emailGroups          = $emailGroupController->getEmailGroupsForDropdown();

require('header.php');
require('menu.php');
?>
<link rel="stylesheet" href="news-hub.css">
<link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<style>
    .sn-page-header { background: var(--hub-blue); padding: 1.75rem 0; margin-top: 70px; }
    .sn-page { background: var(--hub-bg); flex: 1 0 auto; padding: 36px 0 64px; }
    .sn-card { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,.08); padding: 36px 40px 32px; max-width: 780px; margin: 0 auto; }
    .sn-card .form-label { font-weight: 600; font-size: .875rem; }
    .sn-card .ql-container { min-height: 120px; border-radius: 0 0 6px 6px; }
    .sn-card .ql-toolbar { border-radius: 6px 6px 0 0; }
    .content-fields { display: none; }
    .sn-success-card { background: #fff; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,.08); padding: 56px 40px; max-width: 560px; margin: 0 auto; text-align: center; }
    .sn-page .btn-primary,
    .sn-success-card .btn-primary { background-color: var(--hub-blue); border-color: var(--hub-blue); }
    .sn-page .btn-primary:hover,
    .sn-success-card .btn-primary:hover { background-color: var(--hub-navy); border-color: var(--hub-navy); }
    .sn-page .btn-outline-primary,
    .sn-success-card .btn-outline-primary { color: var(--hub-blue); border-color: var(--hub-blue); }
    .sn-page .btn-outline-primary:hover,
    .sn-success-card .btn-outline-primary:hover { background-color: var(--hub-blue); border-color: var(--hub-blue); color: #fff; }
</style>

<!-- Page header -->
<div class="sn-page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="news-hub.php" class="text-white-50 text-decoration-none" style="font-size:.875rem;">
                        <i class="bi bi-newspaper me-1"></i>News Hub
                    </a>
                </li>
                <li class="breadcrumb-item active text-white" aria-current="page" style="font-size:.875rem;">Submit an Article</li>
            </ol>
        </nav>
        <h1 class="text-white fw-bold mb-1" style="font-size:1.75rem; letter-spacing:-0.5px;">Submit an Article</h1>
        <p class="mb-0" style="color:rgba(255,255,255,.75); font-size:.95rem;">Your submission will be reviewed before it appears on the News Hub.</p>
    </div>
</div>

<section class="sn-page">
    <div class="container">

        <?php if (isset($_GET['submitted'])): ?>
        <!-- Success state -->
        <div class="sn-success-card">
            <div class="mb-4">
                <i class="bi bi-check-circle-fill text-success" style="font-size:3rem;"></i>
            </div>
            <h2 class="fw-bold mb-3" style="color:var(--hub-blue);">Submission Received!</h2>
            <p class="text-muted mb-4">Thank you for your submission. Our team will review it and you will receive an email notification once a decision has been made.</p>
            <a href="news-hub.php" class="btn btn-primary px-4">Browse News Hub</a>
            <a href="submit-news.php" class="btn btn-outline-primary px-4 ms-2">Submit Another</a>
        </div>

        <?php else: ?>
        <!-- Submission form -->
        <div class="sn-card">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert"><i class="bi bi-exclamation-circle me-1"></i><?php echo $error; ?></div>
            <?php endif; ?>

            <form id="submitNewsForm" method="POST" action="submit-news.php" enctype="multipart/form-data">

                <!-- Submitter info -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Your Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="submitter_name" value="<?php echo htmlspecialchars($_POST['submitter_name'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Your Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="submitter_email" value="<?php echo htmlspecialchars($_POST['submitter_email'] ?? ''); ?>" required>
                    </div>
                </div>

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="card_title" value="<?php echo htmlspecialchars($_POST['card_title'] ?? ''); ?>" required>
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <div id="editor-desc"></div>
                    <input type="hidden" name="card_description" id="card_description" value="<?php echo htmlspecialchars($_POST['card_description'] ?? ''); ?>">
                </div>

                <!-- Cover Image -->
                <div class="mb-3">
                    <label class="form-label">Cover Image</label>
                    <div id="deletedimgmsg" class="alert alert-danger" role="alert" style="display:none;">Image removed.</div>
                    <img id="bannerimage" src="" class="img-fluid my-2" style="max-height:200px; display:none;">
                    <input type="hidden" name="card_image" id="uploaded_file" value="">
                    <div id="file-uploader">
                        <button class="btn btn-sm btn-outline-secondary" id="pick-files" type="button">Select File</button>
                        <button class="btn btn-sm btn-primary" id="upload-files" type="button">Upload</button>
                        <div id="file-list"></div>
                    </div>
                </div>

                <!-- Content Type -->
                <div class="mb-3">
                    <label class="form-label">Content Type <span class="text-danger">*</span></label>
                    <select class="form-select" id="contentType" name="content_type" required>
                        <option value="" selected disabled>Select Content Type</option>
                        <option value="news"  <?php echo (($_POST['content_type'] ?? '') === 'news')  ? 'selected' : ''; ?>>News</option>
                        <option value="video" <?php echo (($_POST['content_type'] ?? '') === 'video') ? 'selected' : ''; ?>>Video</option>
                    </select>
                </div>

                <!-- News fields -->
                <div id="newsFields" class="content-fields">
                    <div class="mb-3">
                        <label class="form-label">Article Content</label>
                        <div id="editor-text"></div>
                        <input type="hidden" name="card_text" id="card_text" value="<?php echo htmlspecialchars($_POST['card_text'] ?? ''); ?>">
                    </div>
                </div>

                <!-- Video fields -->
                <div id="videoFields" class="content-fields">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Video URL</label>
                        <div class="input-group">
                            <input type="url" class="form-control" id="videoUrlInput" value="<?php echo htmlspecialchars($_POST['card_video'] ?? ''); ?>" name="card_video" placeholder="Paste video URL here..." />
                            <button class="btn btn-outline-secondary" type="button" id="clearVideoUrl" title="Clear" style="display:none;"><i class="bi bi-x-lg"></i></button>
                        </div>
                        <small class="text-muted">Enter a direct video link — or upload a file below to get one.</small>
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

                <!-- Product (Multi-select) -->
                <div class="mb-3">
                    <label class="form-label">Products <span class="text-danger">*</span></label>
                    <div class="card border-0 shadow-sm mb-2" style="background: #f8f9fa;">
                        <div class="card-body p-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="appliesToAllProducts" name="applies_to_all_products" style="transform: scale(1.2);">
                                <label class="form-check-label fw-semibold text-primary" for="appliesToAllProducts">
                                    <i class="bi bi-check-all me-2"></i>Applies to All Products
                                </label>
                            </div>
                            <p class="text-muted small mt-2 mb-0">When checked, your submission is relevant to all products.</p>
                        </div>
                    </div>
                    <select class="form-select" id="productSelect" name="product_ids[]" multiple="multiple" style="width:100%;" required>
                        <?php
                        $existingProductIds = array_map('intval', $_POST['product_ids'] ?? []);
                        foreach ($products as $product):
                            $selected = in_array((int)$product['product_id'], $existingProductIds) ? 'selected' : '';
                        ?>
                            <option value="<?php echo (int)$product['product_id']; ?>" <?php echo $selected; ?>>
                                <?php echo htmlspecialchars($product['product_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <small class="form-text text-muted d-block mt-2">Select one or more products. If "Applies to All Products" is checked, product selection is ignored.</small>
                </div>

                <!-- Resource Group -->
                <div class="mb-3">
                    <label class="form-label">Resource Group <span class="text-danger">*</span></label>
                    <select class="form-select" id="emailGroupSelect" name="email_group_ids[]" multiple="multiple" style="width:100%;" required>
                        <?php
                        $existingGroups = array_map('intval', $_POST['email_group_ids'] ?? []);
                        foreach ($emailGroups as $grp):
                            $sel = in_array((int)$grp['id'], $existingGroups) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $grp['id']; ?>" <?php echo $sel; ?>><?php echo htmlspecialchars($grp['group_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Publish Date -->
                <div class="mb-3">
                    <label class="form-label">Publish Date</label>
                    <input type="datetime-local" class="form-control" id="publishDate" name="publish_date" value="<?php echo htmlspecialchars($_POST['publish_date'] ?? ''); ?>">
                    <small class="form-text text-muted d-block mt-1"><span id="publishTZ"></span></small>
                    <small class="form-text text-muted d-block">
                        After this date, the card is removed from the Homepage but remains visible in the News Hub as an archived item.
                        <strong>Subject to approval.</strong>
                        Leave empty to publish immediately upon approval.
                    </small>
                </div>

                <!-- Archive Date -->
                <div class="mb-3">
                    <label class="form-label">Archive Date</label>
                    <input type="datetime-local" class="form-control" id="archiveDate" name="archive_date" value="<?php echo htmlspecialchars($_POST['archive_date'] ?? ''); ?>">
                    <small class="form-text text-muted d-block mt-1"><span id="archiveTZ"></span></small>
                    <small class="form-text text-muted d-block">
                        After this date, the card is removed from the Homepage but remains visible in the News Hub as an archived item.
                        <strong>Subject to approval.</strong>
                        Leave empty to keep it on the Homepage indefinitely.
                    </small>
                </div>

                <input type="hidden" id="userTimezone" name="user_timezone">

                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-send me-2"></i>Submit for Review
                    </button>
                </div>

            </form>
        </div>
        <?php endif; ?>

    </div>
</section><!-- /.sn-page -->


<script src="https://cdn.quilljs.com/1.3.6/quill.min.js" defer ></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer ></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    // Timezone detection
    var userTZ = Intl.DateTimeFormat().resolvedOptions().timeZone;
    jQuery('#userTimezone').val(userTZ);
    var tzAbbr = new Intl.DateTimeFormat('en-US', { timeZoneName: 'short', timeZone: userTZ })
                     .formatToParts(new Date()).find(function(p) { return p.type === 'timeZoneName'; });
    var tzLabel = tzAbbr ? tzAbbr.value : userTZ;
    jQuery('#publishTZ, #archiveTZ').text('Your timezone: ' + tzLabel);

    // Quill editors (only on form page, not success page)
    if (document.getElementById('editor-desc')) {
        var quillDesc = new Quill('#editor-desc', { theme: 'snow' });
        var quillText = new Quill('#editor-text', { theme: 'snow' });

        <?php if (!empty($_POST['card_description'])): ?>
            quillDesc.clipboard.dangerouslyPasteHTML(<?php echo json_encode($_POST['card_description']); ?>);
        <?php endif; ?>
        <?php if (!empty($_POST['card_text'])): ?>
            quillText.clipboard.dangerouslyPasteHTML(<?php echo json_encode($_POST['card_text']); ?>);
        <?php endif; ?>

        // Content type show/hide
        function toggleContentFields() {
            jQuery('.content-fields').hide();
            var type = jQuery('#contentType').val();
            if (type === 'news')  jQuery('#newsFields').show();
            if (type === 'video') {
                jQuery('#videoFields').show();
                if (jQuery('#videoUrlInput').val()) jQuery('#clearVideoUrl').show();
            }
        }
        toggleContentFields();
        jQuery('#contentType').on('change', toggleContentFields);

        // ── Video Uploader ──────────────────────────────────────────────────────
        function setVideoState(state) {
            jQuery('#videoStateIdle, #videoStateProgress, #videoStateSuccess, #videoStateError').hide();
            if (state === 'idle')     jQuery('#videoStateIdle').show();
            if (state === 'progress') jQuery('#videoStateProgress').show();
            if (state === 'success')  jQuery('#videoStateSuccess').show();
            if (state === 'error')    jQuery('#videoStateError').show();
        }

        jQuery('#toggleVideoUploader').on('click', function () {
            const area = jQuery('#videoUploaderArea');
            if (area.is(':visible')) {
                area.slideUp(250);
                jQuery(this).html('<i class="bi bi-cloud-upload me-1"></i> Upload a video file');
            } else {
                setVideoState('idle');
                jQuery('#videoFileInput').val('');
                jQuery('#videoProgressBar').css('width', '0%').addClass('progress-bar-striped progress-bar-animated');
                area.slideDown(250);
                jQuery(this).html('<i class="bi bi-x-circle me-1"></i> Hide uploader');
            }
        });

        // Clear URL button + remove validation error on input
        jQuery('#videoUrlInput').on('input', function () {
            jQuery('#clearVideoUrl').toggle(jQuery(this).val().length > 0);
            if (jQuery(this).val().trim()) jQuery(this).removeClass('is-invalid');
        });
        jQuery('#clearVideoUrl').on('click', function () {
            jQuery('#videoUrlInput').val('').trigger('input').focus();
        });

        jQuery('#browseVideoBtn').on('click', function () {
            jQuery('#videoFileInput').val('').click();
        });

        jQuery('#uploadAnotherVideo').on('click', function () {
            setVideoState('idle');
            jQuery('#videoFileInput').val('');
        });

        jQuery('#retryVideoUpload').on('click', function () {
            setVideoState('idle');
            jQuery('#videoFileInput').val('');
        });

        const videoDropZone = document.getElementById('videoDrop');
        if (videoDropZone) {
            videoDropZone.addEventListener('dragover', function (e) {
                e.preventDefault();
                jQuery(this).css({ borderColor: '#0d6efd', background: '#eef3ff' });
            });
            videoDropZone.addEventListener('dragleave', function () {
                jQuery(this).css({ borderColor: '#ced4da', background: '' });
            });
            videoDropZone.addEventListener('drop', function (e) {
                e.preventDefault();
                jQuery(this).css({ borderColor: '#ced4da', background: '' });
                if (e.dataTransfer.files.length > 0) uploadVideoFile(e.dataTransfer.files[0]);
            });
        }

        jQuery('#videoFileInput').on('change', function () {
            if (this.files.length > 0) uploadVideoFile(this.files[0]);
        });

        jQuery('#contentType').on('change', function () {
            if (jQuery(this).val() !== 'video') {
                jQuery('#videoUploaderArea').hide();
                jQuery('#toggleVideoUploader').html('<i class="bi bi-cloud-upload me-1"></i> Upload a video file');
                setVideoState('idle');
                jQuery('#videoFileInput').val('');
            }
        });

        function uploadVideoFile(file) {
            const videoExts = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv', 'webm', 'mpeg', 'mpg'];
            const ext = file.name.split('.').pop().toLowerCase();
            if (!videoExts.includes(ext)) {
                setVideoState('error');
                jQuery('#videoUploadErrorMsg').text('Invalid file type. Please select a video file (MP4, MOV, MKV, etc.).');
                return;
            }
            if (file.size > 200 * 1024 * 1024) {
                setVideoState('error');
                jQuery('#videoUploadErrorMsg').text('File exceeds the 200 MB size limit.');
                return;
            }

            const formData = new FormData();
            formData.append('files[]', file);
            formData.append('folder', 'DPS');

            jQuery('#videoFileName').text(file.name);
            jQuery('#videoUploadPercent').text('0%');
            jQuery('#videoUploadingLabel').text('Uploading...');
            jQuery('#videoProgressBar').css('width', '0%').addClass('progress-bar-striped progress-bar-animated');
            setVideoState('progress');

            const xhr = new XMLHttpRequest();

            xhr.upload.addEventListener('progress', function (e) {
                if (e.lengthComputable) {
                    const pct = Math.round((e.loaded / e.total) * 100);
                    jQuery('#videoProgressBar').css('width', pct + '%');
                    jQuery('#videoUploadPercent').text(pct + '%');
                    if (pct === 100) {
                        jQuery('#videoUploadingLabel').text('Processing...');
                        jQuery('#videoProgressBar').removeClass('progress-bar-animated');
                    }
                }
            });

            xhr.addEventListener('load', function () {
                try {
                    const res = JSON.parse(xhr.responseText);
                    if (res.success && res.data && res.data.files && res.data.files[0] && res.data.files[0].success) {
                        const url = 'https://education.deltek.com/web/content/DPS/' + res.data.files[0].uploaded_name;
                        jQuery('#videoUrlInput').val(url).trigger('input');
                        setVideoState('success');

                        jQuery('#copyVideoUrl').off('click').on('click', function () {
                            navigator.clipboard.writeText(url).then(function () {
                                jQuery('#copyVideoUrl').html('<i class="bi bi-check me-1"></i> Copied!');
                                setTimeout(function () {
                                    jQuery('#copyVideoUrl').html('<i class="bi bi-clipboard me-1"></i> Copy URL');
                                }, 2000);
                            });
                        });
                    } else {
                        setVideoState('error');
                        jQuery('#videoUploadErrorMsg').text(res.message || 'Upload failed. Please try again.');
                    }
                } catch (e) {
                    setVideoState('error');
                    jQuery('#videoUploadErrorMsg').text('Unexpected error. Please try again.');
                }
            });

            xhr.addEventListener('error', function () {
                setVideoState('error');
                jQuery('#videoUploadErrorMsg').text('Network error. Please check your connection and try again.');
            });

            xhr.open('POST', '/file-uploads/upload_multiple.php');
            xhr.send(formData);
        }
        // ── End Video Uploader ──────────────────────────────────────────────────

        // Products multi-select Select2
        jQuery('#productSelect').select2({
            placeholder: 'Select one or more products...',
            allowClear: true,
            closeOnSelect: false,
            width: '100%'
        });

        // Toggle product selection based on "Applies to All Products" checkbox
        jQuery('#appliesToAllProducts').on('change', function() {
            if (this.checked) {
                jQuery('#productSelect').prop('disabled', true).val(null).trigger('change');
            } else {
                jQuery('#productSelect').prop('disabled', false);
            }
        });

        // Initialize state on page load
        if (jQuery('#appliesToAllProducts').is(':checked')) {
            jQuery('#productSelect').prop('disabled', true);
        }

        // Resource Group Select2
        jQuery('#emailGroupSelect').select2({
            placeholder: 'Select resource groups...',
            allowClear: true,
            closeOnSelect: false,
            width: '100%'
        });

        // Sync Quill to hidden inputs on submit
        jQuery('#submitNewsForm').on('submit', function(e) {
            var desc = quillDesc.root.innerHTML.trim();
            var text = quillText.root.innerHTML.trim();
            jQuery('#card_description').val(desc === '<p><br></p>' ? '' : desc);
            jQuery('#card_text').val(text === '<p><br></p>' ? '' : text);

            var errors = [];
            var isApplyToAll = jQuery('#appliesToAllProducts').is(':checked');
            if (!isApplyToAll && (!jQuery('#productSelect').val() || jQuery('#productSelect').val().length === 0)) {
                errors.push('Product is required (unless "Applies to All Products" is checked).');
            }
            if (!jQuery('#emailGroupSelect').val()) errors.push('Resource Group is required.');
            if (errors.length) {
                e.preventDefault();
                var errHtml = '<div class="alert alert-danger"><i class="bi bi-exclamation-circle me-1"></i>' + errors.join(' ') + '</div>';
                if (jQuery('#submitNewsForm .alert').length) {
                    jQuery('#submitNewsForm .alert').replaceWith(errHtml);
                } else {
                    jQuery('#submitNewsForm').prepend(errHtml);
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    }
});
</script>
<?php require('footer.php'); ?>