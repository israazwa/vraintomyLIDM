<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Posttest</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            color: #2d3748;
            padding: 30px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 40px;
            max-width: 650px;
            margin: auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1 {
            color: #2b6cb0;
            font-size: 24px;
            margin-bottom: 10px;
        }
        .nilai-box {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin: 20px 0;
        }
        .nilai-box p {
            font-size: 22px;
            font-weight: bold;
            margin: 0;
        }
        .feedback {
            font-size: 16px;
            margin: 15px 0;
        }
        .footer {
            margin-top: 30px;
            font-size: 13px;
            color: #718096;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background-color: #2b6cb0;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #2c5282;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Halo, {{ $user->name }}</h1>
        <p>Terima kasih telah menyelesaikan <strong>Posttest</strong> pada <em>{{ $tanggal }}</em>.</p>

        <div class="nilai-box">
            <p>Nilai Posttest Anda: {{ $nilai }}</p>
        </div>

        <div class="feedback">
            @if ($nilai < 25)
                <p style="color:#e53e3e;">Nilai Anda masih sangat rendah. Jangan berkecil hati, ini kesempatan untuk memperbaiki pemahaman setelah belajar.</p>
            @elseif ($nilai < 50)
                <p style="color:#dd6b20;">Nilai Anda belum memuaskan. Tetap semangat, terus berusaha dan tingkatkan pemahaman Anda.</p>
            @elseif ($nilai < 75)
                <p style="color:#d69e2e;">Nilai Anda cukup baik. Pertahankan usaha yang sudah dilakukan dan jangan ragu untuk memperdalam materi.</p>
            @else
                <p style="color:#38a169;">Selamat atas pencapaian ini, hasil belajar Anda sudah sangat baik!</p>
            @endif
        </div>

        <p>Nilai Anda telah terekam dalam sistem. Jika ada kendala atau ingin mengulang, silakan hubungi admin sekolah <strong>{{ $user->sekolah->nama_sekolah ?? 'Anda' }}</strong>.</p>

        <a href="{{ route('home') }}" class="btn">Kembali ke VRaintomy</a>

        <div class="footer">
            <p>Email ini dikirim otomatis oleh sistem VRaintomy.</p>
            <p>&copy; 2026 VRaintomy Team</p>
        </div>
    </div>
</body>
</html>