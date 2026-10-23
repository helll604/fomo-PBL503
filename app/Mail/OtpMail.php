<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public string $userName;

    public function __construct(string $otp, string $userName = 'Pengguna FOMO')
    {
        $this->otp = $otp;
        $this->userName = $userName;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode Verifikasi Akun FOMO',
            replyTo: [
                new \Illuminate\Mail\Mailables\Address('fomobatam@gmail.com', 'FOMO Event Batam'),
            ],
            tags: ['otp', 'verification'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.otp',
        );
    }

    public function attachments(): array
    {
        return [];
    }

    public function headers(): \Illuminate\Mail\Mailables\Headers
    {
        return new \Illuminate\Mail\Mailables\Headers(
            messageId: null,
            references: [],
            text: [
                'List-Unsubscribe' => '<mailto:unsubscribe@fomobatam.com>',
                'List-Unsubscribe-Post' => 'List-Unsubscribe=One-Click',
                'X-Priority' => '3',
                'X-MSMail-Priority' => 'Normal',
                'Importance' => 'Normal',
                'Precedence' => 'transactional',
            ],
        );
    }
}