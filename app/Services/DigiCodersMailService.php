<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class DigiCodersMailService
{
    public function __construct(
        private ?string $endpoint = null,
    ) {
        $this->endpoint = $endpoint ?? (string) config('services.digicoders_mail.url', env('DIGICODERS_MAIL_API_URL', 'https://thedigicoders.com/Apis/V1/send_html_email'));
    }

    /**
     * Send an HTML email via the DigiCoders Email API.
     *
     * @throws RequestException
     * @throws RuntimeException
     */
    public function sendHtml(string $to, string $subject, string $htmlContent, ?string $fromName = null): void
    {
        $payload = [
            'to' => $to,
            'subject' => $subject,
            'html_content' => $htmlContent,
        ];

        if ($fromName !== null && $fromName !== '') {
            $payload['from_name'] = $fromName;
        }

        $response = Http::withoutVerifying()
            ->acceptJson()
            ->asJson()
            ->timeout(15)
            ->post($this->endpoint, $payload)
            ->throw();

        $data = $response->json();

        if (! is_array($data) || ($data['res'] ?? null) !== 'success') {
            $message = is_array($data) ? ($data['msg'] ?? 'Unknown email API error.') : 'Invalid response from email API.';
            throw new RuntimeException($message);
        }
    }

    /**
     * Render a Laravel Mailable without modifying its template and send it via the DigiCoders Email API.
     *
     * @throws RequestException
     * @throws RuntimeException
     */
    public function sendMailable(string $to, Mailable $mailable, ?string $fromName = null): void
    {
        $subject = $mailable->envelope()->subject ?? config('app.name', 'DigiCoders');
        $htmlContent = $mailable->render();

        $this->sendHtml($to, $subject, $htmlContent, $fromName);
    }
}
