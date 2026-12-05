<?php

namespace App\Mail;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventTicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public Registration $registration;

    public function __construct(Registration $registration)
    {
        $this->registration = $registration->loadMissing(['event', 'user']);
    }

    public function envelope(): Envelope
    {
        $title = $this->registration->event->title ?? 'Kegiatan FOMO';
        $isWaitlist = $this->registration->status === 'waitinglist';

        return new Envelope(
            subject: ($isWaitlist ? 'Konfirmasi Waiting List: ' : 'E-Tiket Anda: ') . $title,
            tags: ['ticket', 'confirmation'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.event-ticket',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
