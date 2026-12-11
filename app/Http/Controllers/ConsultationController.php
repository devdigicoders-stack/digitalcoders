<?php

namespace App\Http\Controllers;

use App\Mail\ConsultationLeadMail;
use App\Services\DigiCodersMailService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class ConsultationController extends Controller
{
    /**
     * Handle incoming consultation / lead form submission and send email notification.
     */
    public function submit(Request $request, DigiCodersMailService $mailService): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'source' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Please enter your full name.',
            'phone.required' => 'Please enter your 10-digit mobile number.',
            'phone.regex' => 'Mobile number must be 10 digits starting with 6, 7, 8, or 9.',
        ]);

        $name = trim($validated['name']);
        $phone = trim($validated['phone']);
        $source = ! empty($validated['source']) ? trim($validated['source']) : 'Free Technical Consultation';

        $adminEmail = config('mail.admin_notification_email', env('ADMIN_NOTIFICATION_EMAIL'));

        if (empty($adminEmail)) {
            Log::error('ADMIN_NOTIFICATION_EMAIL is not configured in .env or config/mail.php');

            return response()->json([
                'success' => false,
                'message' => 'System configuration error: Admin notification email is not set.',
            ], 500);
        }

        try {
            $mailService->sendMailable($adminEmail, new ConsultationLeadMail($name, $phone, $source), config('app.name'));
            Log::info("Consultation lead email sent successfully via DigiCoders API for {$name} (+91 {$phone}) to {$adminEmail}");

            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your request has been submitted successfully.',
                'data' => [
                    'name' => $name,
                    'phone' => $phone,
                    'source' => $source,
                ],
            ]);
        } catch (Throwable $e) {
            Log::error("Failed to send consultation lead email for {$name}: ".$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Unable to send notification email. Please try again or contact us directly.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
