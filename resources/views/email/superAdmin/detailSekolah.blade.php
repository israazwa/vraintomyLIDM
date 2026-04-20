<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Detail Sekolah {{ strtoupper($school->nama_sekolah) }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            border-bottom: 1px solid #ccc; 
            padding-bottom: 10px; 
            margin-bottom: 20px;
        }
        .logo { height: 50px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #eee; }
        .footer { margin-top: 30px; text-align: right; font-size: 11px; color: #555; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header" style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #ccc; padding-bottom:10px; margin-bottom:20px;">
        <!-- Kiri: Logo + VRAINTOMY -->
        <div style="display:flex; align-items:center; gap:10px;">
            <img src="{{ public_path('logo.png') }}" alt="Logo Vraintomy" style="height:50px;">
            <span style="font-weight:bold; font-size:16px; letter-spacing:1px;">VRAINTOMY</span>
        </div>

        <!-- Kanan: Detail Sekolah -->
        <div style="text-align:right; font-size:14px;">
            Detail Sekolah<br>
            <strong>{{ strtoupper($school->nama_sekolah) }}</strong>
        </div>
    </div>
    <p>Jumlah Chat: {{ $chatsCount }}</p>

    @if($school->admins->count() > 0)
        <p>Admin:</p>
        <ul>
            @foreach($school->admins as $admin)
                <li>{{ $admin->name }} ({{ $admin->email }})</li>
            @endforeach
        </ul>
    @endif

    <table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Pretest</th>
            <th>Tanggal Pretest</th>
            <th>Posttest</th>
            <th>Tanggal Posttest</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($students as $student)
            @php
                $test = $tests->where('user_id', $student->id)->first();
            @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $test->nilai_pretest ?? '-' }}</td>
                <td>
                    @if(!empty($test?->nilai_pretest))
                        {{ \Carbon\Carbon::parse($test->created_at)->timezone(config('app.timezone'))->format('d M Y H:i') }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $test->nilai_posttest ?? '-' }}</td>
                <td>
                    @if(!empty($test?->nilai_posttest))
                        {{ \Carbon\Carbon::parse($test->updated_at)->timezone(config('app.timezone'))->format('d M Y H:i') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

    <!-- Footer -->
    <div class="footer">
        Dicetak pada: {{ \Carbon\Carbon::now()->timezone(config('app.timezone'))->format('d M Y H:i') }}
    </div>
</body>
</html>