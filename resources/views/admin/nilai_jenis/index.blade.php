@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Jenis Nilai</h1>

    @if(session('success'))
        <div class="alert alert-success mt-2">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('jenis_nilais.create') }}" class="btn btn-primary my-3">+ Tambah Jenis Nilai</a>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Tipe</th>
                <th>Keterangan</th>
                <th>Bobot (%)</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jenisNilais as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->tipe }}</td>
                    <td>{{ $item->keterangan }}</td>
                    <td>{{ $item->bobot }}</td>
                    <td>
                        <a href="{{ route('jenis_nilais.edit', $item->id_jenisnilai) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('jenis_nilais.destroy', $item->id_jenisnilai) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin ingin hapus?')" type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data jenis nilai.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
