@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary">📄 Download Rapor Siswa</h2>

    {{-- Tampilkan error jika ada --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('wali.download.rapor') }}">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Siswa</label>
            <input type="text" id="nama" name="nama" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fas fa-file-download me-1"></i> Download Rapor
        </button>
    </form>
</div>
@endsection
