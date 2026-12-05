<?php

namespace App\Services;

use App\Mail\EventReminderMail;
use App\Mail\EventTicketMail;
use App\Models\Notification;
use App\Models\Registration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ParticipantNotificationService
{
    /**
     * Kirim notifikasi e-tiket / konfirmasi pendaftaran ke website dan email peserta.
     */
    public static function sendTicketNotification(Registration $registration): void
    {
        $registration->loadMissing(['event', 'user']);
        if (!$registration->user) {
            return;
        }

        // 1. Notifikasi Website (status 'queued' = belum dibaca)
        Notification::create([
            'user_id' => $registration->user_id,
            'registration_id' => $registration->id,
            'type' => 'konfirmasi',
            'channel' => 'app',
            'status' => 'queued',
            'sent_at' => now(),
        ]);

        // 2. Notifikasi Email
        $emailStatus = 'sent';
        try {
            Mail::to($registration->user->email)->send(new EventTicketMail($registration));
        } catch (\Throwable $e) {
            $emailStatus = 'failed';
            Log::warning('Gagal mengirim email e-tiket: ' . $e->getMessage(), [
                'registration_id' => $registration->id,
                'user_id' => $registration->user_id,
            ]);
        }

        Notification::create([
            'user_id' => $registration->user_id,
            'registration_id' => $registration->id,
            'type' => 'konfirmasi',
            'channel' => 'email',
            'status' => $emailStatus,
            'sent_at' => now(),
        ]);
    }

    /**
     * Kirim pengingat acara dari penyelenggara ke website dan email peserta.
     */
    public static function sendReminderNotification(Registration $registration, ?string $customMessage = null): void
    {
        $registration->loadMissing(['event', 'user']);
        if (!$registration->user) {
            return;
        }

        // 1. Notifikasi Website
        Notification::create([
            'user_id' => $registration->user_id,
            'registration_id' => $registration->id,
            'type' => 'pengingat',
            'channel' => 'app',
            'status' => 'queued',
            'sent_at' => now(),
        ]);

        // 2. Notifikasi Email
        $emailStatus = 'sent';
        try {
            Mail::to($registration->user->email)->send(new EventReminderMail($registration, $customMessage));
        } catch (\Throwable $e) {
            $emailStatus = 'failed';
            Log::warning('Gagal mengirim email pengingat acara: ' . $e->getMessage(), [
                'registration_id' => $registration->id,
                'user_id' => $registration->user_id,
            ]);
        }

        Notification::create([
            'user_id' => $registration->user_id,
            'registration_id' => $registration->id,
            'type' => 'pengingat',
            'channel' => 'email',
            'status' => $emailStatus,
            'sent_at' => now(),
        ]);
    }
}
