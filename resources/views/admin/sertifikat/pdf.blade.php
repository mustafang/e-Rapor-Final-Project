<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sertifikat</title>
    <style>
        body {
            text-align: center;
            font-family: 'Times New Roman', serif;
            background-image: url(''); /* Bisa tambahkan background sertifikat */
            background-size: cover;
        }
        .container {
            margin-top: 100px;
            padding: 40px;
            border: 10px solid #333;
        }
        h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }
        h2 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        p {
            font-size: 18px;
        }
        .signature {
            margin-top: 50px;
            text-align: right;
            margin-right: 60px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>SERTIFIKAT PENGHARGAAN</h1>
        <p>Diberikan kepada</p>
        <h2>{{ $sertifikat->nama }}</h2>
        <p>Atas partisipasi dan pencapaian dalam kegiatan akademik</p>
        <p><strong>Kelas: {{ $sertifikat->kelas->nama }}</strong></p>
        <br><br>
        <p>Semoga terus berkembang dan berprestasi!</p>

        <div class="signature">
            <p><strong>Kepala Sekolah</strong></p>
            <p>{{ \Carbon\Carbon::now()->format('d F Y') }}</p>
        </div>
    </div>
</body>
</html>
