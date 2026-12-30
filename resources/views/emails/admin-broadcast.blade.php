<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mailSubject }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=MuseoModerno:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body style="margin:0; padding:0; background-color:#FFF5F5; font-family:'Plus Jakarta Sans', Arial, Helvetica, sans-serif; color:#4A0510;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#FFF5F5; padding:24px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:560px; background-color:#FFFFFF; border:1px solid #EBC7D0; border-radius:14px; overflow:hidden;">
                    {{-- Header (persis seperti pratinjau, FOMO bold) --}}
                    <tr>
                        <td style="background-color:#75000F; padding:16px 20px; text-align:left;">
                            <span style="font-family:'MuseoModerno', 'Plus Jakarta Sans', Arial, sans-serif; font-size:20px; font-weight:700; letter-spacing:0.6px; line-height:1.2; color:#FFFFFF; text-shadow:none; display:inline-block;">FOMO</span>
                        </td>
                    </tr>

                    {{-- Isi Email (persis seperti pratinjau) --}}
                    <tr>
                        <td style="padding:20px;">
                            @if (!empty($categoryLabel))
                                <div style="margin-bottom:10px;">
                                    <span style="display:inline-block; background-color:#FFF0F2; color:#75000F; font-size:10px; font-weight:700; letter-spacing:0.5px; text-transform:uppercase; padding:4px 10px; border-radius:999px;">
                                        {{ $categoryLabel }}
                                    </span>
                                </div>
                            @endif

                            <h1 style="margin:0 0 10px; font-size:17px; line-height:1.3; font-weight:800; color:#75000F;">
                                {{ $heading }}
                            </h1>

                            <p style="margin:0 0 8px; font-size:12.5px; line-height:1.65; color:#4A0510;">
                                Halo, <strong>{{ $recipientName ?: 'Sobat FOMO' }}</strong>,
                            </p>

                            <div style="margin:0 0 10px; font-size:12.5px; line-height:1.65; color:#4A0510;">
                                {!! nl2br(e($bodyMessage)) !!}
                            </div>

                            @if (!empty($ctaText) && !empty($ctaUrl))
                                <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin:12px 0 4px;">
                                    <tr>
                                        <td align="center" style="border-radius:999px; background-color:#75000F;">
                                            <a href="{{ $ctaUrl }}" target="_blank" rel="noopener"
                                               style="display:inline-block; padding:9px 18px; font-size:12px; font-weight:700; color:#FFFFFF; text-decoration:none; border-radius:999px;">
                                                {{ $ctaText }}
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            @endif
                        </td>
                    </tr>

                    {{-- Footer (persis seperti pratinjau) --}}
                    <tr>
                        <td style="background-color:#FFF8F8; border-top:1px solid #F3E4E8; padding:12px 20px; font-size:11px; line-height:1.5; color:#79545C;">
                            Email ini dikirim otomatis oleh tim <strong>FOMO</strong>. Jika kamu merasa tidak pernah mendaftar, silakan abaikan pesan ini.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>