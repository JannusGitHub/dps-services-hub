<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
    header('Location: index.php');
    exit();
}
require 'shared/header.php';

require_once __DIR__ . '/../models/AppSettings.php';
require_once __DIR__ . '/../models/DigestQuickLink.php';
require_once __DIR__ . '/../services/NotificationService.php';

$digestSettings   = new AppSettings($db);
$digestQLModel    = new DigestQuickLink($db);
$notifSvc         = new NotificationService($db);
$digestLog        = $notifSvc->getDigestLog(20);
$allQuickLinks    = $digestQLModel->getAll();

require_once __DIR__ . '/../models/EmailGroup.php';
$emailGroupModel  = new EmailGroup($db);
$digestGroups     = $emailGroupModel->getDigestGroups();

// Template settings
$tmplTitle           = $digestSettings->get('digest_title',            'DPS Services Hub Update');
$tmplIntro           = $digestSettings->get('digest_intro',            'Here\'s your monthly roundup of the latest News & Announcements from the DPS Services Hub.');
$tmplFeaturedHeading = $digestSettings->get('digest_featured_heading', 'Featured Updates');
$tmplQlHeading       = $digestSettings->get('digest_ql_heading',       'Quick Links &amp; Resources');
$tmplFooterText      = $digestSettings->get('digest_footer_text',      'Thank you for being part of the DPS Services Hub community!');
$tmplBannerFilename  = $digestSettings->get('digest_banner_filename',  'banner_monthly-digest.png');

// Schedule settings
$savedSchedDay  = $digestSettings->get('digest_schedule_day',  '1');
$savedSchedType = $digestSettings->get('digest_schedule_type', 'specific_day');
$savedSchedTime = $digestSettings->get('digest_send_time',     '08:00');
$savedTz        = $digestSettings->get('digest_timezone',      date_default_timezone_get());
$schedDaySelect = ($savedSchedType === 'last_day') ? 'last' : $savedSchedDay;
$serverTz       = date_default_timezone_get();
$serverNow      = date('D, d M Y H:i');

// Timezone list grouped by region for the dropdown
$tzRegions = [
    'Africa'    => DateTimeZone::AFRICA,
    'America'   => DateTimeZone::AMERICA,
    'Asia'      => DateTimeZone::ASIA,
    'Atlantic'  => DateTimeZone::ATLANTIC,
    'Australia' => DateTimeZone::AUSTRALIA,
    'Europe'    => DateTimeZone::EUROPE,
    'Indian'    => DateTimeZone::INDIAN,
    'Pacific'   => DateTimeZone::PACIFIC,
    'UTC'       => DateTimeZone::UTC,
];

$appUrl           = rtrim($_ENV['APP_URL'] ?? '', '/');
$bannerPreviewUrl = $appUrl . '/images/' . rawurlencode($tmplBannerFilename);

// Sort quick links for the drag-and-drop card grid
$qlSorted = $allQuickLinks;
usort($qlSorted, fn($a, $b) => $a['sort_order'] <=> $b['sort_order']);
$qlLeft  = array_values(array_filter($qlSorted, fn($q) => $q['col_side'] === 'left'));
$qlRight = array_values(array_filter($qlSorted, fn($q) => $q['col_side'] === 'right'));
// Active only for initial preview rendering
$qlLeftActive  = array_values(array_filter($qlLeft,  fn($q) => $q['status'] === 'active'));
$qlRightActive = array_values(array_filter($qlRight, fn($q) => $q['status'] === 'active'));
?>
<style>
/* ── Email preview colours (mirror NotificationService) ─────────── */
:root {
    --ep-blue:   #0069AA;
    --ep-teal:   #05666D;
    --ep-black:  #1a1a1a;
    --ep-muted:  #555f6b;
    --ep-lBlue:  #EBF5FB;
    --ep-border: #d0e6f5;
    --ep-pageBg: #f4f4f4;
}

/* ── Preview shell ───────────────────────────────────────────────── */
.email-preview-shell {
    background: var(--ep-pageBg);
    border-radius: 0 0 .5rem .5rem;
    padding: 18px 14px;
    overflow-y: auto;
    max-height: 840px;
}
.email-preview-card {
    background: #fff;
    max-width: 520px;
    margin: 0 auto;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid var(--ep-border);
    box-shadow: 0 2px 14px rgba(0,0,0,.14);
    font-family: Arial, sans-serif;
    font-size: 13px;
    color: var(--ep-black);
}

/* Banner */
.ep-banner img { width: 100%; display: block; }

/* Title */
.ep-title-bar {
    text-align: center;
    padding: 22px 30px 5px;
}
.ep-title-bar h1 {
    margin: 0;
    font-size: 22px;
    font-weight: 800;
    color: var(--ep-blue);
    line-height: 1.2;
}

/* Edition */
.ep-edition {
    text-align: center;
    padding: 5px 30px 6px;
    font-size: 13px;
    font-weight: 700;
    color: var(--ep-black);
}

/* Description */
.ep-description {
    text-align: center;
    padding: 5px 44px 18px;
    font-size: 11.5px;
    color: var(--ep-muted);
    line-height: 1.75;
}

/* Content body padding */
.ep-body { padding: 0 22px 14px; }

/* Section heading: black bold text + blue underline */
.ep-section-heading {
    padding-bottom: 7px;
    margin-bottom: 12px;
    font-size: 13px;
    font-weight: 700;
    color: var(--ep-black);
    border-bottom: 2px solid var(--ep-blue);
}

/* News card */
.ep-news-card {
    background: var(--ep-lBlue);
    border-left: 4px solid var(--ep-blue);
    border-radius: 5px;
    padding: 12px 14px;
    margin-bottom: 10px;
}
.ep-news-date {
    font-size: 10px;
    font-weight: 600;
    color: var(--ep-muted);
    letter-spacing: .6px;
    text-transform: uppercase;
    margin-bottom: 5px;
}
.ep-news-title {
    font-size: 12px;
    font-weight: 700;
    color: var(--ep-blue);
    margin-bottom: 6px;
    line-height: 1.4;
}
.ep-news-desc {
    font-size: 11px;
    color: var(--ep-black);
    line-height: 1.7;
    margin-bottom: 7px;
}
.ep-news-desc * { font-size: 11px !important; margin: 0 0 4px; }
.ep-news-readmore {
    font-size: 11px;
    font-weight: 700;
    color: var(--ep-teal);
}

/* Quick link cards */
.ep-ql-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 8px;
    margin-bottom: 14px;
}
.ep-ql-card {
    background: #fff;
    border-top: 1px solid var(--ep-border);
    border-right: 1px solid var(--ep-border);
    border-bottom: 1px solid var(--ep-border);
    border-left: 4px solid var(--ep-blue);
    border-radius: 4px;
    padding: 10px 11px;
    display: flex;
    flex-direction: column;
    gap: 3px;
}
.ep-ql-card .ep-ql-title { font-size: 11px; font-weight: 700; color: var(--ep-blue); }
.ep-ql-card .ep-ql-desc  { font-size: 10px; color: var(--ep-muted); line-height: 1.5; flex: 1; }
.ep-ql-card .ep-ql-cta   { font-size: 10px; font-weight: 700; color: var(--ep-blue); margin-top: 4px; }

/* Thank-you block */
.ep-thankyou {
    background: var(--ep-lBlue);
    border-radius: 6px;
    padding: 18px 28px;
    text-align: center;
    margin-bottom: 14px;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--ep-blue);
    line-height: 1.7;
}

/* Footer */
.ep-footer {
    background: #f0f4f8;
    border-top: 2px solid var(--ep-border);
    padding: 12px 20px;
    font-size: 10px;
    color: var(--ep-muted);
    line-height: 1.6;
}
.ep-footer-right {
    float: right;
    text-align: right;
    color: #9aa5b1;
}

/* Product tag */
.ep-news-product {
    display: inline-block;
    background-color: #1742f5;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    padding: 4px 11px;
    letter-spacing: 0.7px;
    text-transform: uppercase;
    line-height: 1;
    margin-bottom: 8px;
    font-family: Arial, sans-serif;
}

/* News placeholder */
.ep-news-placeholder {
    border: 2px dashed #dee2e6;
    border-radius: 5px;
    padding: 14px;
    text-align: center;
    color: #adb5bd;
    font-size: 11px;
    margin-bottom: 14px;
}

/* ── Banner upload zone ──────────────────────────────────────────── */
.banner-upload-zone {
    cursor: pointer;
    background: #f8f9fa;
    min-height: 130px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    border: 2px dashed #dee2e6 !important;
    transition: all .2s;
}
.banner-upload-zone:hover,
.banner-upload-zone.dragover {
    background: #e8f0fe;
    border-color: #0069AA !important;
    box-shadow: 0 4px 12px rgba(0,105,170,.12);
    transform: translateY(-2px);
}

