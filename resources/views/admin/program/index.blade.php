@extends('layouts.app') {{-- Ganti sesuai layout utama kamu --}}

@section('content')
<div class="container">
    <h1>Daftar Program</h1>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <a href="{{ route('programs.create') }}" class="btn btn-primary">Tambah Program</a>
    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Program</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($programs as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->program }}</td>
                    <td>
                        <a href="{{ route('programs.edit', $item->id_program) }}">Edit</a> |
                        <form action="{{ route('programs.destroy', $item->id_program) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
