@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary">Cek Nilai Anak</h2>

    <form method="GET" action="{{ route('wali.nilai.index') }}" class="mb-4">
        <div class="row g-2 align-items-center">
                <div class="col-auto">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Siswa" value="{{ request('nama') }}" required>
                </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Cek Nilai</button>
            </div>
        </div>
    </form>


    @if (isset($student))
        <div class="card mb-4">
            <div class="card-body">
                <h5>Nama: {{ $student->nama }}</h5>
                <p>Kelas: {{ $student->kelas->nama ?? '-' }}</p>
            </div>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Jenis Penilaian</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($student->nilais as $nilai)
                    <tr>
                        <td>{{ $nilai->penilaian->keterangan ?? '[Tidak ada nama jenis]' }}</td>
                        <td>{{ $nilai->nilai }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2">Belum ada nilai tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @elseif(request()->filled('id_siswa'))
        <div class="alert alert-danger">Siswa tidak ditemukan atau nama tidak cocok.</div>
    @endif
</div>
@endsection
