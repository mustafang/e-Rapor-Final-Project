@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Program Keahlian</h1>

    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title">{{ $program->program }}</h5>
            <p class="card-text">ID: {{ $program->id }}</p>
        </div>
    </div>

    <a href="{{ route('programs.index') }}" class="btn btn-secondary mt-3">← Kembali ke Daftar</a>
</div>
@endsection
