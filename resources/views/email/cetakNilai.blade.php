<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Nilai Siswa</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            margin: 30px;
            color: #000;
        }
        .kop {
            display: flex;
            align-items: center;       /* sejajarkan vertikal */
            justify-content: space-between; /* kiri dan kanan */
            margin-bottom: 15px;
        }
        .kop .left {
            text-align: left;
        }
        .kop .right {
            text-align: right;
            font-weight: bold;
        }
        .kop .logo img {
            width: 90px;
            height: 90px;
        }
        .kop .title {
            font-size: 20pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .line {
            border-top: 2px solid #000;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #ddd;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11pt;
        }
    </style>
</head>
<body>
<div class="kop">
    <div class="left">
        <h3 style="margin:0;">VRAINTOMY</h3>
        <p style="margin:0;">Vraintomy, platform pembelajaran otak</p>
    </div>
    <div class="right">
        <p style="margin:0;">Admin: {{ Auth::user()->name }}</p>
    </div>
</div>
    <div class="line"></div>

    <h3 style="text-align:center; margin-bottom:10px;">LAPORAN NILAI SISWA</h3>
    <p style="text-align:center; font-weight:bold;">
        {{ Str::upper(Auth::user()->sekolah->nama_sekolah) }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Email</th>
                <th>Nilai Pretest</th>
                <th>Nilai Posttest</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hasilTests as $index => $hasil)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="text-align:left;">{{ $hasil->user->name }}</td>
                    <td style="text-align:left;">{{ $hasil->user->email }}</td>
                    <td>{{ $hasil->nilai_pretest ?? '-' }}</td>
                    <td>{{ $hasil->nilai_posttest ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
    </div>
</body>
</html>