<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sertifikat - {{ $sertifikat->nama }}</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        .box { border: 3px solid #000; padding: 50px; }
        h1 { font-size: 28px; margin-bottom: 10px; }
        h2 { font-size: 24px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="box">
        <h1>SERTIFIKAT PENGHARGAAN</h1>
        <p>Diberikan kepada:</p>
        <h2>{{ $sertifikat->nama }}</h2>
        <p>Atas prestasi dan partisipasinya sebagai siswa</p>
        <p>Tanggal: {{ \Carbon\Carbon::parse($sertifikat->created_at)->translatedFormat('d F Y') }}</p>
        <br><br>
        <p><strong>Kepala Sekolah</strong></p>
    </div>
</body>
</html>
