@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2 class="mb-4 text-primary"><i class="fas fa-pen-nib mr-2"></i>Daftar Siswa - Input Nilai</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
                    <tr class="text-center">
                        <th width="50">No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Nilai Terkini</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $siswa)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $siswa->nama }}</td>
                            <td>{{ $siswa->kelas->nama ?? '-' }}</td>
                            <td>
                                @forelse ($siswa->nilais as $n)
                                    <div>
                                        <strong>{{ $n->penilaian->nama ?? 'N/A' }}:</strong> {{ $n->nilai }}
                                    </div>
                                @empty
                                    <span class="text-muted">Belum ada nilai</span>
                                @endforelse
                            </td>
                            <td class="text-center">
                                <a href="{{ route('teacher.nilai.create', $siswa->id_siswa) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Input
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
