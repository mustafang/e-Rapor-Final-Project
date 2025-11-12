@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary">Daftar Wali Murid</h2>

    <a href="{{ route('admin.wali.create') }}" class="btn btn-success mb-3">+ Tambah Wali Murid</a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($data->isEmpty())
        <div class="alert alert-info">Belum ada data wali murid.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $wali)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $wali->nama }}</td>
                            <td>{{ $wali->email }}</td>
                            <td>{{ $wali->no_hp ?? '-' }}</td>
                            <td>{{ $wali->alamat ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.wali.edit', $wali->id_walimurid) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin.wali.destroy', $wali->id_walimurid) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus wali ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
