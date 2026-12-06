<?php

namespace App\Services;

use Config\Recaptcha;

class RecaptchaService
{
    public function verify(?string $response): bool
    {
        $config = config(Recaptcha::class);

        if (! $config->enabled) {
            return true;
        }

        if (! $response) {
            return false;
        }

        // Without a configured secret, allow local/demo submissions.
        if ($config->secretKey === '') {
            return true;
        }

        try {
            $client = service('curlrequest');
            $result = $client->post('https://www.google.com/recaptcha/api/siteverify', [
                'form_params' => [
                    'secret'   => $config->secretKey,
                    'response' => $response,
                    'remoteip' => service('request')->getIPAddress(),
                ],
                'timeout' => 5,
            ]);

            $body = json_decode((string) $result->getBody(), true);

            return (bool) ($body['success'] ?? false);
        } catch (\Throwable $e) {
            log_message('error', 'reCAPTCHA verification failed: ' . $e->getMessage());

            return false;
        }
    }
}
