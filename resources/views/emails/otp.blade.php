<!DOCTYPE html>
<html lang="id" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Kode Verifikasi FOMO</title>
    <style>
        @media only screen and (max-width: 560px) {
            .container { width: 100% !important; border-radius: 0 !important; }
            .outer { padding: 0 !important; }
            .px { padding-left: 24px !important; padding-right: 24px !important; }
            .otp { font-size: 34px !important; letter-spacing: 8px !important; }
            .hero-title { font-size: 24px !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #F3F4F6; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased;">

    <!-- Preheader (teks pratinjau di inbox) -->
    <div style="display: none; max-height: 0; overflow: hidden; opacity: 0; color: #F3F4F6; font-size: 1px; line-height: 1px;">
        Kode OTP kamu: {{ $otp }}. Berlaku 5 menit.&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;
    </div>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F3F4F6;">
        <tr>
            <td align="center" class="outer" style="padding: 40px 16px;">

                <table role="presentation" class="container" width="520" cellspacing="0" cellpadding="0" border="0" style="width: 520px; max-width: 520px; background-color: #ffffff; border-radius: 24px; overflow: hidden; box-shadow: 0 12px 40px rgba(117, 0, 15, 0.10);">

                    <!-- Header -->
                    <tr>
                        <td align="center" bgcolor="#75000F" style="background-color: #75000F; padding: 44px 32px 56px;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td align="center" style="background-color: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.25); border-radius: 999px; padding: 6px 18px;">
                                        <span style="color: #FFD3D8; font-size: 12px; letter-spacing: 0.5px;">Temukan event seru di sekitarmu</span>
                                    </td>
                                </tr>
                            </table>
                            <h1 style="margin: 18px 0 0; color: #ffffff; font-size: 40px; line-height: 1; font-weight: 800; letter-spacing: 6px;">FOMO</h1>
                        </td>
                    </tr>

                    <!-- Kartu OTP yang menimpa header -->
                    <tr>
                        <td class="px" style="padding: 0 40px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-top: -32px; background-color: #ffffff; border-radius: 18px; box-shadow: 0 8px 24px rgba(117, 0, 15, 0.12);">
                                <tr>
                                    <td align="center" style="padding: 28px 16px; border: 1px solid #F8D7DC; border-radius: 18px;">
                                        <p style="margin: 0 0 10px; color: #9B2C4A; font-size: 13px; font-weight: 600;">Kode verifikasi kamu</p>
                                        <p class="otp" style="margin: 0; color: #75000F; font-size: 42px; line-height: 1.1; font-weight: 800; letter-spacing: 12px; padding-left: 12px; font-family: 'SFMono-Regular', Menlo, Consolas, 'Courier New', monospace;">{{ $otp }}</p>
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin-top: 16px;">
                                            <tr>
                                                <td style="background-color: #FFE9EB; border-radius: 999px; padding: 6px 14px;">
                                                    <span style="color: #9B2C4A; font-size: 12px; font-weight: 600;">&#9201; Berlaku 5 menit</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Sapaan -->
                    <tr>
                        <td class="px" style="padding: 32px 40px 8px;">
                            <h2 class="hero-title" style="margin: 0 0 14px; color: #3A040C; font-size: 26px; line-height: 1.25; font-weight: 800;">Verifikasi akun kamu</h2>
                            <p style="margin: 0 0 10px; color: #6B2A3A; font-size: 15px; line-height: 1.7;">
                                Halo <strong style="color: #3A040C;">{{ $userName }}</strong>,
                            </p>
                            <p style="margin: 0; color: #6B2A3A; font-size: 15px; line-height: 1.7;">
                                Terima kasih sudah mendaftar di FOMO. Masukkan kode di atas pada aplikasi untuk menyelesaikan verifikasi, lalu kamu siap menjelajahi event favoritmu.
                            </p>
                        </td>
                    </tr>

                    <!-- Catatan keamanan -->
                    <tr>
                        <td class="px" style="padding: 24px 40px 36px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td width="4" style="background-color: #75000F; border-radius: 4px;">&nbsp;</td>
                                    <td style="background-color: #FFF4F5; padding: 14px 18px; border-radius: 0 12px 12px 0;">
                                        <p style="margin: 0; color: #6B2A3A; font-size: 13px; line-height: 1.6;">
                                            <strong style="color: #3A040C;">Jaga kode ini tetap rahasia.</strong><br>
                                            Jangan bagikan kepada siapa pun, termasuk tim FOMO.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" bgcolor="#FFF8F7" style="background-color: #FFF8F7; border-top: 1px solid #F8D7DC; padding: 28px 32px;">
                            <p style="margin: 0; color: #A8506A; font-size: 12px; line-height: 1.7;">
                                Email ini dikirim otomatis oleh sistem FOMO.<br>
                                Jika kamu tidak merasa mendaftar, abaikan saja email ini.
                            </p>
                            <p style="margin: 14px 0 0; color: #C98396; font-size: 11px;">
                                &copy; {{ date('Y') }} FOMO. Semua hak dilindungi.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>
</body>
</html>
