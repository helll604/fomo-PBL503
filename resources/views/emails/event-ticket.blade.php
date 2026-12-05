@php
    $event = $registration->event;
    $user = $registration->user;
    $isWaitlist = $registration->status === 'waitinglist';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Tiket FOMO</title>
</head>
<body style="margin:0;padding:24px;background:#FFF5F5;font-family:'Plus Jakarta Sans',Arial,sans-serif;color:#4A0510;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#FFFFFF;border-radius:20px;overflow:hidden;border:1px solid #F1DFE3;">
        <tr>
            <td style="background:#75000F;padding:24px 28px;color:#FFFFFF;">
                <p style="margin:0;font-size:11px;font-weight:700;letter-spacing:2px;color:#FFDEE2;">FOMO EVENT</p>
                <h1 style="margin:8px 0 0;font-size:22px;font-weight:800;">
                    {{ $isWaitlist ? 'Kamu Masuk Waiting List' : 'E-Tiket Kamu Sudah Terbit!' }}
                </h1>
            </td>
        </tr>
        <tr>
            <td style="padding:26px 28px;">
                <p style="margin:0 0 14px;font-size:14px;line-height:1.6;">
                    Halo <strong>{{ $user->name ?? 'Peserta' }}</strong>,
                </p>
                <p style="margin:0 0 18px;font-size:14px;line-height:1.6;color:#6E1B2A;">
                    @if ($isWaitlist)
                        Kuota kegiatan sudah penuh. Kamu tercatat dalam antrean <strong>Waiting List</strong> untuk kegiatan berikut:
                    @else
                        Pendaftaranmu untuk kegiatan berikut telah dikonfirmasi. Simpan kode tiket di bawah ini untuk ditunjukkan saat check-in:
                    @endif
                </p>

                <div style="background:#FFF5F5;border:1px dashed #D98A9E;border-radius:14px;padding:16px 18px;margin-bottom:20px;">
                    <p style="margin:0 0 6px;font-size:16px;font-weight:800;color:#75000F;">{{ $event->title ?? 'Kegiatan FOMO' }}</p>
                    <p style="margin:0 0 4px;font-size:13px;color:#6E1B2A;">
                        <strong>Tanggal:</strong> {{ $event?->start_at?->translatedFormat('l, d F Y · H:i') ?? '-' }} WIB
                    </p>
                    <p style="margin:0 0 12px;font-size:13px;color:#6E1B2A;">
                        <strong>Lokasi:</strong> {{ $event->location_detail ?? '-' }}
                    </p>
                    <div style="display:inline-block;background:#75000F;color:#FFFFFF;padding:8px 14px;border-radius:999px;font-size:13px;font-weight:800;letter-spacing:1px;">
                        {{ $registration->registration_code }}
                    </div>
                </div>

                <a href="{{ route('tiket.detail', $registration->registration_code) }}"
                   style="display:inline-block;background:#75000F;color:#FFFFFF;text-decoration:none;font-size:13px;font-weight:700;padding:12px 22px;border-radius:999px;">
                    Lihat E-Tiket Saya
                </a>
            </td>
        </tr>
    </table>
</body>
</html>
