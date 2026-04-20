<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Akun Admin Ditendang</title>
</head>
<body style="font-family: Arial, sans-serif; background-color:#f3f4f6; margin:0; padding:20px;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.15);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#dc2626; color:#ffffff; padding:20px; text-align:center; font-size:22px; font-weight:bold;">
                            Pemberitahuan Penting
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px; color:#1f2937; font-size:15px; line-height:1.6;">
                            <h2 style="margin-top:0; color:#dc2626;">Halo {{ $req->nama_guru }},</h2>
                            <p>Dengan berat hati kami informasikan bahwa akun admin Anda untuk sekolah <strong>{{ $req->sekolah }}</strong> telah <span style="color:#dc2626; font-weight:bold;">dikeluarkan</span> oleh Tim VRaintomy.</p>
                            
                            <div style="background-color:#fef2f2; border:1px solid #fecaca; padding:15px; border-radius:6px; margin:20px 0;">
                                <p style="margin:0; font-weight:bold; color:#b91c1c;">Dampak:</p>
                                <ul style="margin:10px 0 0 20px; padding:0; color:#374151;">
                                    <li>Semua data akun Anda telah dihapus.</li>
                                    <li>Siswa yang terhubung dengan akun Anda juga dihapus.</li>
                                </ul>
                            </div>

                            <p>Jika Anda merasa ini adalah kesalahan atau memiliki pertanyaan lebih lanjut, silakan segera hubungi tim VRaintomy untuk klarifikasi.</p>

                            <p style="margin-top:30px;">Salam hormat,<br>
                            <strong>Tim VRaintomy</strong></p>
                        </td>
                    </tr>

                    <!-- Footer -->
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