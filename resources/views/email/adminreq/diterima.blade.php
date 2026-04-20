<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Permintaan Admin Disetujui</title>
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
            background: #4CAF50;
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
            color: #4CAF50;
            font-weight: bold;
        }
        .code-box {
            background: #f0f0f0;
            border-left: 4px solid #4CAF50;
            padding: 10px;
            margin: 15px 0;
            font-family: monospace;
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
</head>
<body>
    <div class="container">
        <div class="header">
            <h2> Permintaan Admin Disetujui </h2>
        </div>
        <div class="content">
            <p>Halo <strong class="caps">{{ $req->nama_guru }}</strong>,</p>
            <p>Permintaan Anda untuk menjadi admin dari  <strong>{{ $req->sekolah }}</strong> telah 
                <span class="highlight">disetujui</span>.
            </p>
            <div class="code-box">
                <p><strong>KODE UNIK SEKOLAH:</strong> {{ $kode_unik }}</p>
            </div>
            <p>Silakan login pada halaman login untuk menggunakan hak akses admin Anda atau <a href="{{ route('admin.login') }}">klik disini</a></p>
            <div class="code-box">
                <p><strong>Email:</strong> {{ $req->email }}</p>
                <p><strong>Password:</strong> {{ $req->catatan }}</p>
            </div>
            
            <p>Terima kasih atas partisipasi Anda.</p>
        </div>
        <div class="footer">
            &copy; 2026 Tim VRaintomy
        </div>
    </div>
</body>
</html>