/* ── Quick Link drag-and-drop grid ──────────────────────────────── */
.ql-drop-zone {
    min-height: 70px;
    border: 2px dashed #dee2e6;
    border-radius: 6px;
    padding: 6px;
    transition: background .15s;
}
.ql-drop-zone.ql-drag-over { background: #f0f4ff; border-color: #0069AA; }
.ql-card-item {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 10px 12px;
    margin-bottom: 6px;
    cursor: grab;
    transition: box-shadow .15s;
}
.ql-card-item:active { cursor: grabbing; }
.ql-card-item.sortable-ghost { opacity: .4; }
.ql-card-item.ql-inactive { opacity: .55; }
.ql-card-item .ql-grip { color: #adb5bd; font-size: 15px; flex-shrink: 0; }

/* ── Misc ────────────────────────────────────────────────────────── */
.btn-xs { padding: 2px 8px; font-size: 12px; }
.section-divider { border: none; border-top: 2px solid #e9ecef; margin: 2rem 0; }
.card-distinct {
    border: 1px solid #d0e6f5 !important;
    box-shadow: 0 6px 28px rgba(23,66,245,.10), 0 2px 8px rgba(0,0,0,.07) !important;
}

/* ── Brand palette ───────────────────────────────────────────────── */
:root { --brand-grad: linear-gradient(320deg, #3895ff, #1742f5 71.5%); }

.btn-brand {
    background: var(--brand-grad);
    color: #fff !important;
    border: none;
    transition: opacity .15s, box-shadow .15s;
}
.btn-brand:hover { opacity: .88; box-shadow: 0 4px 14px rgba(23,66,245,.35); color:#fff !important; }
.btn-brand:active { opacity: .78; }

.card-header-brand {
    background: var(--brand-grad) !important;
    border-bottom: none !important;
    border-radius: .5rem .5rem 0 0;
    min-height: 52px;
}

.heading-brand {
    background: var(--brand-grad);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
</style>

<main id="monthly-digest-page" class="admin-page dashboard d-flex flex-nowrap">
    <?php require 'shared/menu.php'; ?>
    <div id="main-content" class="p-3 w-100" style="min-width:0;">

        <!-- Page header -->
        <div class="d-flex w-100 justify-content-between align-items-center mb-1">
            <h2 class="mb-0"><i class="bi bi-envelope-paper me-2"></i>Monthly Digest</h2>
            <button type="button" id="btnHeaderSend" class="btn btn-brand btn-sm">
                <i class="bi bi-send me-1"></i>Send Digest
            </button>
        </div>
        <p class="text-muted small mb-0">Manage and send the monthly email digest. Configure the template, schedule, and quick links below.</p>
        <hr>

        <?php if (!empty($_GET['digest'])): ?>
        <?php
            $digestMsg = $_SESSION['digest_result'] ?? '';
            unset($_SESSION['digest_result']);
            $cls = $_GET['digest'] === 'sent' ? 'alert-success' : 'alert-danger';
            $ico = $_GET['digest'] === 'sent' ? 'bi-envelope-check' : 'bi-exclamation-triangle';
        ?>
        <div class="alert <?php echo $cls; ?> alert-dismissible fade show" role="alert">
            <i class="bi <?php echo $ico; ?> me-2"></i><?php echo htmlspecialchars($digestMsg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- ══════════════════════════════════════════════════════════════
             SECTION 1 — SEND & SCHEDULE (merged row)
        ══════════════════════════════════════════════════════════════ -->
        <div class="row g-3 mb-3">

            <!-- Send card -->
            <div class="col-md-5 col-lg-4">
                <div class="card h-100 card-distinct" style="border:none;">
                    <div class="card-header card-header-brand d-flex align-items-center gap-2 py-3">
                        <i class="bi bi-envelope-paper text-white" style="font-size:16px;"></i>
                        <span class="fw-semibold text-white" style="font-size:14px;">Send Digest</span>
                    </div>
                    <div class="card-body d-flex flex-column gap-3 pt-3">
                        <p class="text-muted mb-0" style="font-size:12px;line-height:1.5;">
                            Manually trigger the monthly digest for any selected month and send it to all subscribed email groups.
                        </p>
                        <div>
                            <label class="form-label small fw-semibold mb-1" for="digestMonthPicker">Select Month</label>
                            <input type="month" id="digestMonthPicker"
                                   value="<?php echo date('Y-m', strtotime('first day of last month')); ?>"
                                   class="form-control form-control-sm"
                                   aria-label="Select month for digest">
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <button type="button" id="btnSendDigest" class="btn btn-brand btn-sm w-100 fw-semibold">
                                <i class="bi bi-send me-1"></i>Send Digest
                            </button>
                            <button type="button" id="btnPreviewDigest" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="bi bi-eye me-1"></i>Preview Email
                            </button>
                        </div>
                        <p class="text-muted mb-0" style="font-size:11px;">
                            <i class="bi bi-info-circle me-1"></i>Preview opens in a new tab.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Schedule card -->
            <div class="col-md-7 col-lg-8">
                <div class="card h-100 card-distinct" style="border:none;">
                    <div class="card-header card-header-brand d-flex align-items-center justify-content-between gap-2 py-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-calendar-event text-white" style="font-size:16px;"></i>
                            <span class="fw-semibold text-white" style="font-size:14px;">Automated Schedule</span>
                        </div>
                        <span id="schedTzPill" style="background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.35);border-radius:20px;padding:3px 10px;font-weight:600;font-size:11px;color:#fff;white-space:nowrap;backdrop-filter:blur(4px);">
                            <i class="bi bi-clock me-1"></i><?php echo $serverTz; ?> &bull; <?php echo $serverNow; ?>
                        </span>
                    </div>
                    <div class="card-body pt-3 pb-2">

                        <!-- ── How scheduling works ── -->
                        <div class="d-flex gap-2 mb-3 p-2 rounded-3" style="background:#fffbe6;border:1px solid #ffe082;font-size:12px;color:#555f6b;line-height:1.5;">
                            <i class="bi bi-info-circle-fill mt-1 flex-shrink-0" style="color:#f59e0b;font-size:13px;"></i>
                            <div>
                                <strong style="color:#1a1a1a;">The digest fires at the time you set, in the timezone you choose — not your browser's location.</strong><br>
                                e.g. <em>1st · 12:00 noon · Asia/Manila</em> = 4:00 AM London (UTC+0) = 11:00 PM New York the night before (UTC−5). Always confirm the timezone reflects where your send time is anchored.
                            </div>
                        </div>

                        <!-- ── Schedule fields ── -->
                        <div class="p-3 rounded-3 mb-2" style="background:#f8fbff;border:1px solid #d0e6f5;">
                            <p class="small fw-semibold mb-2" style="color:#0069AA;">
                                <i class="bi bi-clock me-1"></i>Send Schedule
                            </p>

                            <!-- Timezone row -->
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1" style="color:#374151;">
                                    <i class="bi bi-globe2 me-1" style="color:#0069AA;"></i>Timezone
                                </label>
                                <select id="digestTimezone" class="form-select form-select-sm" style="max-width:340px;">
                                    <?php foreach ($tzRegions as $region => $const): ?>
                                    <optgroup label="── <?php echo $region; ?> ──">
                                        <?php foreach (DateTimeZone::listIdentifiers($const) as $tz): ?>
                                        <option value="<?php echo $tz; ?>" <?php echo $savedTz === $tz ? 'selected' : ''; ?>>
                                            <?php echo $tz; ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                    <?php endforeach; ?>
                                </select>
                                <div class="mt-1" style="font-size:11px;color:#888;">The day and time below will be interpreted in this timezone.</div>
                            </div>

                            <!-- Day + Time + Save + Saved msg — all one row -->
                            <div class="d-flex align-items-center gap-2 mb-2" style="flex-wrap:nowrap;">
                                <select id="digestSchedDay" class="form-select form-select-sm flex-shrink-0" style="width:200px;">
                                    <?php for ($d = 1; $d <= 28; $d++): ?>
                                        <option value="<?php echo $d; ?>" <?php echo $schedDaySelect == $d ? 'selected' : ''; ?>>
                                            <?php echo $d . ($d==1?'st':($d==2?'nd':($d==3?'rd':'th'))); ?> of the month
                                        </option>
                                    <?php endfor; ?>
                                    <option value="last" <?php echo $schedDaySelect === 'last' ? 'selected' : ''; ?>>Last day of month</option>
                                </select>
                                <span class="small fw-semibold flex-shrink-0" style="color:#555f6b;">at</span>
                                <input type="time" id="digestSendTime" class="form-control form-control-sm flex-shrink-0"
                                       value="<?php echo htmlspecialchars($savedSchedTime); ?>" style="width:115px;">
                                <button type="button" id="btnSaveDigestSettings" class="btn btn-brand btn-sm flex-shrink-0">
                                    <i class="bi bi-floppy me-1"></i>Save Schedule
                                </button>
                                <span id="settingsSaveMsg" class="small fw-semibold flex-shrink-0"
                                      style="display:none;white-space:nowrap;color:#198754;">
                                    <i class="bi bi-check-circle-fill me-1"></i>Saved!
                                </span>
                            </div>

                            <!-- Live summary -->
                            <div id="schedSummary" class="d-flex align-items-center gap-2 px-2 py-2 mt-3 rounded-2" style="background:#e8f4fd;border-left:3px solid #0069AA;font-size:12px;color:#1a1a1a;">
                                <i class="bi bi-send-check flex-shrink-0" style="color:#0069AA;"></i>
                                <span id="schedSummaryText"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- ══════════════════════════════════════════════════════════════
             SECTION 2 — DIGEST HISTORY (full width)
        ══════════════════════════════════════════════════════════════ -->
        <div class="card border-0 mb-4" style="box-shadow:0 4px 24px rgba(0,105,170,.10),0 1.5px 6px rgba(0,0,0,.07);">
            <div class="card-header d-flex justify-content-between align-items-center py-2"
                 style="background:linear-gradient(90deg,#f0f7ff 0%,#f8fbff 100%);border-bottom:2px solid #d0e6f5;">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-primary" style="font-size:15px;"></i>
                    <span class="fw-semibold" style="font-size:14px;">Digest History</span>
                </div>
                <span id="historyPagerInfo" class="text-muted" style="font-size:12px;"></span>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="font-size:13px;">
                    <thead>
                        <tr style="background:#e8f4fd;border-bottom:2px solid #b8d9f0;">
                            <th class="px-3 py-2 fw-semibold" style="width:140px;color:#0069AA;letter-spacing:.3px;">Month</th>
                            <th class="py-2 fw-semibold" style="width:140px;color:#0069AA;letter-spacing:.3px;">Sent At</th>
                            <th class="py-2 fw-semibold" style="width:28%;color:#0069AA;letter-spacing:.3px;">Groups Sent To</th>
                            <th class="py-2 fw-semibold" style="color:#0069AA;letter-spacing:.3px;">News Sent</th>
                            <th class="py-2 fw-semibold text-center" style="width:110px;color:#0069AA;letter-spacing:.3px;">Status</th>
                        </tr>
                    </thead>
                    <tbody id="digestHistoryBody"></tbody>
                </table>
            </div>
            <div id="historyPager" class="d-flex justify-content-end align-items-center px-3 py-2 gap-2"
                 style="display:none;border-top:1px solid #d0e6f5;background:#f8fbff;">
                <button class="btn btn-xs btn-outline-primary" id="histPrevBtn" disabled>
                    <i class="bi bi-chevron-left"></i> Prev
                </button>
                <button class="btn btn-xs btn-outline-primary" id="histNextBtn" disabled>
                    Next <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>

        <hr class="section-divider">

        <!-- ══════════════════════════════════════════════════════════════
             SECTION 3 — EMAIL TEMPLATE
        ══════════════════════════════════════════════════════════════ -->
        <input type="hidden" id="digestAppUrl" value="<?php echo htmlspecialchars($appUrl, ENT_QUOTES); ?>">

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center" style="flex-wrap:nowrap;gap:12px;">
                <div style="min-width:0;">
                    <h5 class="fw-semibold mb-0 text-truncate heading-brand">
                        <i class="bi bi-palette me-2"></i>Email Template
                    </h5>
                    <p class="text-muted small mb-0">Customise the branding, content, and quick links shown in the digest email.</p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <span id="templateSaveMsg" class="text-success small fw-semibold" style="display:none;white-space:nowrap;">
                        <i class="bi bi-check-circle me-1"></i>Saved!
                    </span>
                    <span id="unsavedBadge" class="badge bg-warning text-dark" style="display:none;font-size:11px;white-space:nowrap;">
                        <i class="bi bi-pencil me-1"></i>Unsaved changes
                    </span>
                    <button type="button" id="btnSaveTemplate" class="btn btn-brand btn-sm" style="white-space:nowrap;">
                        <i class="bi bi-floppy me-1"></i>Save Template
                    </button>
                    <button type="button" id="btnFullPreview" class="btn btn-sm btn-outline-secondary" style="white-space:nowrap;">
                        <i class="bi bi-eye me-1"></i>Full Email Preview
                    </button>
                </div>
            </div>
            <p class="text-muted mt-1 mb-0" style="font-size:11px;">
                <i class="bi bi-info-circle me-1"></i>The live preview updates as you type. <strong>Save the template</strong> first to reflect changes in the Full Email Preview.
            </p>
        </div>

        <!-- Form (left) + Live preview (right) -->
        <div class="row g-3 mb-3">

            <!-- Left: form fields -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm h-100 card-distinct">
                    <div class="card-body d-flex flex-column gap-4">

                        <!-- Banner upload -->
                        <div>
                            <label class="form-label fw-semibold mb-2">
                                <i class="bi bi-image me-1 text-primary"></i>Email Banner
                            </label>

                            <!-- Current image (shown when banner exists) -->
                            <div id="bannerCurrentSection" <?php echo empty($tmplBannerFilename) ? 'style="display:none;"' : ''; ?>>
                                <img id="bannerPreviewImg"
                                     src="<?php echo htmlspecialchars($bannerPreviewUrl, ENT_QUOTES); ?>?v=<?php echo time(); ?>"
                                     alt="Current banner"
                                     class="img-thumbnail border shadow-sm d-block"
                                     style="max-height:120px;max-width:100%;object-fit:cover;">
                                <div class="d-flex align-items-center gap-2 mt-2 flex-wrap">
                                    <button type="button" id="btnRemoveBanner" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash3 me-1"></i>Remove Image
                                    </button>
                                    <span class="text-muted" style="font-size:11px;">
                                        <code id="bannerFilenameLabel"><?php echo htmlspecialchars($tmplBannerFilename); ?></code>
                                    </span>
                                </div>
                            </div>

                            <!-- Upload zone (shown when no banner / after remove) -->
                            <div id="bannerUploadSection" <?php echo !empty($tmplBannerFilename) ? 'style="display:none;"' : ''; ?>>
                                <input type="file" id="bannerFileInput" accept="image/jpeg,image/png,image/webp,image/gif" class="d-none">
                                <div id="bannerDropZone" class="banner-upload-zone rounded p-4 text-center">
                                    <i class="bi bi-cloud-upload display-5 text-muted mb-2 d-block"></i>
                                    <p class="mb-2 text-muted small">Choose a banner image or drag and drop here</p>
                                    <button type="button" id="btnPickBanner" class="btn btn-primary btn-sm">
                                        <i class="bi bi-upload me-1"></i>Browse Files
                                    </button>
                                    <p class="text-muted mt-2 mb-0" style="font-size:11px;">JPG / PNG / WEBP &middot; max 2 MB &middot; 600&times;200 px recommended</p>
                                </div>
                                <div id="banner-file-list" class="mt-2"></div>
                            </div>
                        </div>

                        <!-- Email Title -->
                        <div>
                            <label class="form-label fw-semibold" for="tmplTitle">
                                <i class="bi bi-type me-1 text-primary"></i>Email Title
                            </label>
                            <input type="text" id="tmplTitle" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($tmplTitle, ENT_QUOTES); ?>"
                                   placeholder="DPS Services Hub Update">
                            <div class="form-text">Large blue heading at the top. Subject line also uses this.</div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="form-label fw-semibold" for="tmplIntro">
                                <i class="bi bi-text-paragraph me-1 text-primary"></i>Description
                            </label>
                            <textarea id="tmplIntro" class="form-control form-control-sm" rows="4"
                                      placeholder="Here's your monthly roundup..."><?php echo htmlspecialchars($tmplIntro, ENT_QUOTES); ?></textarea>
                            <div class="form-text">Shown below the title, before the news items.</div>
                        </div>

                        <!-- Featured Section Heading -->
                        <div>
                            <label class="form-label fw-semibold" for="tmplFeaturedHeading">
                                <i class="bi bi-collection me-1 text-primary"></i>Featured Section Heading
                            </label>
                            <input type="text" id="tmplFeaturedHeading" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($tmplFeaturedHeading, ENT_QUOTES); ?>"
                                   placeholder="Featured Updates">
                            <div class="form-text">Heading above the news cards.</div>
                        </div>

                        <!-- Quick Links Heading -->
                        <div>
                            <label class="form-label fw-semibold" for="tmplQlHeading">
                                <i class="bi bi-link-45deg me-1 text-primary"></i>Quick Links Section Heading
                            </label>
                            <input type="text" id="tmplQlHeading" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars(html_entity_decode($tmplQlHeading), ENT_QUOTES); ?>"
                                   placeholder="Quick Links &amp; Resources">
                            <div class="form-text">Heading above the quick link cards.</div>
                        </div>

                        <!-- Footer Message -->
                        <div>
                            <label class="form-label fw-semibold" for="tmplFooterText">
                                <i class="bi bi-text-center me-1 text-primary"></i>Footer Message
                            </label>
                            <textarea id="tmplFooterText" class="form-control form-control-sm" rows="2"
                                      placeholder="Thank you for being part of..."><?php echo htmlspecialchars($tmplFooterText, ENT_QUOTES); ?></textarea>
                            <div class="form-text">Shown in the thank-you block at the bottom.</div>
                        </div>

                    </div>
                </div>
            </div><!-- /left col -->

            <!-- Right: live preview -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent d-flex align-items-center gap-2 py-2 flex-wrap">
                        <i class="bi bi-eye text-secondary"></i>
                        <span class="fw-semibold text-secondary" style="font-size:14px;">Live Preview</span>
                        <div class="d-flex align-items-center gap-1 ms-auto">
                            <label class="small text-muted mb-0 me-1" style="white-space:nowrap;font-size:11px;">Previewing as:</label>
                            <select id="previewGroupFilter" class="form-select form-select-sm" style="width:auto;min-width:160px;font-size:12px;">
                                <option value="">All groups (combined)</option>
                                <?php foreach ($digestGroups as $grp): ?>
                                <option value="<?php echo (int)$grp['id']; ?>">
                                    <?php echo htmlspecialchars($grp['group_name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="email-preview-shell">
                            <div class="email-preview-card">

                                <!-- Banner -->
                                <div class="ep-banner">
                                    <img id="digestBannerEmailPreview"
                                         src="<?php echo htmlspecialchars($bannerPreviewUrl, ENT_QUOTES); ?>?v=<?php echo time(); ?>"
                                         alt="Email banner">
                                </div>

                                <!-- Title -->
                                <div class="ep-title-bar">
                                    <h1 id="previewTitle"><?php echo htmlspecialchars($tmplTitle); ?></h1>
                                </div>

                                <!-- Edition (dynamic from month picker) -->
                                <div class="ep-edition" id="previewMonthEdition">Edition</div>

                                <!-- Description -->
                                <div class="ep-description">
                                    <span id="previewIntro"><?php echo nl2br(htmlspecialchars($tmplIntro)); ?></span>
                                </div>

                                <!-- Content body -->
                                <div class="ep-body">

                                    <!-- Featured heading -->
                                    <div class="ep-section-heading" id="previewFeaturedHeading">
                                        <?php echo htmlspecialchars($tmplFeaturedHeading); ?>
                                    </div>

                                    <!-- News items (AJAX) -->
                                    <div id="previewNewsArea">
                                        <div class="ep-news-placeholder">
                                            <i class="bi bi-card-list" style="font-size:1.4rem;display:block;margin-bottom:5px;"></i>
                                            Select a month above to see news items
                                        </div>
                                    </div>

                                    <!-- Quick Links heading + grid -->
                                    <div id="previewQlSection">
                                        <div class="ep-section-heading" id="previewQlHeading">
                                            <?php echo html_entity_decode($tmplQlHeading); ?>
                                        </div>
                                        <div class="ep-ql-grid" id="previewQlGrid">
                                            <?php
                                            $maxRows = max(count($qlLeftActive), count($qlRightActive));
                                            for ($i = 0; $i < $maxRows; $i++):
                                                foreach (['L' => $qlLeftActive, 'R' => $qlRightActive] as $side => $col):
                                                    if (isset($col[$i])): $ql = $col[$i]; ?>
                                                        <div class="ep-ql-card">
                                                            <div class="ep-ql-title"><?php echo htmlspecialchars($ql['title']); ?></div>
                                                            <div class="ep-ql-desc"><?php echo htmlspecialchars($ql['description'] ?? ''); ?></div>
                                                            <div class="ep-ql-cta"><?php echo htmlspecialchars($ql['cta_text']); ?> &rarr;</div>
                                                        </div>
                                                    <?php else: ?><div></div><?php
                                                    endif;
                                                endforeach;
                                            endfor; ?>
                                        </div>
                                    </div>

                                </div><!-- /ep-body -->

                                <!-- Thank-you block -->
                                <div class="ep-body">
                                    <div class="ep-thankyou" id="previewFooter">
                                        <?php echo htmlspecialchars($tmplFooterText); ?>
                                    </div>
                                </div>

                                <!-- Footer -->
                                <div class="ep-footer">
                                    <span class="ep-footer-right">&copy; <?php echo date('Y'); ?> Deltek, Inc.<br>DPS Services Hub</span>
                                    Best regards,<br>
                                    <strong style="color:var(--ep-black);">The DPS Services Hub Team</strong>
                                </div>

                            </div><!-- /email-preview-card -->
                        </div><!-- /email-preview-shell -->
                    </div>
                </div>
            </div><!-- /right col -->

        </div><!-- /form + preview row -->

        <!-- ── Quick Links card grid ───────────────────────────────────── -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center py-2">
                <div>
                    <span class="fw-semibold" style="font-size:14px;">
                        <i class="bi bi-link-45deg me-1 text-secondary"></i>Quick Links &amp; Resources
                    </span>
                    <span class="text-muted ms-2" style="font-size:12px;">Drag cards to reorder or move between columns. Reflects in preview above.</span>
                    <span class="ms-2" style="font-size:11px;color:#198754;"><i class="bi bi-lightning-charge-fill me-1"></i>Changes save instantly.</span>
                </div>
                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#qlAddModal">
                    <i class="bi bi-plus-lg me-1"></i>Add Link
                </button>
            </div>
            <div class="card-body">
                <div class="row g-3" id="ql-cards-wrapper">
                    <!-- Left column -->
                    <div class="col-md-6">
                        <h6 class="fw-semibold text-muted mb-2" style="font-size:13px;">
                            <i class="bi bi-layout-sidebar-inset me-1"></i>Left Column
                        </h6>
                        <div id="ql-col-left" class="ql-drop-zone">
                            <?php foreach ($qlLeft as $ql): ?>
                            <div class="ql-card-item <?php echo $ql['status'] === 'inactive' ? 'ql-inactive' : ''; ?>"
                                 data-uuid="<?php echo htmlspecialchars($ql['uuid']); ?>"
                                 data-title="<?php echo htmlspecialchars($ql['title'], ENT_QUOTES); ?>"
                                 data-description="<?php echo htmlspecialchars($ql['description'] ?? '', ENT_QUOTES); ?>"
                                 data-cta="<?php echo htmlspecialchars($ql['cta_text'], ENT_QUOTES); ?>"
                                 data-url="<?php echo htmlspecialchars($ql['url'], ENT_QUOTES); ?>"
                                 data-status="<?php echo htmlspecialchars($ql['status']); ?>">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="bi bi-grip-vertical ql-grip mt-1"></i>
                                    <div class="flex-grow-1" style="min-width:0;">
                                        <div class="fw-semibold text-truncate" style="font-size:13px;"><?php echo htmlspecialchars($ql['title']); ?></div>
                                        <div class="text-muted text-truncate" style="font-size:11px;"><?php echo htmlspecialchars($ql['description'] ?? ''); ?></div>
                                        <div class="d-flex gap-1 mt-1 flex-wrap">
                                            <span class="badge bg-light text-dark border" style="font-size:10px;"><?php echo htmlspecialchars($ql['cta_text']); ?></span>
                                            <span class="badge <?php echo $ql['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>" style="font-size:10px;"><?php echo ucfirst($ql['status']); ?></span>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1 flex-shrink-0">
                                        <button class="btn btn-xs btn-outline-secondary btn-ql-edit"
                                                data-uuid="<?php echo htmlspecialchars($ql['uuid']); ?>"
                                                data-title="<?php echo htmlspecialchars($ql['title'], ENT_QUOTES); ?>"
                                                data-description="<?php echo htmlspecialchars($ql['description'] ?? '', ENT_QUOTES); ?>"
                                                data-cta="<?php echo htmlspecialchars($ql['cta_text'], ENT_QUOTES); ?>"
                                                data-url="<?php echo htmlspecialchars($ql['url'], ENT_QUOTES); ?>"
                                                data-status="<?php echo htmlspecialchars($ql['status']); ?>">
                                            <i class="bi bi-pen"></i>
                                        </button>
                                        <button class="btn btn-xs btn-outline-danger btn-ql-delete"
                                                data-uuid="<?php echo htmlspecialchars($ql['uuid']); ?>"
                                                data-title="<?php echo htmlspecialchars($ql['title'], ENT_QUOTES); ?>">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php if (empty($qlLeft)): ?>
                                <p class="text-muted text-center py-2 mb-0" style="font-size:12px;">No cards — drag here or add one.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- Right column -->
                    <div class="col-md-6">
                        <h6 class="fw-semibold text-muted mb-2" style="font-size:13px;">
                            <i class="bi bi-layout-sidebar-inset-reverse me-1"></i>Right Column
                        </h6>
                        <div id="ql-col-right" class="ql-drop-zone">
                            <?php foreach ($qlRight as $ql): ?>
                            <div class="ql-card-item <?php echo $ql['status'] === 'inactive' ? 'ql-inactive' : ''; ?>"
                                 data-uuid="<?php echo htmlspecialchars($ql['uuid']); ?>"
                                 data-title="<?php echo htmlspecialchars($ql['title'], ENT_QUOTES); ?>"
                                 data-description="<?php echo htmlspecialchars($ql['description'] ?? '', ENT_QUOTES); ?>"
                                 data-cta="<?php echo htmlspecialchars($ql['cta_text'], ENT_QUOTES); ?>"
                                 data-url="<?php echo htmlspecialchars($ql['url'], ENT_QUOTES); ?>"
                                 data-status="<?php echo htmlspecialchars($ql['status']); ?>">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="bi bi-grip-vertical ql-grip mt-1"></i>
                                    <div class="flex-grow-1" style="min-width:0;">
                                        <div class="fw-semibold text-truncate" style="font-size:13px;"><?php echo htmlspecialchars($ql['title']); ?></div>
                                        <div class="text-muted text-truncate" style="font-size:11px;"><?php echo htmlspecialchars($ql['description'] ?? ''); ?></div>
                                        <div class="d-flex gap-1 mt-1 flex-wrap">
                                            <span class="badge bg-light text-dark border" style="font-size:10px;"><?php echo htmlspecialchars($ql['cta_text']); ?></span>
                                            <span class="badge <?php echo $ql['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>" style="font-size:10px;"><?php echo ucfirst($ql['status']); ?></span>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1 flex-shrink-0">
                                        <button class="btn btn-xs btn-outline-secondary btn-ql-edit"
                                                data-uuid="<?php echo htmlspecialchars($ql['uuid']); ?>"
                                                data-title="<?php echo htmlspecialchars($ql['title'], ENT_QUOTES); ?>"
                                                data-description="<?php echo htmlspecialchars($ql['description'] ?? '', ENT_QUOTES); ?>"
                                                data-cta="<?php echo htmlspecialchars($ql['cta_text'], ENT_QUOTES); ?>"
                                                data-url="<?php echo htmlspecialchars($ql['url'], ENT_QUOTES); ?>"
                                                data-status="<?php echo htmlspecialchars($ql['status']); ?>">
                                            <i class="bi bi-pen"></i>
                                        </button>
                                        <button class="btn btn-xs btn-outline-danger btn-ql-delete"
                                                data-uuid="<?php echo htmlspecialchars($ql['uuid']); ?>"
                                                data-title="<?php echo htmlspecialchars($ql['title'], ENT_QUOTES); ?>">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php if (empty($qlRight)): ?>
                                <p class="text-muted text-center py-2 mb-0" style="font-size:12px;">No cards — drag here or add one.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /main-content -->
</main>


<!-- ══════════════════════════════════════════════════════════════════════
     MODALS
══════════════════════════════════════════════════════════════════════ -->

<!-- Digest Confirm Modal -->
<div class="modal fade" id="digestConfirmModal" tabindex="-1" aria-labelledby="digestConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="digestConfirmModalLabel">
                    <i class="bi bi-envelope-paper me-2"></i>Send Monthly Digest &mdash; <span id="digestMonthLabel"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="digestRecipientsLoading" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading groups&hellip;
                </div>
                <div id="digestRecipientsError" class="alert alert-danger py-2" style="display:none;"></div>
                <div id="digestRecipientsContent" style="display:none;">
                    <div id="digestAlreadySentWarn" class="alert alert-warning py-2 mb-3" style="display:none;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>A digest was already sent for this month.</strong> Sending again will deliver duplicate emails.
                    </div>
                    <p class="mb-2 text-muted" style="font-size:13px;">
                        Select which resource groups to include. Groups with no news assigned this month are greyed out.
                    </p>
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div id="digestSelectionSummary" class="small fw-semibold" style="color:#0069AA;"></div>
                        <div class="d-flex gap-2">
                            <a href="#" id="digestSelectAll"   class="small text-primary text-decoration-none">Select All</a>
                            <span class="text-muted small">·</span>
                            <a href="#" id="digestDeselectAll" class="small text-secondary text-decoration-none">Deselect All</a>
                        </div>
                    </div>
                    <div id="digestGroupList" style="max-height:340px;overflow-y:auto;display:flex;flex-direction:column;gap:8px;"></div>
                </div>
            </div>
            <div class="modal-footer d-flex align-items-center justify-content-between">
                <div id="digestSendSummaryFooter" class="text-muted small" style="display:none;"></div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" action="index.php?action=sendMonthlyDigest" id="digestSendForm" style="display:inline;">
                        <input type="hidden" name="digest_month" id="digestSendMonth" value="">
                        <div id="digestGroupInputs"></div>
                        <button type="submit" id="digestSendBtn" class="btn btn-brand" disabled>
                            <i class="bi bi-send me-1"></i><span id="digestSendBtnLabel">Send Now</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Link Add Modal -->
<div class="modal fade" id="qlAddModal" tabindex="-1" aria-labelledby="qlAddModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="qlAddModalLabel"><i class="bi bi-plus-lg me-1"></i>Add Quick Link</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="qlAddError" class="alert alert-danger py-2 small mb-3" style="display:none;"></div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold" for="qlAddTitle">Title <span class="text-danger">*</span></label>
                    <input type="text" id="qlAddTitle" class="form-control form-control-sm" placeholder="e.g. DPS Roadmap 2025">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold" for="qlAddDesc">Description</label>
                    <textarea id="qlAddDesc" class="form-control form-control-sm" rows="2" placeholder="Short description shown on the card"></textarea>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold" for="qlAddCta">Button Text</label>
                        <input type="text" id="qlAddCta" class="form-control form-control-sm" placeholder="Learn More">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold" for="qlAddColSide">Start in Column</label>
                        <select id="qlAddColSide" class="form-select form-select-sm">
                            <option value="left">Left</option>
                            <option value="right">Right</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold" for="qlAddUrl">URL <span class="text-danger">*</span></label>
                    <input type="url" id="qlAddUrl" class="form-control form-control-sm" placeholder="https://...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="btnQlAddSave" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Add Link
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Quick Link Edit Modal -->
<div class="modal fade" id="qlEditModal" tabindex="-1" aria-labelledby="qlEditModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="qlEditModalLabel"><i class="bi bi-pen me-1"></i>Edit Quick Link</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="qlEditUuid">
                <div class="mb-3">
                    <label class="form-label small fw-semibold" for="qlEditTitle">Title <span class="text-danger">*</span></label>
                    <input type="text" id="qlEditTitle" class="form-control form-control-sm">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold" for="qlEditDesc">Description</label>
                    <textarea id="qlEditDesc" class="form-control form-control-sm" rows="2"></textarea>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-8">
                        <label class="form-label small fw-semibold" for="qlEditCta">Button Text</label>
                        <input type="text" id="qlEditCta" class="form-control form-control-sm">
                    </div>
                    <div class="col-sm-4">
                        <label class="form-label small fw-semibold" for="qlEditStatus">Status</label>
                        <select id="qlEditStatus" class="form-select form-select-sm">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold" for="qlEditUrl">URL <span class="text-danger">*</span></label>
                    <input type="url" id="qlEditUrl" class="form-control form-control-sm">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="btnQlEditSave" class="btn btn-primary btn-sm">
                    <i class="bi bi-check-lg me-1"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Quick Link Delete Confirm -->
<div class="modal fade" id="qlDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Delete Quick Link</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">Delete <strong id="qlDeleteTitle"></strong>? This cannot be undone.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="btnQlDeleteConfirm" class="btn btn-danger btn-sm" data-uuid="">
                    <i class="bi bi-trash3 me-1"></i>Delete
                </button>
            </div>
        </div>
    </div>
</div>

<?php require 'shared/footer.php'; ?>

<!-- SortableJS -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.3/Sortable.min.js"></script>
<script>
jQuery(document).ready(function ($) {

    // ── Helpers ───────────────────────────────────────────────────────
    function escHtml(s) {
        return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    function formatBytes(b) {
        return b < 1024 ? b + ' B' : b < 1048576 ? Math.round(b/1024) + ' KB' : (b/1048576).toFixed(1) + ' MB';
    }

    // ── History pagination ─────────────────────────────────────────────
    var historyData  = <?php echo json_encode($digestLog); ?>;
    var histPage     = 0;
    var histPageSize = 5;

    function renderHistoryPage() {
        var start = histPage * histPageSize;
        var end   = Math.min(start + histPageSize, historyData.length);
        var rows  = '';
        for (var i = start; i < end; i++) {
            var log = historyData[i];
            var d   = new Date((log.sent_at || '').replace(' ', 'T'));
            var sentDate = isNaN(d) ? '—' : d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            var sentTime = isNaN(d) ? '' : d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });

            // Format digest_month (YYYY-MM) → "Month YYYY"
            var monthLabel = log.digest_month || '—';
            var mp = (log.digest_month || '').split('-');
            if (mp.length === 2) {
                var ml = new Date(parseInt(mp[0]), parseInt(mp[1]) - 1, 1);
                monthLabel = ml.toLocaleString('default', { month: 'long', year: 'numeric' });
            }

            var badge = log.status === 'sent'
                ? '<span class="badge rounded-pill" style="background:#d1f5e0;color:#0a6640;font-weight:600;"><i class="bi bi-check-circle me-1"></i>Sent</span>'
                : log.status === 'partial'
                    ? '<span class="badge rounded-pill" style="background:#fff3cd;color:#7d5a00;font-weight:600;"><i class="bi bi-exclamation-circle me-1"></i>Partial</span>'
                    : '<span class="badge rounded-pill" style="background:#fde8e8;color:#b91c1c;font-weight:600;"><i class="bi bi-x-circle me-1"></i>Failed</span>';

            // Derive totals from groups_sent JSON (no dedicated count columns in schema)
            var groups = null;
            try { groups = log.groups_sent ? JSON.parse(log.groups_sent) : null; } catch(e) { groups = null; }
            var newsCount  = 0;
            var totalRecip = 0;
            if (groups) {
                groups.forEach(function(g) {
                    newsCount  += (g.news_titles || []).length;
                    totalRecip += (g.emails      || []).length;
                });
            }

            // Build parallel Groups and News cells
            var groupsHtml = '';
            var newsHtml   = '';

            if (groups && groups.length) {
                groups.forEach(function(g, gi) {
                    var sep = gi > 0
                        ? 'border-top:1px solid #e9ecef;margin-top:10px;padding-top:10px;'
                        : '';

                    // ── Groups cell: plain text ──
                    var emailLines = (g.emails || []).map(function(e) {
                        return '<div style="font-size:11px;color:#555f6b;line-height:1.5;">' + escHtml(e) + '</div>';
                    }).join('');

                    groupsHtml += '<div style="' + sep + '">' +
                        '<div style="font-size:12px;font-weight:700;color:#1742f5;margin-bottom:3px;">' + escHtml(g.name) + '</div>' +
                        (emailLines || '<div style="font-size:11px;color:#adb5bd;">No recipients</div>') +
                    '</div>';

                    // ── News cell: titled list ──
                    var newsList = (g.news_titles || []).map(function(t) {
                        return '<div style="display:flex;align-items:baseline;gap:6px;margin-bottom:4px;">' +
                               '<span style="flex-shrink:0;width:5px;height:5px;border-radius:50%;' +
                                      'background:#1742f5;display:inline-block;margin-top:4px;"></span>' +
                               '<span style="font-size:12px;color:#1a1a1a;line-height:1.4;">' + escHtml(t) + '</span>' +
                               '</div>';
                    }).join('');

                    newsHtml += '<div style="' + sep + '">' +
                        (newsList || '<span style="font-size:11px;color:#adb5bd;">—</span>') +
                    '</div>';
                });
            } else {
                var fallback = log.status === 'failed'
                    ? '<span class="text-muted small"><i class="bi bi-slash-circle me-1"></i>' + escHtml(log.notes || 'Send failed') + '</span>'
                    : '<span class="text-muted small">No data</span>';
                groupsHtml = fallback;
                newsHtml   = '<span class="text-muted small">—</span>';
            }

            var rowBg = (i % 2 === 0) ? '' : 'style="background:#f8fbff;"';
            rows += '<tr ' + rowBg + '>' +
                '<td class="px-3 py-2 fw-semibold" style="color:#0069AA;vertical-align:top;">' + escHtml(monthLabel) + '</td>' +
                '<td class="py-2" style="white-space:nowrap;vertical-align:top;">' +
                    '<span style="font-weight:500;">' + sentDate + '</span>' +
                    (sentTime ? '<br><span class="text-muted" style="font-size:11px;">' + sentTime + '</span>' : '') +
                '</td>' +
                '<td class="py-2" style="vertical-align:top;line-height:1.5;">' + groupsHtml + '</td>' +
                '<td class="py-2" style="vertical-align:top;line-height:1.5;">' + newsHtml + '</td>' +
                '<td class="py-2 text-center" style="vertical-align:top;">' + badge + '</td>' +
                '</tr>';
        }
        if (!rows) rows = '<tr><td colspan="5" class="text-muted text-center py-4"><i class="bi bi-inbox me-2" style="font-size:1.2rem;"></i>No digests sent yet.</td></tr>';
        $('#digestHistoryBody').html(rows);

        var totalPages = Math.ceil(historyData.length / histPageSize) || 1;
        $('#historyPager').css('display', 'flex');
        $('#historyPagerInfo').text(
            historyData.length > histPageSize
                ? 'Showing ' + (start + 1) + '\u2013' + end + ' of ' + historyData.length + ' entries'
                : historyData.length + (historyData.length === 1 ? ' entry' : ' entries')
        );
        $('#histPrevBtn').prop('disabled', histPage === 0);
        $('#histNextBtn').prop('disabled', histPage >= totalPages - 1);
    }
    renderHistoryPage();
    $('#histPrevBtn').on('click', function() { if (histPage > 0) { histPage--; renderHistoryPage(); } });
    $('#histNextBtn').on('click', function() {
        if (histPage < Math.ceil(historyData.length / histPageSize) - 1) { histPage++; renderHistoryPage(); }
    });

    // ── Banner upload (cert-admin style) ──────────────────────────────
    var bannerDropZone = document.getElementById('bannerDropZone');

    // Browse button
    $('#btnPickBanner').on('click', function(e) {
        e.stopPropagation();
        $('#bannerFileInput').click();
    });
    // Click anywhere on the drop zone (except Browse button) also opens picker
    $(bannerDropZone).on('click', function(e) {
        if (!$(e.target).is('button, button *')) { $('#bannerFileInput').click(); }
    });

    // Drag-and-drop
    bannerDropZone.addEventListener('dragover', function(e) {
        e.preventDefault(); bannerDropZone.classList.add('dragover');
    });
    bannerDropZone.addEventListener('dragleave', function() {
        bannerDropZone.classList.remove('dragover');
    });
    bannerDropZone.addEventListener('drop', function(e) {
        e.preventDefault(); bannerDropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length) { handleBannerFile(e.dataTransfer.files[0]); }
    });

    $('#bannerFileInput').on('change', function() {
        if (this.files.length) { handleBannerFile(this.files[0]); }
    });

    function handleBannerFile(file) {
        var allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
        if (!allowed.includes(file.type)) {
            $('#banner-file-list').html('<div class="alert alert-danger py-1 px-2 mb-0 mt-2" style="font-size:12px;"><i class="bi bi-exclamation-triangle me-1"></i>Invalid file type. Allowed: JPG, PNG, WEBP, GIF.</div>');
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            $('#banner-file-list').html('<div class="alert alert-danger py-1 px-2 mb-0 mt-2" style="font-size:12px;"><i class="bi bi-exclamation-triangle me-1"></i>File too large (max 2 MB).</div>');
            return;
        }
        // Show local preview immediately while uploading
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#bannerPreviewImg').attr('src', e.target.result);
            $('#digestBannerEmailPreview').attr('src', e.target.result);
        };
        reader.readAsDataURL(file);

        $('#banner-file-list').html('<div class="alert alert-info py-1 px-2 mb-0 mt-2" style="font-size:12px;"><span class="spinner-border spinner-border-sm me-1"></span>Uploading ' + escHtml(file.name) + '&hellip;</div>');

        var fd = new FormData();
        fd.append('banner_file', file);   // matches uploadDigestBanner action
        $.ajax({
            url: 'index.php?action=uploadDigestBanner',
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    var ts      = new Date().getTime();
                    var baseUrl = $('#digestAppUrl').val() || '';
                    var newSrc  = baseUrl + '/images/' + encodeURIComponent(res.filename) + '?v=' + ts;
                    $('#bannerPreviewImg, #digestBannerEmailPreview').attr('src', newSrc);
                    $('#bannerFilenameLabel').text(res.filename);
                    $('#banner-file-list').html('');
                    $('#bannerUploadSection').hide();
                    $('#bannerCurrentSection').show();
                } else {
                    $('#banner-file-list').html('<div class="alert alert-danger py-1 px-2 mb-0 mt-2" style="font-size:12px;"><i class="bi bi-exclamation-triangle me-1"></i>' + escHtml(res.message || 'Upload failed.') + '</div>');
                }
            },
            error: function() {
                $('#banner-file-list').html('<div class="alert alert-danger py-1 px-2 mb-0 mt-2" style="font-size:12px;">Upload error. Please try again.</div>');
            }
        });
    }

    var defaultBannerSrc = $('#digestAppUrl').val() + '/images/banner_monthly-digest.png';

    $('#btnRemoveBanner').on('click', function() {
        var $btn = $(this);
        $btn.prop('disabled', true);
        $.post('index.php?action=resetDigestBanner')
            .done(function(res) {
                if (res.success) {
                    var ts = new Date().getTime();
                    var src = $('#digestAppUrl').val() + '/images/' + encodeURIComponent(res.filename) + '?v=' + ts;
                    $('#bannerPreviewImg').attr('src', src);
                    $('#digestBannerEmailPreview').attr('src', src);
                    $('#bannerFilenameLabel').text(res.filename);
                }
            })
            .always(function() {
                $('#bannerCurrentSection').hide();
                $('#bannerUploadSection').show();
                $('#bannerFileInput').val('');
                $('#banner-file-list').html('');
                $btn.prop('disabled', false);
            });
    });

    // ── Live preview — text fields ────────────────────────────────────
    function syncPreview() {
        $('#previewTitle').text($('#tmplTitle').val() || '(Email Title)');
        $('#previewFeaturedHeading').text($('#tmplFeaturedHeading').val() || '(Featured Heading)');
        $('#previewQlHeading').text($('#tmplQlHeading').val() || '(Quick Links Heading)');
        $('#previewFooter').text($('#tmplFooterText').val() || '(Footer message)');
        var intro = escHtml($('#tmplIntro').val() || '(Description)').replace(/\n/g, '<br>');
        $('#previewIntro').html(intro);
    }
    $('#tmplTitle, #tmplFeaturedHeading, #tmplQlHeading, #tmplIntro, #tmplFooterText').on('input', syncPreview);
    syncPreview();

    // ── Live preview — month/edition label ────────────────────────────
    function syncMonthLabel() {
        var val = $('#digestMonthPicker').val();
        if (!val) { $('#previewMonthEdition').text('Edition'); return; }
        var parts = val.split('-');
        var label = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, 1)
                        .toLocaleString('default', { month: 'long', year: 'numeric' });
        $('#previewMonthEdition').text(label + ' Edition');
    }
    syncMonthLabel();
    $('#digestMonthPicker').on('change', function() { syncMonthLabel(); loadNewsPreview(); });
    $('#previewGroupFilter').on('change', loadNewsPreview);

    // ── Live preview — news items (AJAX) ──────────────────────────────
    function loadNewsPreview() {
        var month   = $('#digestMonthPicker').val();
        var groupId = $('#previewGroupFilter').val();
        if (!month) return;
        var url = 'index.php?action=getNewsForPreview&month=' + encodeURIComponent(month);
        if (groupId) url += '&group_id=' + encodeURIComponent(groupId);
        $('#previewNewsArea').html('<div class="text-center py-3" style="color:#adb5bd;font-size:11px;"><span class="spinner-border spinner-border-sm me-1"></span>Loading&hellip;</div>');
        $.getJSON(url)
            .done(function(items) {
                if (!items || items.length === 0) {
                    $('#previewNewsArea').html('<div class="ep-news-placeholder"><i class="bi bi-inbox" style="font-size:1.4rem;display:block;margin-bottom:5px;"></i>No news items for this month.</div>');
                    return;
                }
                var html = '';
                items.forEach(function(item) {
                    var date = '';
                    if (item.card_added) {
                        var d = new Date(item.card_added.replace(' ', 'T'));
                        date = d.toLocaleDateString('en-US', {month:'long',day:'numeric',year:'numeric'}).toUpperCase();
                    }
                    html += '<div class="ep-news-card">';
                    if (item.product_name) html += '<div><span class="ep-news-product">' + escHtml(item.product_name) + '</span></div>';
                    if (date) html += '<div class="ep-news-date">' + escHtml(date) + '</div>';
                    html += '<div class="ep-news-title">' + escHtml(item.card_title || '') + '</div>';
                    if (item.card_description) {
                        // Render HTML from Quill as-is (admin-only page)
                        html += '<div class="ep-news-desc">' + item.card_description + '</div>';
                    }
                    html += '<div class="ep-news-readmore">Read more &rarr;</div>';
                    html += '</div>';
                });
                $('#previewNewsArea').html(html);
            })
            .fail(function() {
                $('#previewNewsArea').html('<div style="color:#dc3545;font-size:11px;padding:8px;">Failed to load news items.</div>');
            });
    }
    loadNewsPreview();

    // ── Live preview — Quick Links grid ───────────────────────────────
    function updateQlPreview() {
        var left = [], right = [];
        $('#ql-col-left .ql-card-item').each(function() {
            if ($(this).data('status') === 'active') {
                left.push({ title: $(this).data('title'), desc: $(this).data('description'), cta: $(this).data('cta') });
            }
        });
        $('#ql-col-right .ql-card-item').each(function() {
            if ($(this).data('status') === 'active') {
                right.push({ title: $(this).data('title'), desc: $(this).data('description'), cta: $(this).data('cta') });
            }
        });
        var maxRows = Math.max(left.length, right.length);
        if (maxRows === 0) {
            $('#previewQlGrid').html('<div class="ep-news-placeholder" style="grid-column:1/-1;">No active Quick Links.</div>');
            return;
        }
        var html = '';
        function cardHtml(item) {
            if (!item) return '<div></div>';
            return '<div class="ep-ql-card"><div class="ep-ql-title">' + escHtml(item.title) + '</div>' +
                   '<div class="ep-ql-desc">' + escHtml(item.desc || '') + '</div>' +
                   '<div class="ep-ql-cta">' + escHtml(item.cta || 'Learn More') + ' &rarr;</div></div>';
        }
        for (var i = 0; i < maxRows; i++) { html += cardHtml(left[i]) + cardHtml(right[i]); }
        $('#previewQlGrid').html(html);
    }
    updateQlPreview();

    // ── SortableJS ────────────────────────────────────────────────────
    var qlSaveTimer = null;
    function onQlDragEnd() {
        // Update live preview immediately on drop — no waiting for AJAX
        updateQlPreview();
        // Debounce the DB save slightly in case of rapid moves
        clearTimeout(qlSaveTimer);
        qlSaveTimer = setTimeout(saveQlOrder, 300);
    }

    Sortable.create(document.getElementById('ql-col-left'), {
        group: 'quicklinks', animation: 150, ghostClass: 'sortable-ghost', onEnd: onQlDragEnd
    });
    Sortable.create(document.getElementById('ql-col-right'), {
        group: 'quicklinks', animation: 150, ghostClass: 'sortable-ghost', onEnd: onQlDragEnd
    });

    function saveQlOrder() {
        var items = [];
        $('#ql-col-left .ql-card-item').each(function(idx) {
            items.push({ uuid: $(this).data('uuid'), col_side: 'left',  sort_order: idx+1 });
        });
        $('#ql-col-right .ql-card-item').each(function(idx) {
            items.push({ uuid: $(this).data('uuid'), col_side: 'right', sort_order: idx+1 });
        });
        $.post('index.php?action=reorderDigestQuickLinks', { items: JSON.stringify(items) });
    }

    // ── Template Save ─────────────────────────────────────────────────
    function saveTemplate(callback) {
        $.post('index.php?action=saveDigestTemplate', {
            digest_title:            $('#tmplTitle').val().trim(),
            digest_intro:            $('#tmplIntro').val().trim(),
            digest_featured_heading: $('#tmplFeaturedHeading').val().trim(),
            digest_ql_heading:       $('#tmplQlHeading').val().trim(),
            digest_footer_text:      $('#tmplFooterText').val().trim(),
        }).done(function(res) {
            if (res.success) {
                $('#templateSaveMsg').fadeIn().delay(2500).fadeOut();
                if (typeof callback === 'function') callback();
            } else { alert('Failed to save template settings.'); }
        }).fail(function() { alert('Error saving template settings.'); });
    }
    // Track unsaved template changes
    var hasUnsavedChanges = false;
    function markUnsaved() {
        hasUnsavedChanges = true;
        $('#unsavedBadge').show();
    }
    $('#tmplTitle, #tmplFeaturedHeading, #tmplQlHeading, #tmplIntro, #tmplFooterText').on('input', markUnsaved);

    $('#btnSaveTemplate').on('click', function() {
        saveTemplate(function() {
            hasUnsavedChanges = false;
            $('#unsavedBadge').hide();
        });
    });

    $('#btnFullPreview').on('click', function() {
        if (hasUnsavedChanges) {
            if (!confirm('You have unsaved changes that won\'t appear in the Full Email Preview.\n\nSave the template first, then open the preview — or click OK to open the preview with the last saved state.')) {
                return;
            }
        }
        var month   = $('#digestMonthPicker').val() || '<?php echo date('Y-m', strtotime('first day of last month')); ?>';
        var groupId = $('#previewGroupFilter').val();
        var url = 'index.php?action=previewMonthlyDigest&month=' + encodeURIComponent(month);
        if (groupId) url += '&group_id=' + encodeURIComponent(groupId);
        window.open(url, '_blank');
    });

    // ── Schedule — timezone dropdown + live summary ───────────────────
    var _browserTz = 'UTC';
    try { _browserTz = Intl.DateTimeFormat().resolvedOptions().timeZone; } catch(e) {}

    // If no timezone was ever saved, pre-select the browser's timezone
    if (!$('#digestTimezone').val()) {
        $('#digestTimezone').val(_browserTz);
    }

    function getUtcOffsetLabel(tz) {
        try {
            var s = new Date().toLocaleString('en-US', { timeZone: tz, timeZoneName: 'longOffset' });
            var m = s.match(/GMT([+-]\d+:\d+|[+-]\d+|Z?)/);
            return m ? 'UTC' + m[1].replace(':00','').replace('Z','Z') : '';
        } catch(e) { return ''; }
    }

    function updateSchedUI() {
        var tz      = $('#digestTimezone').val() || _browserTz;
        var time    = $('#digestSendTime').val() || '08:00';
        var dayVal  = $('#digestSchedDay').val();
        var offset  = getUtcOffsetLabel(tz);

        // Ordinal for display
        var dayNum  = parseInt(dayVal);
        var dayText = isNaN(dayNum) ? 'the last day'
            : dayNum + (dayNum===1?'st':dayNum===2?'nd':dayNum===3?'rd':'th') + ' of every month';

        // Format time as 12h
        var tp = time.split(':');
        var h = parseInt(tp[0]), m = tp[1] || '00';
        var ampm = h >= 12 ? 'PM' : 'AM';
        var h12  = h % 12 || 12;
        var timeLabel = h12 + ':' + m + ' ' + ampm;

        var summaryHtml = 'Sends on <strong>' + dayText + '</strong> at <strong>' + timeLabel + '</strong>'
            + ' · <strong>' + escHtml(tz) + '</strong>'
            + (offset ? ' <span style="color:#0069AA;">(' + offset + ')</span>' : '');

        $('#schedSummaryText').html(summaryHtml);

        // Update header pill with current time in selected timezone
        var now     = new Date();
        var nowTime = now.toLocaleTimeString('en-US', { timeZone: tz, hour: '2-digit', minute: '2-digit' });
        var nowDate = now.toLocaleDateString('en-US', { timeZone: tz, weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
        $('#schedTzPill').html('<i class="bi bi-clock me-1"></i>' + escHtml(tz) + ' &bull; ' + nowDate + ', ' + nowTime);
    }

    updateSchedUI();
    $('#digestTimezone, #digestSendTime').on('change input', updateSchedUI);
    $('#digestSchedDay').on('change', updateSchedUI);

    // ── Schedule — Select2 on pickers ────────────────────────────────
    $('#digestSchedDay').select2({
        minimumResultsForSearch: Infinity,
        width: '200px',
        dropdownAutoWidth: false
    });
    $('#digestTimezone').select2({
        width: '340px',
        placeholder: 'Select timezone…',
    });
    // Re-run summary after Select2 changes (Select2 fires 'change' on the original select)

    // ── Schedule Settings ─────────────────────────────────────────────
    $('#btnSaveDigestSettings').on('click', function() {
        $.post('index.php?action=saveDigestSettings', {
            digest_schedule_day: $('#digestSchedDay').val(),
            digest_send_time:    $('#digestSendTime').val(),
            digest_timezone:     $('#digestTimezone').val(),
        }).done(function(res) {
            if (res.success) {
                $('#settingsSaveMsg').show();
                setTimeout(function() { $('#settingsSaveMsg').hide(); }, 2500);
            }
        });
    });

    // ── Send / Preview ────────────────────────────────────────────────
    var _dryGroups = [];   // cached per modal open

    function updateDigestSelection() {
        var checkedCount = 0, newsCount = 0, recipientCount = 0;
        $('#digestGroupList .digest-group-check:checked').each(function() {
            var $card = $(this).closest('.digest-group-card');
            checkedCount++;
            newsCount      += parseInt($card.data('news-count'))      || 0;
            recipientCount += parseInt($card.data('recipient-count')) || 0;
        });

        // Rebuild hidden group id inputs
        $('#digestGroupInputs').empty();
        $('#digestGroupList .digest-group-check:checked').each(function() {
            $('<input>').attr({ type: 'hidden', name: 'selected_groups[]', value: $(this).val() })
                        .appendTo('#digestGroupInputs');
        });

        if (checkedCount > 0) {
            $('#digestSelectionSummary').html(
                '<i class="bi bi-check-circle-fill me-1" style="color:#1742f5;"></i>' +
                '<strong>' + checkedCount + '</strong> group(s) selected &mdash; ' +
                '<strong>' + newsCount + '</strong> news item(s) &mdash; ' +
                '<strong>' + recipientCount + '</strong> recipient(s)'
            );
            $('#digestSendBtnLabel').text('Send to ' + checkedCount + ' Group' + (checkedCount > 1 ? 's' : ''));
            $('#digestSendBtn').prop('disabled', false);
            $('#digestSendSummaryFooter').html(
                '<i class="bi bi-info-circle me-1"></i>' +
                newsCount + ' item(s) · ' + recipientCount + ' recipient(s)'
            ).show();
        } else {
            $('#digestSelectionSummary').html('<span class="text-muted">No groups selected</span>');
            $('#digestSendBtnLabel').text('Send Now');
            $('#digestSendBtn').prop('disabled', true);
            $('#digestSendSummaryFooter').hide();
        }
    }

    function openDigestModal() {
        var month = $('#digestMonthPicker').val();
        if (!month) { alert('Please select a month.'); return; }
        var parts = month.split('-');
        var label = new Date(parseInt(parts[0]), parseInt(parts[1])-1, 1)
                        .toLocaleString('default', { month:'long', year:'numeric' });
        $('#digestMonthLabel').text(label);
        $('#digestSendMonth').val(month);
        $('#digestRecipientsLoading').show();
        $('#digestRecipientsContent').hide();
        $('#digestRecipientsError').hide();
        $('#digestAlreadySentWarn').hide();
        $('#digestGroupList').empty();
        $('#digestGroupInputs').empty();
        $('#digestSendSummaryFooter').hide();
        $('#digestSendBtn').prop('disabled', true);
        $('#digestSendBtnLabel').text('Send Now');
        new bootstrap.Modal(document.getElementById('digestConfirmModal')).show();

        $.getJSON('index.php?action=dryRunDigest&month=' + encodeURIComponent(month))
            .done(function(dry) {
                $('#digestRecipientsLoading').hide();
                if (!dry || !dry.groups || !dry.groups.length) {
                    $('#digestRecipientsError').text('No email groups subscribed to Monthly Digest.').show(); return;
                }

                _dryGroups = dry.groups;

                if (dry.already_sent) { $('#digestAlreadySentWarn').show(); }

                var activeGroups  = dry.groups.filter(function(g) { return g.news_count > 0 && g.emails.length > 0; });
                var skippedGroups = dry.groups.filter(function(g) { return g.news_count === 0 || g.emails.length === 0; });

                if (activeGroups.length === 0) {
                    $('#digestGroupList').html(
                        '<div class="alert alert-warning py-2 mb-0"><i class="bi bi-inbox me-2"></i>' +
                        'No groups have news items assigned for ' + escHtml(dry.month) + '. Nothing to send.</div>'
                    );
                    $('#digestRecipientsContent').show();
                    return;
                }

                // Active groups — with checkboxes
                activeGroups.forEach(function(g) {
                    var id = 'dgChk_' + g.group_id;
                    var emailBadges = g.emails.map(function(e) {
                        return '<span class="badge bg-light text-dark border me-1 mb-1" style="font-size:11px;font-weight:400;">' + escHtml(e) + '</span>';
                    }).join('');
                    var newsList = g.news_titles.map(function(t) {
                        return '<li class="small text-muted" style="margin-bottom:2px;">' + escHtml(t) + '</li>';
                    }).join('');

                    var $card = $('<div>')
                        .addClass('digest-group-card border rounded-2 p-3')
                        .attr({
                            'data-group-id':       g.group_id,
                            'data-news-count':      g.news_count,
                            'data-recipient-count': g.emails.length
                        })
                        .css({ borderColor: '#d0e6f5', background: '#f8fbff', cursor: 'pointer' });

                    $card.html(
                        '<div class="d-flex align-items-start gap-3">' +
                            '<input type="checkbox" class="form-check-input digest-group-check mt-1 flex-shrink-0"' +
                            '       id="' + id + '" value="' + g.group_id + '" checked' +
                            '       style="width:16px;height:16px;cursor:pointer;accent-color:#1742f5;">' +
                            '<div class="flex-grow-1" style="min-width:0;">' +
                                '<label for="' + id + '" class="fw-semibold mb-1 d-flex align-items-center gap-2" style="cursor:pointer;font-size:14px;">' +
                                    escHtml(g.group_name) +
                                    '<span class="badge ms-1" style="background:#1742f5;font-size:11px;">' + g.news_count + ' news</span>' +
                                    '<span class="badge bg-primary" style="font-size:11px;">' + g.emails.length + ' recipient(s)</span>' +
                                '</label>' +
                                '<ul class="mb-2 ps-3" style="margin:0;">' + newsList + '</ul>' +
                                '<div>' + (emailBadges || '<span class="text-muted small">No emails configured</span>') + '</div>' +
                            '</div>' +
                        '</div>'
                    );

                    // Clicking the card (not just the checkbox) toggles the check
                    $card.on('click', function(e) {
                        if (!$(e.target).is('input[type="checkbox"]')) {
                            var $cb = $card.find('.digest-group-check');
                            $cb.prop('checked', !$cb.prop('checked'));
                        }
                        updateCheckedStyle($card);
                        updateDigestSelection();
                    });
                    $card.find('.digest-group-check').on('change', function() {
                        updateCheckedStyle($card);
                        updateDigestSelection();
                    });

                    $('#digestGroupList').append($card);
                    updateCheckedStyle($card);
                });

                // Skipped groups — disabled / greyed out
                if (skippedGroups.length) {
                    skippedGroups.forEach(function(g) {
                        var reason = g.emails.length === 0 ? 'No recipients configured' : 'No news assigned for this month';
                        var $card = $('<div>')
                            .addClass('digest-group-card border rounded-2 p-3')
                            .css({ background: '#f8f9fa', opacity: '0.55', cursor: 'not-allowed' });
                        $card.html(
                            '<div class="d-flex align-items-center gap-3">' +
                                '<input type="checkbox" class="form-check-input flex-shrink-0" disabled' +
                                '       style="width:16px;height:16px;">' +
                                '<div>' +
                                    '<span class="fw-semibold text-muted" style="font-size:14px;">' + escHtml(g.group_name) + '</span>' +
                                    '<span class="text-muted small ms-2"><i class="bi bi-slash-circle me-1"></i>' + reason + '</span>' +
                                '</div>' +
                            '</div>'
                        );
                        $('#digestGroupList').append($card);
                    });
                }

                $('#digestRecipientsContent').show();
                updateDigestSelection();
            })
            .fail(function() {
                $('#digestRecipientsLoading').hide();
                $('#digestRecipientsError').text('Failed to load digest preview. Please try again.').show();
            });
    }

    function updateCheckedStyle($card) {
        var checked = $card.find('.digest-group-check').is(':checked');
        if (checked) {
            $card.css({ borderColor: '#1742f5', background: '#f0f3ff' }).css('border-width', '2px');
        } else {
            $card.css({ borderColor: '#d0e6f5', background: '#f8fbff' }).css('border-width', '1px');
        }
    }

    $('#digestSelectAll').on('click', function(e) {
        e.preventDefault();
        $('#digestGroupList .digest-group-check:not(:disabled)').prop('checked', true);
        $('#digestGroupList .digest-group-card').each(function() { updateCheckedStyle($(this)); });
        updateDigestSelection();
    });
    $('#digestDeselectAll').on('click', function(e) {
        e.preventDefault();
        $('#digestGroupList .digest-group-check:not(:disabled)').prop('checked', false);
        $('#digestGroupList .digest-group-card').each(function() { updateCheckedStyle($(this)); });
        updateDigestSelection();
    });
    $('#btnSendDigest, #btnHeaderSend').on('click', openDigestModal);
    $('#btnPreviewDigest').on('click', function() {
        var month   = $('#digestMonthPicker').val();
        var groupId = $('#previewGroupFilter').val();
        if (!month) { alert('Please select a month.'); return; }
        var url = 'index.php?action=previewMonthlyDigest&month=' + encodeURIComponent(month);
        if (groupId) url += '&group_id=' + encodeURIComponent(groupId);
        window.open(url, '_blank');
    });

    // ── Quick Links CRUD ──────────────────────────────────────────────
    $('#qlAddModal').on('show.bs.modal', function() {
        $('#qlAddError').hide().text('');
        $('#qlAddTitle, #qlAddUrl').removeClass('is-invalid');
    });

    $('#btnQlAddSave').on('click', function() {
        var title = $('#qlAddTitle').val().trim();
        var url   = $('#qlAddUrl').val().trim();

        // Reset previous validation state
        $('#qlAddError').hide().text('');
        $('#qlAddTitle, #qlAddUrl').removeClass('is-invalid');

        var missing = [];
        if (!title) { $('#qlAddTitle').addClass('is-invalid'); missing.push('Title'); }
        if (!url)   { $('#qlAddUrl').addClass('is-invalid');   missing.push('URL'); }
        if (missing.length) {
            $('#qlAddError').text(missing.join(' and ') + (missing.length > 1 ? ' are' : ' is') + ' required.').show();
            return;
        }

        var data = {
            title: title, description: $('#qlAddDesc').val().trim(),
            cta_text: $('#qlAddCta').val().trim() || 'Learn More',
            url: url, col_side: $('#qlAddColSide').val(), sort_order: 999
        };
        $.post('index.php?action=addDigestQuickLink', data)
         .done(function(res) {
             if (res.success) { location.reload(); }
             else { $('#qlAddError').text('Failed to add link. Please try again.').show(); }
         })
         .fail(function() { $('#qlAddError').text('Network error. Please try again.').show(); });
    });

    $(document).on('click', '.btn-ql-edit', function() {
        var b = $(this);
        $('#qlEditUuid').val(b.data('uuid'));
        $('#qlEditTitle').val(b.data('title'));
        $('#qlEditDesc').val(b.data('description'));
        $('#qlEditCta').val(b.data('cta'));
        $('#qlEditUrl').val(b.data('url'));
        $('#qlEditStatus').val(b.data('status'));
        new bootstrap.Modal(document.getElementById('qlEditModal')).show();
    });

    $('#btnQlEditSave').on('click', function() {
        var uuid = $('#qlEditUuid').val();
        var colSide = $('[data-uuid="' + uuid + '"]').closest('#ql-col-right').length ? 'right' : 'left';
        var sortOrder = $('[data-uuid="' + uuid + '"]').first().index();
        var data = {
            uuid: uuid, title: $('#qlEditTitle').val().trim(), description: $('#qlEditDesc').val().trim(),
            cta_text: $('#qlEditCta').val().trim() || 'Learn More',
            url: $('#qlEditUrl').val().trim(), col_side: colSide, sort_order: sortOrder,
            status: $('#qlEditStatus').val()
        };
        if (!data.title || !data.url) { alert('Title and URL are required.'); return; }
        $.post('index.php?action=updateDigestQuickLink', data)
         .done(function(res) { if (res.success) location.reload(); else alert('Failed to save.'); });
    });

    $(document).on('click', '.btn-ql-delete', function() {
        var b = $(this);
        $('#qlDeleteTitle').text(b.data('title'));
        $('#btnQlDeleteConfirm').data('uuid', b.data('uuid'));
        new bootstrap.Modal(document.getElementById('qlDeleteModal')).show();
    });

    $('#btnQlDeleteConfirm').on('click', function() {
        $.post('index.php?action=deleteDigestQuickLink', { uuid: $(this).data('uuid') })
         .done(function(res) { if (res.success) location.reload(); else alert('Failed to delete.'); });
    });

});
</script>
