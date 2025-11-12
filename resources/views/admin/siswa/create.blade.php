@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Siswa</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('siswas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama</label><br>
            <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
        </div>

        <div class="mb-3">
            <label>Tempat Lahir</label><br>
            <input type="text" name="temlahir" class="form-control" value="{{ old('temlahir') }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Lahir</label><br>
            <input type="date" name="tanglahir" class="form-control" value="{{ old('tanglahir') }}">
        </div>

        <div class="mb-3">
            <label>Jenis Kelamin</label><br>
            <select name="jenis_kelamin" class="form-control">
                <option value="">-- Pilih --</option>
                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Kelas</label><br>
            <select name="id_kelas" class="form-control" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach ($kelas as $k)
                   <option value="{{ $k->id_kelas }}" {{ old('id_kelas') == $k->id_kelas ? 'selected' : '' }}>
    {{ $k->nama }}
</option>

                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Wali Murid</label><br>
            <select name="wali_id" class="form-control">
                <option value="">-- Pilih Wali --</option>
                @foreach ($walis as $wali)
                    <option value="{{ $wali->id_walimurid }}" {{ old('wali_id') == $wali->id_walimurid ? 'selected' : '' }}>
                        {{ $wali->nama }} ({{ $wali->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <br>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('siswas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
