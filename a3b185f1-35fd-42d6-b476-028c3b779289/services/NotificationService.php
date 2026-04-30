<?php
require_once __DIR__ . '/../models/EmailGroup.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class NotificationService {
    private $db;
    private $emailGroupModel;

    /** Default template values — overridden by app_settings rows when present. */
    private const TEMPLATE_DEFAULTS = [
        'digest_title'            => 'DPS Services Hub Update',
        'digest_intro'            => 'Here\'s your monthly roundup of the latest News &amp; Announcements from the DPS Services Hub.',
        'digest_featured_heading' => 'Featured Updates',
        'digest_ql_heading'       => 'Quick Links &amp; Resources',
        'digest_footer_text'      => 'Thank you for being part of the DPS Services Hub community!',
        'digest_banner_filename'  => 'banner_monthly-digest.png',
    ];

    public function __construct($db) {
        $this->db = $db;
        $this->emailGroupModel = new EmailGroup($db);
    }

    /** Load template settings from app_settings, merged with defaults. */
    private function loadTemplateSettings(): array {
        $settings = self::TEMPLATE_DEFAULTS;
        $result = $this->db->query(
            "SELECT setting_key, setting_value FROM app_settings
             WHERE setting_key IN ('digest_title','digest_intro','digest_featured_heading','digest_ql_heading','digest_footer_text','digest_banner_filename')"
        );
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                if ($row['setting_value'] !== null && $row['setting_value'] !== '') {
                    $settings[$row['setting_key']] = $row['setting_value'];
                }
            }
        }
        return $settings;
    }

    public function sendUpdateNotification($updateType, $updateDetails, $selectedGroupIds) {
        if (empty($selectedGroupIds)) {
            return false;
        }

        $emails = $this->emailGroupModel->getEmailsByGroupIds($selectedGroupIds);

        if (empty($emails)) {
            return false;
        }

        $subject = 'DPS Services Hub | New Update';
        $body    = $this->getEmailBody($updateType, $updateDetails);

        // Use the same banner as the monthly digest for visual consistency
        $tmpl       = $this->loadTemplateSettings();
        $bannerFile = __DIR__ . '/../../images/' . $tmpl['digest_banner_filename'];

        $result = $this->sendEmail($emails, $subject, $body, $bannerFile, 'digest-banner');

        if (!$result) {
            error_log("NotificationService: Email sending failed for update type: $updateType");
        }

        return $result;
    }

    private function getEmailBody($updateType, $updateDetails) {
        // ── Colour palette (matches digest + public site) ──────────────
        $blue       = '#0069AA';
        $teal       = '#05666D';
        $black      = '#1a1a1a';
        $muted      = '#555f6b';
        $lightBlue  = '#EBF5FB';
        $pageBg     = '#f4f4f4';
        $borderLine = '#d0e6f5';
        $font       = "'Figtree', Arial, sans-serif";
        $year       = date('Y');

        $contentTitle = !empty($updateDetails['title'])
            ? htmlspecialchars($updateDetails['title'], ENT_QUOTES, 'UTF-8')
            : 'Services Hub Update';

        $description = !empty($updateDetails['description'])
            ? mb_convert_encoding($updateDetails['description'], 'UTF-8', 'UTF-8')
            : '';

        $itemUrl = htmlspecialchars($this->getItemUrl($updateType, $updateDetails), ENT_QUOTES, 'UTF-8');

        $pubDate = !empty($updateDetails['date'])
            ? strtoupper(date('F j, Y', strtotime($updateDetails['date'])))
            : strtoupper(date('F j, Y'));

        $productTag = !empty($updateDetails['product'])
            ? '<tr><td style="padding:0 0 12px 0;font-size:0;line-height:0;">'
              . '<table cellpadding="0" cellspacing="0" border="0"><tr>'
              . '<td bgcolor="#1742f5" style="background-color:#1742f5;padding:4px 11px;">'
              . '<span style="color:#ffffff;font-family:Arial,sans-serif;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.7px;white-space:nowrap;line-height:1;">'
              . htmlspecialchars($updateDetails['product'], ENT_QUOTES, 'UTF-8')
              . '</span></td></tr></table>'
              . '</td></tr>'
            : '';

        $dateRow = "
                            <tr>
                              <td style=\"padding:0 0 7px 0;\">
                                <span style=\"font-family:{$font};font-size:11px;font-weight:600;
                                              color:{$muted};letter-spacing:0.8px;\">{$pubDate}</span>
                              </td>
                            </tr>";

        $descRow = !empty($description) ? "
                            <tr>
                              <td style=\"padding:0 0 12px 0;\">
                                <div style=\"font-family:{$font};font-size:13px;color:{$black};
                                            line-height:1.7;\">{$description}</div>
                              </td>
                            </tr>" : '';

        return "
<!DOCTYPE html>
<html lang=\"en\">
<head>
  <meta charset=\"UTF-8\">
  <meta name=\"viewport\" content=\"width=device-width,initial-scale=1\">
  <title>DPS Services Hub Update</title>
</head>
<body style=\"margin:0;padding:0;background-color:{$pageBg};font-family:{$font};\">

  <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color:{$pageBg};\">
    <tr>
      <td align=\"center\" style=\"padding:28px 10px 36px;\">

        <!-- ═══════════════ WRAPPER 600px ═══════════════ -->
        <table width=\"600\" cellpadding=\"0\" cellspacing=\"0\"
               style=\"background:#ffffff;border-radius:8px;overflow:hidden;
                      border:1px solid {$borderLine};\">

          <!-- BANNER -->
          <tr>
            <td style=\"padding:0;line-height:0;font-size:0;\">
              <img src=\"cid:digest-banner\" alt=\"DPS Services Hub\"
                   width=\"600\" style=\"width:100%;max-width:600px;height:auto;display:block;\">
            </td>
          </tr>

          <!-- TITLE BAR -->
          <tr>
            <td align=\"center\" style=\"padding:32px 40px 8px;\">
              <h1 style=\"margin:0;font-family:{$font};font-size:28px;font-weight:800;
                         color:{$blue};line-height:1.2;\">DPS Services Hub Update</h1>
            </td>
          </tr>

          <!-- INTRO -->
          <tr>
            <td align=\"center\" style=\"padding:8px 50px 28px;\">
              <p style=\"margin:0;font-family:{$font};font-size:13px;font-weight:400;
                        color:{$muted};line-height:1.75;\">
                A new update has been published in the Services Hub. Click the heading below to check it out!
              </p>
            </td>
          </tr>

          <!-- CONTENT AREA -->
          <tr>
            <td style=\"padding:0 32px 8px 32px;\">

              <!-- Section heading -->
              <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
                <tr>
                  <td style=\"padding:0 0 10px 0;\">
                    <p style=\"margin:0;font-family:{$font};font-size:16px;font-weight:700;color:{$black};\">What's New</p>
                  </td>
                </tr>
                <tr>
                  <td style=\"border-top:2px solid {$blue};font-size:0;line-height:0;padding:0 0 16px 0;\">&nbsp;</td>
                </tr>
              </table>

              <!-- News card -->
              <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"margin-bottom:8px;\">
                <tr>
                  <td style=\"padding:0 0 14px 0;\">
                    <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\"
                           style=\"background-color:#ffffff;
                                  border-top:1px solid {$borderLine};
                                  border-right:1px solid {$borderLine};
                                  border-bottom:1px solid {$borderLine};
                                  border-left:4px solid {$blue};
                                  border-radius:5px;\">
                      <tr>
                        <td style=\"padding:20px 22px 20px 22px;\">
                          <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
                            {$productTag}
                            {$dateRow}
                            <tr>
                              <td style=\"padding:0 0 9px 0;\">
                                <a href=\"{$itemUrl}\"
                                   style=\"font-family:{$font};font-size:14.5px;font-weight:700;
                                          color:{$blue};text-decoration:none;line-height:1.4;\">{$contentTitle}</a>
                              </td>
                            </tr>
                            {$descRow}
                            <tr>
                              <td>
                                <a href=\"{$itemUrl}\"
                                   style=\"font-family:{$font};font-size:13px;font-weight:700;
                                          color:{$teal};text-decoration:none;\">Read more &rarr;</a>
                              </td>
                            </tr>
                          </table>
                        </td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>

            </td>
          </tr>

          <!-- THANK YOU BLOCK -->
          <tr>
            <td style=\"padding:10px 32px 32px;\">
              <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
                <tr>
                  <td align=\"center\"
                      style=\"background-color:{$lightBlue};border-radius:6px;
                             padding:30px 40px;text-align:center;\">
                    <p style=\"margin:0;font-family:{$font};font-size:14px;font-weight:600;
                               color:{$blue};line-height:1.7;\">
                      Thank you for being part of the DPS Services Hub community!
                    </p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- FOOTER -->
          <tr>
            <td style=\"background-color:#f0f4f8;padding:22px 32px 20px;
                       border-top:2px solid {$borderLine};\">
              <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
                <tr>
                  <td valign=\"top\" style=\"color:{$muted};font-family:{$font};font-size:12.5px;line-height:1.6;\">
                    Best regards,<br>
                    <strong style=\"color:{$black};\">The DPS Services Hub Team</strong>
                  </td>
                  <td valign=\"top\" align=\"right\"
                      style=\"color:#9aa5b1;font-family:{$font};font-size:11px;line-height:1.6;\">
                    &copy; {$year} Deltek, Inc.<br>DPS Services Hub
                  </td>
                </tr>
              </table>
              <p style=\"margin:14px 0 0;font-family:{$font};font-size:11px;color:#9aa5b1;line-height:1.5;\">
                You are receiving this email because your group is subscribed to DPS Services Hub updates.
                Contact your administrator to update your subscription preferences.
              </p>
            </td>
          </tr>

        </table>
        <!-- /WRAPPER -->

      </td>
    </tr>
  </table>

</body>
</html>";
    }

    private function getItemUrl($updateType, $updateDetails) {
        $rootUrl = rtrim($_ENV['APP_URL'] ?? 'https://services-hub.deltek.com/dps-service-hub', '/') . '/';
        $indexUrl = $rootUrl . 'index.php';

        // News cards with a UUID → direct link to the news-hub detail page
        if ($updateType === 'news' && !empty($updateDetails['uuid'])) {
            return $rootUrl . 'news-hub.php?id=' . rawurlencode($updateDetails['uuid']);
        }

        // Explicit link provided (e.g. for packages, services, etc.)
        if (!empty($updateDetails['link'])) {
            if (strpos($updateDetails['link'], 'http') === 0) {
                return $updateDetails['link'];
            }
            return $rootUrl . ltrim($updateDetails['link'], '/');
        }

        // Fallback anchors
        switch ($updateType) {
            case 'news':       return $indexUrl . '#news-and-announcements';
            case 'services':   return $indexUrl . '#services-catalog';
            case 'references': return $indexUrl . '#explore-more';
            default:           return $indexUrl;
        }
    }

    private function getSectionName($updateType) {
        switch ($updateType) {
            case 'banner':
                return 'Banner Section';
            case 'news':
                return 'News and Announcements';
            case 'services':
                return 'Services Catalog';
            case 'references':
                return 'Explore More';
            case 'packages':
                return 'Packages';
            default:
                return 'Homepage';
        }
    }

    // ----------------------------------------------------------------
    // Monthly Digest
    // ----------------------------------------------------------------

    /**
     * Build and send the monthly digest email.
     *
     * @param  array  $newsItems   Rows from Card::getNewsForMonth()
     * @param  int    $year
     * @param  int    $month
     * @param  int    $sentByUserId  0 for cron
     * @return array  ['success' => bool, 'recipients' => int, 'news_count' => int, 'message' => string]
     */
    /** Check if a successful digest was already sent for a given YYYY-MM. */
    public function wasAlreadySent(string $digestMonth): bool {
        $stmt = $this->db->prepare(
            "SELECT id FROM digest_log WHERE digest_month = ? AND status IN ('sent','partial') LIMIT 1"
        );
        if (!$stmt) return false;
        $stmt->bind_param('s', $digestMonth);
        $stmt->execute();
        return (bool)$stmt->get_result()->fetch_assoc();
    }

    /**
     * Dry-run: return per-group breakdown of what WOULD be sent without sending.
     * Used by the admin "Test Dry Run" button.
     */
    public function dryRunDigest(object $cardModel, int $newsId, int $year, int $month): array {
        $digestMonth = sprintf('%04d-%02d', $year, $month);
        $monthLabel  = date('F Y', mktime(0, 0, 0, $month, 1, $year));
        $alreadySent = $this->wasAlreadySent($digestMonth);
        $groups      = $this->emailGroupModel->getDigestGroups();

        $groupBreakdown  = [];
        $totalNews       = 0;
        $totalRecipients = 0;

        foreach ($groups as $group) {
            $groupEmails = array_values(array_filter(
                array_map('trim', preg_split('/[\s,;]+/', $group['email_addresses'] ?? '')),
                fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
            ));

            $newsItems = $cardModel->getNewsForMonth($newsId, $year, $month, $group['id']);

            $groupBreakdown[] = [
                'group_id'    => $group['id'],
                'group_name'  => $group['group_name'],
                'emails'      => $groupEmails,
                'news_count'  => count($newsItems),
                'news_titles' => array_column($newsItems, 'card_title'),
            ];

            $totalNews       += count($newsItems);
            $totalRecipients += count($groupEmails);
        }

        return [
            'month'           => $monthLabel,
            'digest_month'    => $digestMonth,
            'already_sent'    => $alreadySent,
            'news_count'      => $totalNews,
            'recipient_count' => $totalRecipients,
            'groups'          => $groupBreakdown,
        ];
    }

    /**
     * Send the monthly digest — one email per resource group containing only
     * the news items assigned to that group (cards.email_group_id = group.id).
     *
     * @param array $selectedGroupIds  Optional: only send to these group IDs. Empty = send to all.
     */
    public function sendMonthlyDigest(object $cardModel, int $newsId, int $year, int $month, int $sentByUserId = 0, array $quickLinks = [], array $selectedGroupIds = []): array {
        $digestMonth = sprintf('%04d-%02d', $year, $month);
        $monthLabel  = date('F Y', mktime(0, 0, 0, $month, 1, $year));

        $allGroups = $this->emailGroupModel->getDigestGroups();

        if (empty($allGroups)) {
            $this->logDigest($digestMonth, $sentByUserId, 'failed', 'No digest subscriber groups found');
            return ['success' => false, 'recipients' => 0, 'news_count' => 0, 'message' => 'No digest subscriber groups configured.'];
        }

        // Filter to selected groups when a subset is specified
        $groups = !empty($selectedGroupIds)
            ? array_values(array_filter($allGroups, fn($g) => in_array((int)$g['id'], array_map('intval', $selectedGroupIds))))
            : $allGroups;

        if (empty($groups)) {
            return ['success' => false, 'recipients' => 0, 'news_count' => 0, 'message' => 'None of the selected groups are active digest subscribers.'];
        }

        $tmpl       = $this->loadTemplateSettings();
        $subject    = 'DPS Services Hub | Monthly Digest - ' . $monthLabel;
        $bannerFile = __DIR__ . '/../../images/' . $tmpl['digest_banner_filename'];

        $totalRecipients = 0;
        $totalNews       = 0;
        $anySuccess      = false;
        $anyFailed       = false;
        $skippedGroups   = 0;
        $groupsSent      = [];

        foreach ($groups as $group) {
            $groupEmails = array_values(array_filter(
                array_map('trim', preg_split('/[\s,;]+/', $group['email_addresses'] ?? '')),
                fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL)
            ));

            if (empty($groupEmails)) {
                continue;
            }

            $newsItems = $cardModel->getNewsForMonth($newsId, $year, $month, $group['id']);

            if (empty($newsItems)) {
                // No specific news assigned to this group — fall back to all active news for the month
                $newsItems = $cardModel->getNewsForMonth($newsId, $year, $month);
                if (empty($newsItems)) {
                    $skippedGroups++;
                    continue;
                }
            }

            $body   = $this->buildDigestEmailBody($newsItems, $monthLabel, 'cid:digest-banner', false, $quickLinks, $tmpl);
            $result = $this->sendEmail($groupEmails, $subject, $body, $bannerFile, 'digest-banner');

            if ($result) {
                $anySuccess       = true;
                $totalRecipients += count($groupEmails);
                $totalNews       += count($newsItems);
                $groupsSent[]     = [
                    'name'        => $group['group_name'],
                    'emails'      => $groupEmails,
                    'news_titles' => array_column($newsItems, 'card_title'),
                ];
            } else {
                $anyFailed = true;
            }
        }

        $status = ($anySuccess && $anyFailed) ? 'partial' : ($anySuccess ? 'sent' : 'failed');
        $notes  = $anyFailed ? 'One or more groups failed to send — check error log' : null;
        $this->logDigest($digestMonth, $sentByUserId, $status, $notes, $groupsSent);

        if (!$anySuccess) {
            $msg = (!$anyFailed && $skippedGroups > 0)
                ? 'No groups had news items assigned to them for ' . $monthLabel . '.'
                : 'Failed to send monthly digest. Check error logs.';
            return ['success' => false, 'recipients' => 0, 'news_count' => $totalNews, 'message' => $msg];
        }

        return [
            'success'    => true,
            'recipients' => $totalRecipients,
            'news_count' => $totalNews,
            'message'    => 'Monthly digest sent to ' . $totalRecipients . ' recipient(s) across ' . count($groups) . ' group(s).',
        ];
    }

    /**
     * Render a preview-only HTML string (no email sent).
     * Embeds banner as a base64 data URI so it renders in the browser,
     * and adds favicon + Figtree font import for a polished preview.
     */
    public function previewMonthlyDigest(array $newsItems, int $year, int $month, array $quickLinks = []): string {
        $monthLabel = date('F Y', mktime(0, 0, 0, $month, 1, $year));
        $tmpl       = $this->loadTemplateSettings();
        $bannerPath = __DIR__ . '/../../images/' . $tmpl['digest_banner_filename'];
        $bannerSrc  = '';
        if (file_exists($bannerPath)) {
            $ext       = strtolower(pathinfo($bannerPath, PATHINFO_EXTENSION));
            $mime      = $ext === 'jpg' || $ext === 'jpeg' ? 'image/jpeg' : 'image/png';
            $bannerSrc = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($bannerPath));
        }
        return $this->buildDigestEmailBody($newsItems, $monthLabel, $bannerSrc, true, $quickLinks, $tmpl);
    }

    /**
     * @param bool  $isPreview   When true, adds favicon + Google Fonts to <head> for browser rendering.
     * @param array $quickLinks  Rows from digest_quick_links table; falls back to hardcoded defaults if empty.
     */
    private function buildDigestEmailBody(array $newsItems, string $monthLabel, string $bannerSrc = 'cid:digest-banner', bool $isPreview = false, array $quickLinks = [], array $tmpl = []): string {
        $tmpl = array_merge(self::TEMPLATE_DEFAULTS, $tmpl);

        // ── Colour palette (matches src/style.css of the public site) ──
        $blue       = '#0069AA';   // .top-menu / primary
        $teal       = '#05666D';   // a { color } / links
        $black      = '#1a1a1a';   // near-black body text
        $muted      = '#555f6b';   // secondary text
        $lightBlue  = '#EBF5FB';   // card backgrounds
        $pageBg     = '#f4f4f4';   // body background (same as index.php #news section)
        $borderLine = '#d0e6f5';   // subtle inner borders
        $font       = "'Figtree', Arial, sans-serif";

        $baseUrl      = rtrim($_ENV['APP_URL'] ?? 'https://services-hub.deltek.com/dps-service-hub', '/') . '/';
        $newsSection  = $baseUrl . 'index.php#news-and-announcements';
        $logoBase     = $baseUrl . 'logos/';
        $editionLabel = $monthLabel . ' Edition';
        $year         = date('Y');

        // ── <head> extras (preview only) ──────────────────────────────
        $headExtras = $isPreview
            ? "\n  <link rel=\"shortcut icon\" href=\"https://www.deltek.com/favicon.ico\">"
            . "\n  <link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">"
            . "\n  <link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>"
            . "\n  <link href=\"https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700;800;900&display=swap\" rel=\"stylesheet\">"
            : '';

        // ── News item cards ───────────────────────────────────────────
        $itemsHtml = '';
        foreach ($newsItems as $item) {
            $titleEsc    = htmlspecialchars($item['card_title'] ?? '', ENT_QUOTES, 'UTF-8');
            // card_description may contain HTML (from Quill); keep it as-is but ensure
            // it's treated as UTF-8 so multibyte characters (em dash, smart quotes, etc.)
            // don't get corrupted by the mailer's transfer encoding.
            $description = mb_convert_encoding($item['card_description'] ?? '', 'UTF-8', 'UTF-8');

            // Prefer standalone news-hub page (card_uuid), then card_link, then section anchor
            if (!empty($item['card_uuid'])) {
                $itemLink = htmlspecialchars($baseUrl . 'news-hub.php?id=' . $item['card_uuid'], ENT_QUOTES);
            } elseif (!empty($item['card_link']) && filter_var($item['card_link'], FILTER_VALIDATE_URL)) {
                $itemLink = htmlspecialchars($item['card_link'], ENT_QUOTES);
            } else {
                $itemLink = $newsSection;
            }

            $pubDate = !empty($item['card_added'])
                ? strtoupper(date('F j, Y', strtotime($item['card_added'])))
                : '';

            $dateRow = $pubDate
                ? "<tr><td style=\"padding:0 0 7px 0;\">
                       <span style=\"font-family:{$font};font-size:11px;font-weight:600;
                                     color:{$muted};letter-spacing:0.8px;\">{$pubDate}</span>
                     </td></tr>"
                : '';

            $productTagDigest = !empty($item['product_name'])
                ? '<tr><td style="padding:0 0 12px 0;font-size:0;line-height:0;">'
                  . '<table cellpadding="0" cellspacing="0" border="0"><tr>'
                  . '<td bgcolor="#1742f5" style="background-color:#1742f5;padding:4px 11px;">'
                  . '<span style="color:#ffffff;font-family:Arial,sans-serif;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.7px;white-space:nowrap;line-height:1;">'
                  . htmlspecialchars($item['product_name'], ENT_QUOTES, 'UTF-8')
                  . '</span></td></tr></table>'
                  . '</td></tr>'
                : '';

            $itemsHtml .= "
            <!-- news card -->
            <tr>
              <td style=\"padding:0 0 14px 0;\">
                <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\"
                       style=\"background-color:{$lightBlue};
                              border-left:4px solid {$blue};
                              border-radius:5px;\">
                  <tr>
                    <td style=\"padding:20px 22px 20px 22px;\">
                      <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
                        {$productTagDigest}
                        {$dateRow}
                        <tr>
                          <td style=\"padding:0 0 9px 0;\">
                            <a href=\"{$itemLink}\"
                               style=\"font-family:{$font};font-size:14.5px;font-weight:700;
                                      color:{$blue};text-decoration:none;line-height:1.4;\">{$titleEsc}</a>
                          </td>
                        </tr>
                        <tr>
                          <td style=\"padding:0 0 12px 0;\">
                            <div style=\"font-family:{$font};font-size:13px;color:{$black};
                                        line-height:1.7;\">{$description}</div>
                          </td>
                        </tr>
                        <tr>
                          <td>
                            <a href=\"{$itemLink}\"
                               style=\"font-family:{$font};font-size:13px;font-weight:700;
                                      color:{$teal};text-decoration:none;\">Read more &rarr;</a>
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
              </td>
            </tr>";
        }

        if (empty($itemsHtml)) {
            $itemsHtml = "<tr><td style=\"padding:18px 0;font-family:{$font};font-size:13px;
                               color:{$muted};\">No news items published this month.</td></tr>";
        }

        // ── Quick Links & Resources cards ────────────────────────────
        // $quickLinks param comes from DB (digest_quick_links table).
        // Falls back to hardcoded defaults so the email still renders if
        // the table hasn't been created / seeded yet.
        if (!empty($quickLinks)) {
            $qlLeft  = [];
            $qlRight = [];
            foreach ($quickLinks as $ql) {
                $entry = [
                    'title' => $ql['title'],
                    'desc'  => $ql['description'] ?? '',
                    'cta'   => $ql['cta_text']    ?? 'Learn More',
                    'url'   => $ql['url'],
                ];
                if (($ql['col_side'] ?? 'left') === 'right') {
                    $qlRight[] = $entry;
                } else {
                    $qlLeft[] = $entry;
                }
            }
            $quickLinksData = ['left' => $qlLeft, 'right' => $qlRight];
        } else {
            $quickLinksData = [
                'left' => [
                    ['title' => 'DPS Roadmap 2025',    'desc' => 'Access our comprehensive DPS Roadmap 2025.',          'cta' => 'Browse',     'url' => 'https://services-hub.deltek.com/iframe/DPS-Roadmap/DPS-Roadmap.html'],
                    ['title' => 'Deltek Learning Hub', 'desc' => 'Connect with other users and share insights.',        'cta' => 'Learn More', 'url' => 'https://learning.deltek.com/'],
                ],
                'right' => [
                    ['title' => 'AI',                         'desc' => 'There are many exciting AI activities going on within DPS. Here are some of the key areas to explore!', 'cta' => 'Learn More', 'url' => 'https://services-hub.deltek.com/iframe/ai/ai.html'],
                    ['title' => 'Global Employee Town Hall',  'desc' => 'To watch, head to our new Global Employee Town Hall DASH page.',                                         'cta' => 'Browse',     'url' => 'https://delteko365.sharepoint.com/sites/StrategicCommunications/SitePages/Deltek-Global-Employee-Town-Hall.aspx?web=1'],
                ],
            ];
        }

        /**
         * Returns just the inner content (title, desc, CTA) for a quick-link card.
         * Card styling lives on the outer <td> so that the background/border
         * automatically fills the full row height without needing height:100%.
         */
        $buildLinkCardContent = function(array $card) use ($font, $blue, $teal, $muted): string {
            $title = htmlspecialchars($card['title'], ENT_QUOTES);
            $desc  = htmlspecialchars($card['desc'],  ENT_QUOTES);
            $cta   = htmlspecialchars($card['cta'],   ENT_QUOTES);
            $url   = htmlspecialchars($card['url'],   ENT_QUOTES);
            return "
                  <a href=\"{$url}\"
                     style=\"font-family:{$font};font-size:13.5px;font-weight:700;
                            color:{$blue};text-decoration:none;display:block;
                            margin-bottom:7px;line-height:1.35;\">{$title}</a>
                  <p style=\"margin:0 0 12px 0;font-family:{$font};font-size:12.5px;
                             color:{$muted};line-height:1.6;\">{$desc}</p>
                  <a href=\"{$url}\"
                     style=\"font-family:{$font};font-size:12.5px;font-weight:700;
                            color:{$blue};text-decoration:none;\">{$cta} &rarr;</a>";
        };

        // The card border/background is applied directly to the grid <td>.
        // Because both <td>s share the same <tr>, the browser/email renderer
        // forces them to the SAME height — no height:100% tricks needed.
        $cardTdStyle = "background-color:#ffffff;"
            . "border-top:1px solid {$borderLine};"
            . "border-right:1px solid {$borderLine};"
            . "border-bottom:1px solid {$borderLine};"
            . "border-left:4px solid {$blue};"
            . "border-radius:4px;"
            . "padding:16px;vertical-align:top;";

        $maxRows        = max(count($quickLinksData['left']), count($quickLinksData['right']), 1);
        $quickLinksHtml = '';
        for ($i = 0; $i < $maxRows; $i++) {
            $leftContent  = isset($quickLinksData['left'][$i])  ? $buildLinkCardContent($quickLinksData['left'][$i])  : '&nbsp;';
            $rightContent = isset($quickLinksData['right'][$i]) ? $buildLinkCardContent($quickLinksData['right'][$i]) : '&nbsp;';
            // Row gap: a dedicated spacer row instead of padding-bottom on the card td
            $spacerRow = ($i < $maxRows - 1)
                ? '<tr><td colspan="3" style="height:12px;font-size:0;line-height:0;">&nbsp;</td></tr>'
                : '';
            $quickLinksHtml .= "
            <tr>
              <td width=\"49%\" style=\"{$cardTdStyle}\">{$leftContent}</td>
              <td width=\"12\" style=\"font-size:0;line-height:0;\">&nbsp;</td>
              <td width=\"49%\" style=\"{$cardTdStyle}\">{$rightContent}</td>
            </tr>
            {$spacerRow}";
        }

        // ── Section heading helper ────────────────────────────────────
        $sectionHeading = function(string $text) use ($font, $black, $blue): string {
            return "
            <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
              <tr>
                <td style=\"padding:0 0 10px 0;\">
                  <p style=\"margin:0;font-family:{$font};font-size:16px;font-weight:700;color:{$black};\">{$text}</p>
                </td>
              </tr>
              <tr>
                <td style=\"border-top:2px solid {$blue};font-size:0;line-height:0;padding:0 0 16px 0;\">&nbsp;</td>
              </tr>
            </table>";
        };

        // ── Full HTML ─────────────────────────────────────────────────
        $body = "
<!DOCTYPE html>
<html lang=\"en\">
<head>
  <meta charset=\"UTF-8\">
  <meta name=\"viewport\" content=\"width=device-width,initial-scale=1\">{$headExtras}
  <title>DPS Services Hub &ndash; Monthly Digest &ndash; {$monthLabel}</title>
</head>
<body style=\"margin:0;padding:0;background-color:{$pageBg};font-family:{$font};\">

  <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color:{$pageBg};\">
    <tr>
      <td align=\"center\" style=\"padding:28px 10px 36px;\">

        <!-- ═══════════════ WRAPPER 600px ═══════════════ -->
        <table width=\"600\" cellpadding=\"0\" cellspacing=\"0\"
               style=\"background:#ffffff;border-radius:8px;overflow:hidden;
                      border:1px solid {$borderLine};\">

          <!-- BANNER -->
          <tr>
            <td style=\"padding:0;line-height:0;font-size:0;\">
              " . ($bannerSrc ? "<img src=\"{$bannerSrc}\" alt=\"DPS Services Hub Monthly Digest\"
                   width=\"600\" style=\"width:100%;max-width:600px;height:auto;display:block;\">" : '') . "
            </td>
          </tr>

          <!-- TITLE BAR -->
          <tr>
            <td align=\"center\" style=\"padding:32px 40px 8px;\">
              <h1 style=\"margin:0;font-family:{$font};font-size:30px;font-weight:800;
                         color:{$blue};line-height:1.2;\">" . htmlspecialchars($tmpl['digest_title'], ENT_QUOTES, 'UTF-8') . "</h1>
            </td>
          </tr>

          <!-- EDITION -->
          <tr>
            <td align=\"center\" style=\"padding:6px 40px 8px;\">
              <p style=\"margin:0;font-family:{$font};font-size:16px;font-weight:700;color:{$black};\">{$editionLabel}</p>
            </td>
          </tr>

          <!-- WELCOME -->
          <tr>
            <td align=\"center\" style=\"padding:8px 50px 28px;\">
              <p style=\"margin:0;font-family:{$font};font-size:13px;font-weight:400;
                        color:{$muted};line-height:1.75;\">
                " . nl2br(htmlspecialchars($tmpl['digest_intro'], ENT_QUOTES, 'UTF-8')) . "
              </p>
            </td>
          </tr>

          <!-- ─── CONTENT AREA ─── -->
          <tr>
            <td style=\"padding:0 32px 8px 32px;\">

              {$sectionHeading(htmlspecialchars($tmpl['digest_featured_heading'], ENT_QUOTES, 'UTF-8'))}

              <!-- News cards -->
              <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"margin-bottom:8px;\">
                {$itemsHtml}
              </table>

              <!-- Spacer -->
              <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\"><tr><td style=\"height:24px;\"></td></tr></table>

              {$sectionHeading(htmlspecialchars($tmpl['digest_ql_heading'], ENT_QUOTES, 'UTF-8'))}

              <!-- 2-col cards — each pair shares one <tr> for automatic equal height -->
              <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
                {$quickLinksHtml}
              </table>

            </td>
          </tr>

          <!-- THANK YOU BLOCK -->
          <tr>
            <td style=\"padding:10px 32px 32px;\">
              <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
                <tr>
                  <td align=\"center\"
                      style=\"background-color:{$lightBlue};
                             border-radius:6px;
                             padding:30px 40px 30px 40px;
                             text-align:center;\">
                    <p style=\"margin:0;font-family:{$font};font-size:14px;font-weight:600;
                               color:{$blue};line-height:1.7;\">
                      " . htmlspecialchars($tmpl['digest_footer_text'], ENT_QUOTES, 'UTF-8') . "
                    </p>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- FOOTER -->
          <tr>
            <td style=\"background-color:#f0f4f8;padding:22px 32px 20px;
                       border-top:2px solid {$borderLine};\">
              <table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">
                <tr>
                  <td valign=\"top\" style=\"color:{$muted};font-family:{$font};font-size:12.5px;line-height:1.6;\">
                    Best regards,<br>
                    <strong style=\"color:{$black};\">The DPS Services Hub Team</strong>
                  </td>
                  <td valign=\"top\" align=\"right\"
                      style=\"color:#9aa5b1;font-family:{$font};font-size:11px;line-height:1.6;\">
                    &copy; {$year} Deltek, Inc.<br>DPS Services Hub
                  </td>
                </tr>
              </table>
              <p style=\"margin:14px 0 0;font-family:{$font};font-size:11px;color:#9aa5b1;line-height:1.5;\">
                You are receiving this email because your group is subscribed to the DPS Services Hub Monthly Digest.
                Contact your administrator to update your subscription preferences.
              </p>
            </td>
          </tr>

        </table>
        <!-- /WRAPPER -->

      </td>
    </tr>
  </table>

