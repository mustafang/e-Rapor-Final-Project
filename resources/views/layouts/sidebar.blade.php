<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
        <div class="sidebar-brand-icon">
             <img src="/img/KN_icon.png" alt="KodingNext Icon" style="width: 40px; height: auto;">
        </div>
        <div class="sidebar-brand-text mx-3">e-Rapor</div>
    </a>

    <hr class="sidebar-divider my-0">

    {{-- ========================= --}}
    {{-- MENU UNTUK ADMIN --}}
    {{-- ========================= --}}
    @if(Auth::guard('admin')->check())
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">🏠 <span class="ml-2">Dashboard</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('kelas.index') }}">🏫 <span class="ml-2">Kelola Kelas</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('teachers.index') }}">👨‍🏫 <span class="ml-2">Kelola Guru</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.wali.index') }}">🧑‍🤝‍🧑 <span class="ml-2">Kelola Wali</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('siswas.index') }}">👨‍🎓 <span class="ml-2">Kelola Siswa</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('jenis_nilais.index') }}">📌 <span class="ml-2">Jenis Nilai</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/wali/download/report') }}">📥 <span class="ml-2">Rapor</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.sertifikats.index') }}">🎖️ <span class="ml-2">Sertifikat</span></a></li>
    @endif

    {{-- ========================= --}}
    {{-- MENU UNTUK GURU --}}
    {{-- ========================= --}}
    @if(Auth::guard('teacher')->check())
        <li class="nav-item"><a class="nav-link" href="{{ route('teacher.dashboard') }}">🏠 <span class="ml-2">Dashboard</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('jenis_nilais.index') }}">📌 <span class="ml-2">Jenis Nilai</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/teacher/nilai') }}">📝 <span class="ml-2">Input Nilai</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/teacher/siswa') }}">👨‍🎓 <span class="ml-2">Data Siswa</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/wali/download/report') }}">📥 <span class="ml-2">Rapor</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('komentars.index') }}">💬 <span class="ml-2">Forum</span></a></li>
    @endif

    {{-- ========================= --}}
    {{-- MENU UNTUK WALI --}}
    {{-- ========================= --}}
    @if(Auth::guard('wali')->check())
        <li class="nav-item"><a class="nav-link" href="{{ route('wali.dashboard') }}">🏠 <span class="ml-2">Dashboard</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('wali.nilai.index') }}">📈 <span class="ml-2">Lihat Nilai</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('komentars.index') }}">💬 <span class="ml-2">Forum</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/wali/download/report') }}">📥 <span class="ml-2">Unduh Rapor</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/wali/download/sertifikat') }}">🏅 <span class="ml-2">Unduh Sertifikat</span></a></li>
    @endif

    <hr class="sidebar-divider d-none d-md-block">

</ul>
