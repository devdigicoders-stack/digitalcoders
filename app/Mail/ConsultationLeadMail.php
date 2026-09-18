<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConsultationLeadMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $name;

    public string $phone;

    public string $source;

    public string $submittedAt;

    /**
     * Create a new message instance.
     */
    public function __construct(string $name, string $phone, string $source = 'Website Form')
    {
        $this->name = $name;
        $this->phone = $phone;
        $this->source = $source;
        $this->submittedAt = now()->format('d M Y, h:i A');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🔥 New Lead Enquiry: '.$this->name.' (+91 '.$this->phone.') | DigitalCoders',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.consultation_lead',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
