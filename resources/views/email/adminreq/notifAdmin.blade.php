<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Permintaan Admin Baru</title>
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
            background: #2196F3;
            color: #fff;
            text-align: center;
            padding: 20px;
        }
        .content {
            padding: 25px;
            color: #333;
            line-height: 1.6;
        }
        .info-box {
            background: #f0f8ff;
            border-left: 4px solid #2196F3;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2> Permintaan Admin Baru</h2>
        </div>
        <div class="content">
            <p>Halo Super Admin,</p>
            <p>Ada permintaan admin baru dari guru berikut:</p>
            
            <div class="info-box">
                <p><strong>Nama Guru:</strong> {{ $req->nama_guru }}</p>
                <p><strong>Email:</strong> {{ $req->email }}</p>
                <p><strong>Sekolah:</strong> {{ $req->sekolah }}</p>
            </div>
            
            <p>Mohon segera ditinjau untuk menentukan apakah permintaan ini akan <a href="{{ route('superadmin.permintaanadmin') }}">disetujui atau ditolak</a>.</p>
            <p>Terima kasih atas perhatian Anda.</p>
        </div>
        <div class="footer">
            &copy; 2026 Sistem VRAINTOMY
        </div>
    </div>
</body>
</html>