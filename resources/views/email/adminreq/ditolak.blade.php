<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Permintaan Admin Ditolak</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: #e53935;
            color: #fff;
            text-align: center;
            padding: 20px;
        }
        .content {
            padding: 25px;
            color: #333;
            line-height: 1.6;
        }
        .highlight {
            color: #e53935;
            font-weight: bold;
        }
        .info-box {
            background: #fff3f3;
            border-left: 4px solid #e53935;
            padding: 10px;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            padding: 15px;
            font-size: 12px;
            color: #777;
            background: #f9f9f9;
        }
        .caps{
            text-transform: uppercase;
        }
    </style>
</head> `
<body>
    <div class="container">
        <div class="header">
            <h2> Permintaan Admin Ditolak </h2>
        </div>
        <div class="content">
            <p>Halo <strong class="caps">{{ $req->nama_guru }}</strong>,</p>
            <p>Permintaan Anda untuk menjadi admin di sekolah <strong>{{ $req->sekolah }}</strong> telah 
                <span class="highlight">ditolak</span>.
            </p>
            
            <div class="info-box">
                <p>Silakan hubungi pihak VRaintomy atau superadmin untuk informasi lebih lanjut mengenai alasan penolakan.</p>
            </div>
            
            <p>Kami tetap menghargai kontribusi Anda dan berharap Anda terus aktif mendukung kegiatan pembelajaran interaktif melalui platform ini.</p>
            <p>Terima kasih.</p>
        </div>
        <div class="footer">
            &copy; 2026 Tim VRaintomy
        </div>
    </div>
</body>
</html>