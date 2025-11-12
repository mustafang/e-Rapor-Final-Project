@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 text-primary"><i class="fas fa-comments mr-2"></i>Forum</h2>

    {{-- Form Kirim Komentar --}}
    <div class="card mb-4 shadow">
        <div class="card-body">
            <form action="{{ route('komentars.store') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Pesan</label>
                    <textarea name="pesan" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-success">Kirim</button>
            </form>
        </div>
    </div>

    {{-- Tampilkan Komentar --}}
    <div class="card shadow">
        <div class="card-body">
            @forelse($komentars as $komentar)
                <div class="mb-4 border-bottom pb-3">
                    <strong>{{ $komentar->nama }}</strong>
                    <p>{{ $komentar->pesan }}</p>

                    @if($komentar->balasan)
                        <div class="alert alert-info mt-2">
                            <strong>Admin Balas:</strong><br>
                            {{ $komentar->balasan }}
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-muted">Belum ada komentar.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
