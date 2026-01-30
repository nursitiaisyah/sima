<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">
            <div class="sb-sidenav-menu-heading">Core</div>
            <a class="nav-link" href="{{ url('/') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                Dashboard
            </a>

            <div class="sb-sidenav-menu-heading">Master Data</div>

            <a class="nav-link" href="{{ route('fakultas.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-university"></i></div>
                <span>Fakultas</span>
            </a>

            <a class="nav-link" href="{{ route('jurusan.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-graduation-cap"></i></div>
                <span>Jurusan</span>
            </a>

            <a class="nav-link" href="{{ route('matakuliah.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                <span>Matakuliah</span>
            </a>

            <a class="nav-link" href="{{ route('tahun_akademik.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-calendar-alt"></i></div> <span>Tahun Akademik</span>
            </a>

            <a class="nav-link" href="{{ route('pengampu.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-chalkboard-teacher"></i></div> <span>Pengampu</span>
            </a>

            <a class="nav-link" href="{{ route('krs.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-file-signature"></i></div> <span>KRS</span>
            </a>

            <a class="nav-link" href="{{ route('nilai.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-chart-line"></i></div>
                <span>Nilai</span>
            </a>

            <div class="sb-sidenav-menu-heading">Civitas</div>

            <a class="nav-link" href="{{ route('dosen.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                <span>Dosen</span>
            </a>

            <a class="nav-link" href="{{ route('mahasiswa.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-user-graduate"></i></div>
                <span>Mahasiswa</span>
            </a>



        </div>
    </div>
    <div class="sb-sidenav-footer">
        <div class="small">Logged in as:</div>
        {{ Auth::user()->name ?? 'Administrator' }}
    </div>
</nav>
