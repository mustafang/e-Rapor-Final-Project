<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapor - {{ $siswa->nama }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        .legend { margin-top: 20px; border: 1px solid #ddd; padding: 10px; background-color: #f9f9f9; }
        .legend h4 { margin-top: 0; }
        .legend-item { display: inline-block; margin-right: 20px; }
    </style>
</head>
<body>
    <div>
        <h2>Laporan Nilai Siswa</h2>
        <p>Nama: {{ $siswa->nama }}</p>
        <p>Kelas: {{ $siswa->kelas->nama ?? '-' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis Penilaian</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswa->nilais as $i => $n)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $n->penilaian->keterangan ?? '-' }}</td>
                    <td>{{ $n->nilai }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($siswa->nilais->whereNotNull('feedback')->count() > 0)
    <div class="mt-4">
        <h4>Catatan:</h4>
        <p>{{ $siswa->nilais->whereNotNull('feedback')->first()->feedback }}</p>
    </div>
    @endif
    
    <div class="legend">
        <h4>Keterangan Nilai:</h4>
        <div class="legend-item"><strong>A+</strong> = Outstanding</div>
        <div class="legend-item"><strong>A</strong> = Excellent</div>
        <div class="legend-item"><strong>B+</strong> = Good</div>
        <div class="legend-item"><strong>B</strong> = Satisfactory</div>
    </div>
</body>
</html>