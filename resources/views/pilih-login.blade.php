@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0">
                <div class="card-body text-center">
                    <h2 class="mb-4 text-primary fw-bold">
                        👤 Pilih Login Sebagai
                    </h2>

                    <div class="row justify-content-center gy-3">
                        <div class="col-md-4">
                            <a href="{{ route('admin.login') }}" class="btn btn-outline-danger btn-lg w-100">
                                <i class="fas fa-user-shield me-2"></i> Admin
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="{{ route('teacher.login') }}" class="btn btn-outline-warning btn-lg w-100 text-dark">
                                <i class="fas fa-chalkboard-teacher me-2"></i> Guru
                            </a>
                        </div>

                        <div class="col-md-4">
                            <a href="{{ route('wali.login') }}" class="btn btn-outline-success btn-lg w-100">
                                <i class="fas fa-users me-2"></i> Wali
                            </a>
                        </div>
                    </div>

                    <p class="mt-4 text-muted" style="font-size: 0.9rem;">
                        Silakan pilih sesuai dengan peran Anda untuk melanjutkan login ke sistem.
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
