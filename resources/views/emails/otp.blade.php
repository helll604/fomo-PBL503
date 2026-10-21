<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode Verifikasi FOMO</title>
</head>
<body style="margin: 0; padding: 0; background-color: #FFF8F7; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FFF8F7; padding: 40px 20px;">
        <tr>
            <td align="center">
                <table role="presentation" width="500" cellspacing="0" cellpadding="0" border="0" style="background-color: #ffffff; border-radius: 20px; box-shadow: 0 10px 30px rgba(117, 0, 15, 0.08); overflow: hidden;">
        
                    <tr>
                        <td style="background-color: #75000F; padding: 32px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 28px; font-weight: 800; letter-spacing: 2px;">FOMO</h1>
                            <p style="margin: 8px 0 0; color: #FFB8C0; font-size: 12px; letter-spacing: 1px;">TEMUKAN EVENT SERU DI SEKITARMU</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 40px 32px 20px;">
                            <h2 style="margin: 0 0 12px; color: #4A0510; font-size: 22px; font-weight: 700;">Verifikasi Akun Kamu</h2>
                            <p style="margin: 0 0 8px; color: #9B2C4A; font-size: 14px; line-height: 1.6;">
                                Halo <strong style="color: #4A0510;">{{ $userName }}</strong>,
                            </p>
                            <p style="margin: 0; color: #9B2C4A; font-size: 14px; line-height: 1.6;">
                                Terima kasih sudah mendaftar di FOMO. Gunakan kode berikut untuk menyelesaikan verifikasi akun kamu:
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 20px 32px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FFE4E6; border-radius: 12px;">
                                <tr>
                                    <td style="padding: 24px; text-align: center;">
                                        <p style="margin: 0 0 8px; color: #9B2C4A; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; font-weight: 600;">Kode OTP Kamu</p>
                                        <p style="margin: 0; color: #4A0510; font-size: 40px; font-weight: 800; letter-spacing: 12px; font-family: 'Courier New', monospace;">{{ $otp }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 0 32px 32px;">
                            <p style="margin: 0; color: #B5546A; font-size: 13px; line-height: 1.6;">
                                Kode ini berlaku selama <strong style="color: #4A0510;">5 menit</strong>.
                            </p>
                            <p style="margin: 8px 0 0; color: #B5546A; font-size: 13px; line-height: 1.6;">
                                Jangan bagikan kode ini kepada siapa pun, termasuk tim FOMO.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 0 32px;">
                            <hr style="border: none; border-top: 1px solid #F5C6D0; margin: 0;">
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 24px 32px; text-align: center;">
                            <p style="margin: 0; color: #B5546A; font-size: 11px; line-height: 1.6;">
                                Email ini dikirim otomatis oleh sistem FOMO.<br>
                                Jika kamu tidak merasa mendaftar, abaikan email ini.
                            </p>
                            <p style="margin: 12px 0 0; color: #E58BA0; font-size: 11px;">
                                © {{ date('Y') }} FOMO. Semua hak dilindungi.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>