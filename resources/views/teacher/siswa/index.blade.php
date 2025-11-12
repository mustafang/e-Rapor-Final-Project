@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary"><i class="fas fa-users mr-2"></i>Data Siswa</h2>

    <div class="card shadow">
        <div class="card-body">
            @if($siswas->isEmpty())
                <p class="text-muted">Tidak ada data siswa.</p>
            @else
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIS</th>
                            <th>Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($siswas as $siswa)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>{{ $siswa->nis }}</td>
                                <td>{{ $siswa->kelas->nama ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
