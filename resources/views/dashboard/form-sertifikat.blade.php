@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary">Download Sertifikat</h2>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('wali.download.sertifikat.cetak') }}">
        <div class="mb-3">
            <label>Nama di Sertifikat</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Download Sertifikat</button>
    </form>
</div>
@endsection
