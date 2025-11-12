@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Jenis Nilai</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jenis_nilais.update', $jenisNilai->id_jenisnilai) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="id_siswa" class="form-label">Siswa</label>
            <select name="id_siswa" class="form-select" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach ($siswas as $siswa)
                    <option value="{{ $siswa->id_siswa }}" {{ $jenisNilai->id_siswa == $siswa->id_siswa ? 'selected' : '' }}>{{ $siswa->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="tipe" class="form-label">Tipe</label>
            <input type="text" name="tipe" class="form-control" value="{{ old('tipe', $jenisNilai->tipe) }}" required>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan', $jenisNilai->keterangan) }}">
        </div>

        <div class="mb-3">
            <label for="bobot" class="form-label">Bobot (%)</label>
            <input type="number" name="bobot" class="form-control" value="{{ old('bobot', $jenisNilai->bobot) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('jenis_nilais.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
