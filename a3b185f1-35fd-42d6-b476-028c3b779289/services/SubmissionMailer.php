<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class SubmissionMailer {

    private function sendEmail(string $toEmail, string $toName, string $subject, string $body): bool {
        try {
            $mail = new PHPMailer(true);

            if (!empty($_ENV['SMTP_HOST'])) {
                $mail->isSMTP();
                $mail->Host     = $_ENV['SMTP_HOST'];
                $mail->Port     = $_ENV['SMTP_PORT'] ?? 25;
                $mail->SMTPAuth = !empty($_ENV['SMTP_USER']);
                if ($mail->SMTPAuth) {
                    $mail->Username = $_ENV['SMTP_USER'];
                    $mail->Password = $_ENV['SMTP_PASS'];
                }
                if (!empty($_ENV['SMTP_SECURE'])) {
                    $secure = strtolower($_ENV['SMTP_SECURE']);
                    if ($secure === 'tls') {
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    } elseif ($secure === 'ssl') {
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    }
                }
            } else {
                $mail->isSendmail();
            }

            $mail->setFrom(
                $_ENV['MAIL_FROM_ADDRESS'] ?? 'noreply-dps-service-hub@deltek.com',
                $_ENV['MAIL_FROM_NAME']    ?? 'DPS Services Hub'
            );
            $mail->addAddress($toEmail, $toName);
            $mail->CharSet  = 'UTF-8';
            $mail->Encoding = 'quoted-printable';
            $mail->isHTML(true);
            $mail->Subject  = $subject;
            $mail->Body     = $body;
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log('SubmissionMailer error: ' . $e->getMessage());
            return false;
        }
    }

    private function wrapLayout(string $inner): string {
        $font  = "'Figtree', Arial, sans-serif";
        $year  = date('Y');

        $html  = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"></head>';
        $html .= '<body style="margin:0;padding:0;background:#f4f4f4;font-family:' . $font . ';">';
        $html .= '<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f4;"><tr><td align="center" style="padding:32px 10px;">';
        $html .= '<table width="560" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;border:1px solid #d0e6f5;overflow:hidden;">';
        $html .= '<tr><td style="background:#0069AA;padding:24px 32px;">';
        $html .= '<span style="font-family:' . $font . ';font-size:20px;font-weight:800;color:#ffffff;">DPS Services Hub</span>';
        $html .= '</td></tr>';
        $html .= '<tr><td style="padding:32px 32px 24px;">' . $inner . '</td></tr>';
        $html .= '<tr><td style="background:#f0f4f8;padding:16px 32px;border-top:1px solid #d0e6f5;">';
        $html .= '<span style="font-family:' . $font . ';font-size:11px;color:#9aa5b1;">&copy; ' . $year . ' Deltek, Inc. &mdash; DPS Services Hub</span>';
        $html .= '</td></tr>';
        $html .= '</table></td></tr></table></body></html>';

        return $html;
    }

    public function sendConfirmation(string $toEmail, string $toName, string $cardTitle): bool {
        $nameEsc  = htmlspecialchars($toName,    ENT_QUOTES, 'UTF-8');
        $titleEsc = htmlspecialchars($cardTitle, ENT_QUOTES, 'UTF-8');
        $font     = "'Figtree', Arial, sans-serif";

        $html  = '<p style="margin:0 0 12px;font-family:' . $font . ';font-size:15px;font-weight:700;color:#1a1a1a;">Hi ' . $nameEsc . ',</p>';
        $html .= '<p style="margin:0 0 20px;font-family:' . $font . ';font-size:13px;color:#555f6b;line-height:1.7;">Thank you for your submission to the DPS Services Hub. We\'ve received your entry and it is now <strong style="color:#1a1a1a;">pending review</strong> by our team.</p>';
        $html .= '<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">';
        $html .= '<tr><td style="background:#EBF5FB;border-left:4px solid #0069AA;border-radius:4px;padding:14px 18px;">';
        $html .= '<span style="font-family:' . $font . ';font-size:11px;font-weight:600;color:#555f6b;display:block;margin-bottom:4px;text-transform:uppercase;letter-spacing:0.6px;">Your submission</span>';
        $html .= '<span style="font-family:' . $font . ';font-size:13px;font-weight:700;color:#1a1a1a;">' . $titleEsc . '</span>';
        $html .= '</td></tr></table>';
        $html .= '<p style="margin:0 0 8px;font-family:' . $font . ';font-size:13px;color:#555f6b;line-height:1.7;">You will receive another email once a decision has been made. If you have any questions, please contact your administrator.</p>';
        $html .= '<p style="margin:24px 0 0;font-family:' . $font . ';font-size:13px;color:#555f6b;">Best regards,<br><strong style="color:#1a1a1a;">The DPS Services Hub Team</strong></p>';

        return $this->sendEmail($toEmail, $toName, 'DPS Services Hub | Submission Received', $this->wrapLayout($html));
    }

    public function sendApproval(string $toEmail, string $toName, string $cardTitle, string $cardUuid): bool {
        $nameEsc  = htmlspecialchars($toName,    ENT_QUOTES, 'UTF-8');
        $titleEsc = htmlspecialchars($cardTitle, ENT_QUOTES, 'UTF-8');
        $baseUrl  = rtrim($_ENV['APP_URL'] ?? 'https://services-hub.deltek.com/dps-service-hub', '/') . '/';
        $link     = htmlspecialchars($baseUrl . 'news-hub.php?id=' . rawurlencode($cardUuid), ENT_QUOTES, 'UTF-8');
        $font     = "'Figtree', Arial, sans-serif";

        $html  = '<p style="margin:0 0 12px;font-family:' . $font . ';font-size:15px;font-weight:700;color:#1a1a1a;">Hi ' . $nameEsc . ',</p>';
        $html .= '<p style="margin:0 0 20px;font-family:' . $font . ';font-size:13px;color:#555f6b;line-height:1.7;">Great news! Your submission has been reviewed and <strong style="color:#1a1a1a;">approved</strong>. It is now live on the DPS Services Hub.</p>';
        $html .= '<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">';
        $html .= '<tr><td style="background:#EBF5FB;border-left:4px solid #0069AA;border-radius:4px;padding:14px 18px;">';
        $html .= '<span style="font-family:' . $font . ';font-size:11px;font-weight:600;color:#555f6b;display:block;margin-bottom:6px;text-transform:uppercase;letter-spacing:0.6px;">Published article</span>';
        $html .= '<a href="' . $link . '" style="font-family:' . $font . ';font-size:13px;font-weight:700;color:#0069AA;text-decoration:none;display:block;margin-bottom:6px;">' . $titleEsc . '</a>';
        $html .= '<a href="' . $link . '" style="font-family:' . $font . ';font-size:12px;font-weight:700;color:#05666D;text-decoration:none;">View your article &rarr;</a>';
        $html .= '</td></tr></table>';
        $html .= '<p style="margin:24px 0 0;font-family:' . $font . ';font-size:13px;color:#555f6b;">Best regards,<br><strong style="color:#1a1a1a;">The DPS Services Hub Team</strong></p>';

        return $this->sendEmail($toEmail, $toName, 'DPS Services Hub | Your Submission Was Approved', $this->wrapLayout($html));
    }

    public function sendRejection(string $toEmail, string $toName, string $cardTitle, string $reason = ''): bool {
        $nameEsc   = htmlspecialchars($toName,       ENT_QUOTES, 'UTF-8');
        $titleEsc  = htmlspecialchars($cardTitle,    ENT_QUOTES, 'UTF-8');
        $reasonEsc = htmlspecialchars(trim($reason), ENT_QUOTES, 'UTF-8');
        $font      = "'Figtree', Arial, sans-serif";

        $html  = '<p style="margin:0 0 12px;font-family:' . $font . ';font-size:15px;font-weight:700;color:#1a1a1a;">Hi ' . $nameEsc . ',</p>';
        $html .= '<p style="margin:0 0 20px;font-family:' . $font . ';font-size:13px;color:#555f6b;line-height:1.7;">Thank you for submitting to the DPS Services Hub. After review, we were unable to approve the following entry at this time:</p>';
        $html .= '<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">';
        $html .= '<tr><td style="background:#EBF5FB;border-left:4px solid #0069AA;border-radius:4px;padding:14px 18px;">';
        $html .= '<span style="font-family:' . $font . ';font-size:13px;font-weight:700;color:#1a1a1a;">' . $titleEsc . '</span>';
        $html .= '</td></tr></table>';

        if (!empty($reasonEsc)) {
            $html .= '<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;">';
            $html .= '<tr><td style="background:#fff8f0;border-left:4px solid #e0a800;border-radius:4px;padding:14px 18px;">';
            $html .= '<span style="font-family:' . $font . ';font-size:12px;font-weight:700;color:#856404;display:block;margin-bottom:4px;">Feedback from reviewer</span>';
            $html .= '<span style="font-family:' . $font . ';font-size:13px;color:#555f6b;">' . $reasonEsc . '</span>';
            $html .= '</td></tr></table>';
        }

        $html .= '<p style="margin:0 0 8px;font-family:' . $font . ';font-size:13px;color:#555f6b;line-height:1.7;">If you have questions or would like to resubmit with changes, please contact your administrator.</p>';
        $html .= '<p style="margin:24px 0 0;font-family:' . $font . ';font-size:13px;color:#555f6b;">Best regards,<br><strong style="color:#1a1a1a;">The DPS Services Hub Team</strong></p>';

        return $this->sendEmail($toEmail, $toName, 'DPS Services Hub | Submission Update', $this->wrapLayout($html));
    }
}
