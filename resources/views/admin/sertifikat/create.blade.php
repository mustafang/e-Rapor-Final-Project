@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Buat Sertifikat Baru</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('sertifikats.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="id_siswa" class="form-label">Pilih Siswa</label>
            <select name="id_siswa" class="form-control" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id_siswa }}">{{ $siswa->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="id_kelas" class="form-label">Pilih Kelas</label>
            <select name="id_kelas" class="form-control" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach($kelas as $kls)
                    <option value="{{ $kls->id_kelas }}">{{ $kls->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama di Sertifikat</label>
            <input type="text" name="nama" class="form-control" placeholder="Contoh: John Doe" required>
        </div>

        <button type="submit" class="btn btn-success">Simpan Sertifikat</button>
        <a href="{{ route('sertifikats.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
