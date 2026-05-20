<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="/">
            <i class="bi bi-mortarboard-fill"></i>
            <span>SIAK PNP</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">
                        <i class="bi bi-house-door me-1"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('mahasiswa*') || Request::is('mahasiswa-create') ? 'active' : '' }}" href="/mahasiswa">
                        <i class="bi bi-people me-1"></i> Mahasiswa
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('dosen*') ? 'active' : '' }}" href="/dosen">
                        <i class="bi bi-person-badge me-1"></i> Dosen
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ Request::is('prodi*') ? 'active' : '' }}" href="/prodi">
                        <i class="bi bi-book me-1"></i> Prodi
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>