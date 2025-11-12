@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Selamat datang, {{ Auth::user()->nama }}!</h5>
                    <p class="card-text">Silakan gunakan sidebar kiri untuk melihat hasil nilai siswa dan lainnya.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
