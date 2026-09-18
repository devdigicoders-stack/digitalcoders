<?php

use App\Mail\ConsultationLeadMail;
use Illuminate\Support\Facades\Mail;

test('submits consultation form and sends email lead notification', function () {
    Mail::fake();

    $response = $this->postJson('/submit-consultation', [
        'name' => 'Saurabh Kumar',
        'phone' => '9876543210',
        'source' => 'Unit Test Submission',
    ]);

    $response->assertStatus(200);
    $response->assertJson([
        'success' => true,
        'message' => 'Thank you! Your request has been submitted successfully.',
    ]);

    Mail::assertSent(ConsultationLeadMail::class, function ($mail) {
        return $mail->name === 'Saurabh Kumar' &&
            $mail->phone === '9876543210' &&
            $mail->hasTo(config('mail.admin_notification_email', env('ADMIN_NOTIFICATION_EMAIL')));
    });
});
