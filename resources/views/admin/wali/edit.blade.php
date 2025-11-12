@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary">Edit Wali Murid</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.wali.update', $wali->id_walimurid) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="nama">Nama Wali</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $wali->nama) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="email">Email Wali</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $wali->email) }}" required>
        </div>

        <div class="form-group mb-3">
            <label for="no_hp">Nomor HP</label>
            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $wali->no_hp) }}">
        </div>

        <div class="form-group mb-3">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" class="form-control">{{ old('alamat', $wali->alamat) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('admin.wali.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
