<?php

namespace App\Services;

use Config\Email;

class EmailService
{
    public function send(string $to, string $subject, string $message): bool
    {
        $config = config(Email::class);

        try {
            $email = service('email');
            $email->setFrom($config->fromEmail ?: 'support@proffbd.com', $config->fromName ?: 'Proffbd');
            $email->setTo($to);
            $email->setSubject($subject);
            $email->setMessage($message);

            if ($email->send(false)) {
                return true;
            }

            log_message('error', 'Email send failed: {to} {subject} — {debug}', [
                'to' => $to, 'subject' => $subject, 'debug' => $email->printDebugger(['headers']),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Email exception: ' . $e->getMessage());
        }

        // Development fallback: keep the message discoverable in the log.
        log_message('info', "MAIL to {$to} | {$subject} | {$message}");

        return false;
    }

    public function sendVerificationPin(string $to, string $pin): bool
    {
        return $this->send(
            $to,
            'Proffbd — Account Verification',
            "Your email verification code is: {$pin}\n\n"
            . "Enter it at " . site_url('verify') . " to activate your Proffbd account.",
        );
    }

    public function sendTemporaryPassword(string $to, string $password): bool
    {
        return $this->send(
            $to,
            'Proffbd — Password Reset',
            "A temporary password has been generated for your account: {$password}\n\n"
            . "Change it at " . site_url('change-password') . " within 24 hours.",
        );
    }

    public static function pin(int $digits = 6): string
    {
        $pin = '';

        for ($i = 0; $i < $digits; $i++) {
            $pin .= random_int(0, 9);
        }

        return $pin;
    }
}