</body>
</html>";

        return $body;
    }

    /** Write a row to the digest_log table. */
    private function logDigest(string $digestMonth, int $sentBy, string $status, ?string $notes, array $groupsSent = []): void {
        $groupsSentJson = !empty($groupsSent) ? json_encode($groupsSent) : null;
        $query = "INSERT INTO digest_log (digest_month, sent_by, status, notes, groups_sent)
                  VALUES (?, ?, ?, ?, ?)";
        $stmt  = $this->db->prepare($query);
        if ($stmt) {
            $stmt->bind_param('sisss', $digestMonth, $sentBy, $status, $notes, $groupsSentJson);
            $stmt->execute();
        }
    }

    /** Return the last N digest log entries. Returns [] if table doesn't exist yet. */
    public function getDigestLog(int $limit = 10): array {
        $query = "SELECT dl.*, u.username
                  FROM digest_log dl
                  LEFT JOIN users u ON u.user_id = dl.sent_by
                  ORDER BY dl.sent_at DESC
                  LIMIT ?";
        $stmt  = $this->db->prepare($query);
        if (!$stmt) return []; // Table may not exist yet (migration not run)
        $stmt->bind_param('i', $limit);
        if (!$stmt->execute()) return [];
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * @param array       $emails      Recipient email addresses
     * @param string      $subject
     * @param string      $body        HTML body
     * @param string|null $bannerFile  Absolute path to banner image (null = default DPS-EMAILBANNER.png)
     * @param string      $bannerCid   Content-ID used in the HTML body (default 'banner-image')
     */
    private function sendEmail($emails, $subject, $body, $bannerFile = null, $bannerCid = 'banner-image') {
        try {
            $mail = new PHPMailer(true);

            // Server settings
            if (!empty($_ENV['SMTP_HOST'])) {
                $mail->isSMTP();
                $mail->Host = $_ENV['SMTP_HOST'];
                $mail->Port = $_ENV['SMTP_PORT'] ?? 25;

                $mail->SMTPAuth = !empty($_ENV['SMTP_USER']);
                if ($mail->SMTPAuth) {
                    $mail->Username = $_ENV['SMTP_USER'];
                    $mail->Password = $_ENV['SMTP_PASS'];
                }

                if (!empty($_ENV['SMTP_SECURE'])) {
                    if (strtolower($_ENV['SMTP_SECURE']) === 'tls') {
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    } elseif (strtolower($_ENV['SMTP_SECURE']) === 'ssl') {
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    }
                }
            } else {
                $mail->isSendmail();
            }

            // Sender
            $fromEmail = $_ENV['MAIL_FROM_ADDRESS'] ?? 'noreply-dps-service-hub@deltek.com';
            $fromName  = $_ENV['MAIL_FROM_NAME']    ?? 'DPS Service Hub';
            $mail->setFrom($fromEmail, $fromName);

            // Content
            $mail->CharSet  = 'UTF-8';
            $mail->Encoding = 'quoted-printable';
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $body;

            // Embed banner image
            $bannerPath = $bannerFile ?? (__DIR__ . '/../../images/DPS-EMAILBANNER.png');
            if (file_exists($bannerPath)) {
                $mail->addEmbeddedImage($bannerPath, $bannerCid, basename($bannerPath));
            } else {
                error_log("NotificationService: Banner image not found at: $bannerPath");
            }

            // Recipients
            foreach ($emails as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $mail->addAddress($email);
                }
            }

            $mail->send();
            return true;

        } catch (Exception $e) {
            error_log("Email sending failed: {$mail->ErrorInfo}");
            return false;
        }
    }
}