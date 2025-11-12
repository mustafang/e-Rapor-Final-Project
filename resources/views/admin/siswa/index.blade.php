@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Siswa</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('siswas.create') }}" class="btn btn-primary mb-3">Tambah Siswa</a>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>TTL</th>
                <th>Jenis Kelamin</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($siswas as $siswa)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $siswa->nama }}</td>
                    <td>{{ $siswa->kelas->nama ?? '-' }}</td> {{-- Fix nama kelas --}}
                    <td>
                        {{ $siswa->temlahir ?? '-' }}, 
                        {{ $siswa->tanglahir ? \Carbon\Carbon::parse($siswa->tanglahir)->format('d-m-Y') : '-' }}
                    </td>
                    <td>
                        @if ($siswa->jenis_kelamin === 'L')
                            Laki-laki
                        @elseif ($siswa->jenis_kelamin === 'P')
                            Perempuan
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('siswas.edit', $siswa->id_siswa) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('siswas.destroy', $siswa->id_siswa) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus?')" type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
