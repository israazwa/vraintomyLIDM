<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Akun Admin Baru</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f7; margin:0; padding:0;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding: 30px 0;">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background-color:#4f46e5; color:#ffffff; padding:20px; text-align:center; font-size:20px; font-weight:bold;">
                            VRaintomy - Notifikasi Admin
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px; color:#333333; font-size:14px; line-height:1.6;">
                            <h2 style="color:#111827; margin-top:0;">Halo {{ $nama }},</h2>
                            <p>Terima kasih telah mengajukan permintaan untuk menjadi admin di sekolah <strong>{{ $sekolah }}</strong>.</p>
                            <p>Permintaan Anda sudah kami terima dan saat ini sedang dalam proses verifikasi oleh tim VRaintomy. Mohon menunggu konfirmasi lebih lanjut.</p>

                            <div style="background-color:#f9fafb; border:1px solid #e5e7eb; padding:15px; border-radius:6px; margin:20px 0;">
                                <p style="margin:0; font-weight:bold;">Detail Akun:</p>
                                <ul style="margin:10px 0 0 20px; padding:0;">
                                    <li>Email terdaftar: <strong>{{ $email }}</strong></li>
                                </ul>
                            </div>

                            <p>Kami akan segera menghubungi Anda setelah proses persetujuan selesai. Jika ada pertanyaan, silakan balas email ini.</p>

                            <p style="margin-top:30px;">Salam hangat,<br>
                            <strong>Tim VRaintomy</strong></p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#f3f4f6; color:#6b7280; text-align:center; font-size:12px; padding:15px;">
                            &copy; 2026 VRaintomy. Semua hak dilindungi.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>