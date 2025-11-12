@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h2 class="mb-4 text-primary">
        <i class="fas fa-clipboard-check mr-2"></i>Input Nilai: {{ $student->nama }}
    </h2>

    {{-- Tampilkan error validasi jika ada --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Simpan Nilai --}}
    <form action="{{ route('teacher.nilai.store') }}" method="POST">
        @csrf
        <input type="hidden" name="student_id" value="{{ $student->id_siswa }}">

        <div class="card shadow mb-4">
            <div class="card-body">
                @forelse ($penilaians as $penilaian)
                    <div class="mb-4">
                        <label class="font-weight-bold">{{ $penilaian->keterangan ?? 'Jenis Penilaian' }}</label>

                        {{-- Input Nilai --}}
                        <div class="form-group mt-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" 
                                       name="nilai[{{ $penilaian->id_jenisnilai }}]" 
                                       id="nilai_{{ $penilaian->id_jenisnilai }}_A+" 
                                       value="A+" 
                                       {{ old('nilai.' . $penilaian->id_jenisnilai) == 'A+' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="nilai_{{ $penilaian->id_jenisnilai }}_A+">A+</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" 
                                       name="nilai[{{ $penilaian->id_jenisnilai }}]" 
                                       id="nilai_{{ $penilaian->id_jenisnilai }}_A" 
                                       value="A" 
                                       {{ old('nilai.' . $penilaian->id_jenisnilai) == 'A' ? 'checked' : '' }}>
                                <label class="form-check-label" for="nilai_{{ $penilaian->id_jenisnilai }}_A">A</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" 
                                       name="nilai[{{ $penilaian->id_jenisnilai }}]" 
                                       id="nilai_{{ $penilaian->id_jenisnilai }}_B+" 
                                       value="B+" 
                                       {{ old('nilai.' . $penilaian->id_jenisnilai) == 'B+' ? 'checked' : '' }}>
                                <label class="form-check-label" for="nilai_{{ $penilaian->id_jenisnilai }}_B+">B+</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" 
                                       name="nilai[{{ $penilaian->id_jenisnilai }}]" 
                                       id="nilai_{{ $penilaian->id_jenisnilai }}_B" 
                                       value="B" 
                                       {{ old('nilai.' . $penilaian->id_jenisnilai) == 'B' ? 'checked' : '' }}>
                                <label class="form-check-label" for="nilai_{{ $penilaian->id_jenisnilai }}_B">B</label>
                            </div>
                        </div>
                    </div>
                    <hr>
                @empty
                    <p class="text-muted">Tidak ada jenis penilaian yang tersedia.</p>
                @endforelse

                {{-- Feedback --}}
                <div class="mt-4">
                    <label class="font-weight-bold">Catatan</label>
                    <textarea name="feedback" class="form-control" rows="3">{{ old('feedback') }}</textarea>
                </div>

                {{-- Tombol --}}
                <div class="mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                    <a href="{{ route('teacher.nilai.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </form>

</div>
@endsection
