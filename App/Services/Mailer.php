<?php

namespace App\Services;

use App\App;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    /**
     * Check if email verification is enabled
     */
    public static function isEnabled(): bool
    {
        $config = App::$entries['config']['mail'] ?? [];
        if (isset($config['enabled'])) {
            return (bool)$config['enabled'];
        }
        return filter_var($_ENV['MAIL_ENABLED'] ?? false, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Send 4-digit verification code to the recipient email
     */
    public static function sendVerificationCode(string $recipientEmail, string $otpCode): array
    {
        $config = App::$entries['config']['mail'] ?? [];
        $appName = App::$entries['config']['app']['name'] ?? 'CardioWeb';
        $fromAddress = $config['from_address'] ?? 'noreply@cardioweb.com';
        $fromName = $config['from_name'] ?? $appName;

        $subject = "Your {$appName} Verification Code: {$otpCode}";
        $htmlBody = self::renderTemplate($appName, $otpCode, $recipientEmail);
        $plainBody = "Welcome to {$appName}!\n\nYour 4-digit verification code is: {$otpCode}\n\nThis code will expire in 15 minutes. If you did not create an account, please disregard this email.";

        $mailerType = strtolower($config['mailer'] ?? 'smtp');
        $smtpUsername = trim($config['username'] ?? '');

        // If mailer is set to 'log' or SMTP username is empty (dev environment)
        if ($mailerType === 'log' || empty($smtpUsername)) {
            $logEntry = "[" . date('Y-m-d H:i:s') . "] Verification code for {$recipientEmail}: {$otpCode}\n";
            @file_put_contents(__DIR__ . '/../../storage_mail.log', $logEntry, FILE_APPEND);
            error_log("[CardioWeb Mailer] Verification code for {$recipientEmail}: {$otpCode}");

            return [
                'success' => true,
                'logged' => true,
                'code' => $otpCode,
                'message' => 'Verification code logged for testing (SMTP credentials not configured).'
            ];
        }

        $mail = new PHPMailer(true);

        try {
            // Server configuration
            $mail->isSMTP();
            $mail->Host = $config['host'] ?? 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = $smtpUsername;
            $mail->Password = $config['password'] ?? '';

            $encryption = strtolower($config['encryption'] ?? 'tls');
            if ($encryption === 'ssl') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } else if ($encryption === 'tls') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            } else {
                $mail->SMTPSecure = false;
                $mail->SMTPAutoTLS = false;
            }

            $mail->Port = (int)($config['port'] ?? 587);
            $mail->CharSet = 'UTF-8';
            $mail->Timeout = 15;

            // Sender and Recipient
            $mail->setFrom($fromAddress, $fromName);
            $mail->addAddress($recipientEmail);

            // Message content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;
            $mail->AltBody = $plainBody;

            $mail->send();
            return ['success' => true];
        } catch (Exception $e) {
            $errorMsg = $mail->ErrorInfo ?: $e->getMessage();
            error_log("[CardioWeb Mailer Error] Failed sending to {$recipientEmail}: " . $errorMsg);
            return [
                'success' => false,
                'error' => $errorMsg
            ];
        }
    }

    /**
     * Render professional HTML email template
     */
    private static function renderTemplate(string $appName, string $otpCode, string $email): string
    {
        return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email</title>
</head>
<body style="margin: 0; padding: 0; background-color: #0b111e; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; color: #cbd5e1;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed;">
        <tr>
            <td align="center" style="padding: 40px 16px;">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 520px; background-color: #141f30; border-radius: 16px; border: 1px solid rgba(255, 255, 255, 0.08); overflow: hidden; box-shadow: 0 16px 40px rgba(0, 0, 0, 0.4);">
                    <!-- Brand Header -->
                    <tr>
                        <td align="center" style="padding: 32px 32px 20px 32px; border-bottom: 1px solid rgba(255, 255, 255, 0.06);">
                            <div style="display: inline-block; background-color: rgba(0, 191, 165, 0.12); border: 1px solid rgba(0, 191, 165, 0.3); border-radius: 12px; padding: 10px 18px; margin-bottom: 12px;">
                                <span style="font-size: 20px; font-weight: 800; color: #00bfa5; letter-spacing: 0.5px;">' . htmlspecialchars($appName) . '</span>
                            </div>
                            <h1 style="margin: 8px 0 0 0; font-size: 22px; font-weight: 700; color: #ffffff;">Email Verification Code</h1>
                        </td>
                    </tr>
                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 28px 32px 20px 32px; text-align: center;">
                            <p style="margin: 0 0 18px 0; font-size: 15px; line-height: 1.6; color: #94a3b8;">
                                Thank you for registering with <strong style="color: #ffffff;">' . htmlspecialchars($appName) . '</strong>. Please use the following 4-digit verification code to complete your account setup:
                            </p>
                            <!-- OTP Box -->
                            <div style="margin: 28px auto; text-align: center;">
                                <span style="display: inline-block; background: #060a12; color: #00bfa5; font-size: 38px; font-weight: 800; letter-spacing: 12px; padding: 18px 32px; border-radius: 14px; border: 1.5px solid rgba(0, 191, 165, 0.4); text-indent: 12px; box-shadow: 0 6px 24px rgba(0, 0, 0, 0.4);">
                                    ' . htmlspecialchars($otpCode) . '
                                </span>
                            </div>
                            <p style="margin: 20px 0 0 0; font-size: 13.5px; color: #f59e0b; font-weight: 500;">
                                &#9202; This code is valid for <strong>15 minutes</strong>.
                            </p>
                            <p style="margin: 10px 0 0 0; font-size: 13px; color: #64748b; line-height: 1.5;">
                                If you did not request this verification, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 20px 32px; background-color: rgba(0, 0, 0, 0.2); border-top: 1px solid rgba(255, 255, 255, 0.05); text-align: center; font-size: 12px; color: #64748b;">
                            &copy; ' . date('Y') . ' ' . htmlspecialchars($appName) . ' &bull; Medical ECG Diagnostic Platform
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
    }
}
