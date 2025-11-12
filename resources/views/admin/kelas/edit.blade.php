@extends('layouts.app') {{-- Ganti sesuai layout utama kamu --}}

@section('content')
<div class="container">
    <h1>Edit Kelas</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kelas.update', $kelas->id_kelas) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Kelas</label><br>
            <input type="text" name="nama" value="{{ old('nama', $kelas->nama) }}" required>
        </div>

        <div>
            <label>Tipe Kelas</label><br>
            <input type="text" name="kelas" value="{{ old('kelas', $kelas->kelas) }}">
        </div>

        <div>
            <label>KKM</label><br>
            <input type="number" name="kkm" value="{{ old('kkm', $kelas->kkm) }}">
        </div>

        <br>
        <button type="submit">Update</button>
        <a href="{{ route('kelas.index') }}">Kembali</a>
    </form>
</div>
@endsection
