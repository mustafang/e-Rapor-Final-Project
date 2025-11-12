@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Sertifikat Siswa</h1>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <a href="{{ route('sertifikats.create') }}" class="btn btn-primary mb-3">Buat Sertifikat Baru</a>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Nama di Sertifikat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sertifikats as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->siswa->nama ?? '-' }}</td>
                    <td>{{ $item->kelas->nama ?? '-' }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>
                        <a href="{{ route('admin.sertifikats.download', $item->id_sertif) }}" class="btn btn-sm btn-success" target="_blank">
                            Download PDF
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
