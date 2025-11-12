@extends('layouts.guest')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-body p-5">
                <h3 class="text-center text-success mb-4">
                    <i class="fas fa-chalkboard-teacher me-2"></i>Login Guru
                </h3>

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('teacher.login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">📧 Email</label>
                        <input type="email" name="email" id="email" class="form-control" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">🔐 Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
