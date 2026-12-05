<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public Registration $registration;
    public ?string $customMessage;

    public function __construct(Registration $registration, ?string $customMessage = null)
    {
        $this->registration = $registration->loadMissing(['event', 'user']);
        $this->customMessage = $customMessage;
    }

    public function envelope(): Envelope
    {
        $title = $this->registration->event->title ?? 'Kegiatan FOMO';

        return new Envelope(
            subject: 'Pengingat Acara: ' . $title,
            tags: ['reminder', 'event'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.event-reminder',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
