<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/teacher/dashboard">
        <div class="sidebar-brand-icon">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div class="sidebar-brand-text mx-3">e-Rapor Guru</div>
    </a>

    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link" href="{{ url('/teacher/nilai') }}">
            📝 <span class="ml-2">Input Nilai</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ url('/teacher/siswa') }}">
            👨‍🎓 <span class="ml-2">Data Siswa</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

</ul>
