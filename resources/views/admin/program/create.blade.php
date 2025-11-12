@extends('layouts.app') {{-- Ganti sesuai layout utama kamu --}}

@section('content')
<div class="container">
    <h1>Tambah Program</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('programs.store') }}" method="POST">
        @csrf
        <div>
            <label>Nama Program</label><br>
            <input type="text" name="program" value="{{ old('program') }}" required>
        </div>

        <br>
        <button type="submit">Simpan</button>
        <a href="{{ route('programs.index') }}">Kembali</a>
    </form>
</div>
@endsection
