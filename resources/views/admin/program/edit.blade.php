@extends('layouts.app') {{-- Ganti sesuai layout utama kamu --}}

@section('content')
<div class="container">
    <h1>Edit Program</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('programs.update', $program->id_program) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Program</label><br>
            <input type="text" name="program" value="{{ old('program', $program->program) }}" required>
        </div>

        <br>
        <button type="submit">Update</button>
        <a href="{{ route('programs.index') }}">Kembali</a>
    </form>
</div>
@endsection
