<?php

namespace App\Services\Client;

use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class MailService
{
    public function sendResetPasswordEmail(string $toEmail, string $toName, string $resetUrl): void
    {
        $username = trim((string) env('MAIL_USERNAME', ''));
        $password = (string) env('MAIL_PASSWORD', '');
        $fromAddress = trim((string) env('MAIL_FROM_ADDRESS', '')) ?: $username;
        $fromName = trim((string) env('MAIL_FROM_NAME', '')) ?: 'Sweet Bakery';
        $port = (int) env('MAIL_PORT', 587);

        if (
            !filter_var($username, FILTER_VALIDATE_EMAIL)
            || !filter_var($fromAddress, FILTER_VALIDATE_EMAIL)
            || $password === ''
        ) {
            throw new \RuntimeException('Chức năng gửi email đặt lại mật khẩu chưa được cấu hình.');
        }

        $safeName = htmlspecialchars($toName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeUrl = htmlspecialchars($resetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeFromName = htmlspecialchars($fromName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = env('MAIL_HOST', 'smtp.gmail.com') ?: 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = $username;
            $mail->Password = $password;
            $mail->SMTPSecure = $port === 465
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $port;
            $mail->CharSet = 'UTF-8';
            $mail->Timeout = 15;

            $mail->setFrom(
                env('MAIL_FROM_ADDRESS', 'botusieudang@gmail.com'),
                env('MAIL_FROM_NAME', 'The Little Prince Pâtisserie')
            );
            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);
            $mail->Subject = 'Yêu cầu đặt lại mật khẩu - ' . $fromName;

            $mail->Body = <<<HTML
            <h3>Xin chào {$safeName},</h3>
            <p>Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn.</p>
            <p>Liên kết đặt lại mật khẩu có hiệu lực trong 15 phút.</p>
            <p>
                <a href="{$safeUrl}" style="padding: 10px 20px; background-color: #8b5cf6; color: #fff; text-decoration: none; border-radius: 5px;">
                    Đặt lại mật khẩu
                </a>
            </p>
            <p>Nếu bạn không gửi yêu cầu này, vui lòng bỏ qua email.</p>
            <p>Trân trọng,<br><strong>{$safeFromName}</strong></p>
            HTML;

            $mail->AltBody = "Xin chào {$toName},\n\n"
                . "Mở liên kết sau để đặt lại mật khẩu trong vòng 15 phút:\n{$resetUrl}\n\n"
                . "Nếu bạn không gửi yêu cầu này, vui lòng bỏ qua email.\n\n"
                . $fromName;

            $mail->send();
        } catch (Exception $e) {
            Log::error('Không gửi được email đặt lại mật khẩu.', [
                'mailer_error' => $mail->ErrorInfo,
            ]);

            throw new \RuntimeException(
                'Không thể gửi email đặt lại mật khẩu. Vui lòng thử lại sau.',
                0,
                $e
            );
        }
    }
}