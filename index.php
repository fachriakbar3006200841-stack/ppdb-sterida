<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB STERIDA | SMK PGRI 2 Ponorogo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand brand-lockup fw-bold" href="index.php">
    <span class="brand-logo">
        <img src="assets/images/logo-sekolah.png" alt="Logo SMK PGRI 2 Ponorogo">
    </span>
    <span class="brand-name">STERIDA<span>.</span></span>
</a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link active" href="#beranda">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#jurusan">Program Keahlian</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#informasi">Informasi</a>
                </li>
                <li class="nav-item">
                    <a href="formulir.php" class="btn btn-register">Daftar Sekarang</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<header class="hero" id="beranda">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-7">
                <div class="hero-label">
                    PENERIMAAN PESERTA DIDIK BARU
                </div>

                <h1>
                    Mulai Masa Depanmu
                    <span>Bersama STERIDA.</span>
                </h1>

                <p class="hero-description">
                    Bergabunglah bersama SMK PGRI 2 Ponorogo.
                    Kembangkan potensi, keterampilan, dan kreativitasmu
                    melalui pendidikan kejuruan yang berorientasi pada masa depan.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="formulir.php" class="btn btn-primary-custom">
                        Daftar Sekarang <span>→</span>
                    </a>
                    <a href="#jurusan" class="btn btn-outline-custom">
                        Jelajahi Jurusan
                    </a>
                </div>

                <div class="hero-bottom mt-5">
                    <div>
                        <strong>RPL</strong>
                        <small>Rekayasa Perangkat Lunak</small>
                    </div>
                    <div>
                        <strong>TKJ</strong>
                        <small>Teknik Komputer dan Jaringan</small>
                    </div>
                    <div>
                        <strong>SMK</strong>
                        <small>Siap Menghadapi Masa Depan</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-visual">
                    <div class="visual-card">
                        <div class="visual-number">02</div>
                        <div class="visual-line"></div>
                        <h3>Build Your<br>Future.</h3>
                        <p>Learn Today, Lead Tomorrow.</p>
                        <div class="visual-circle">S</div>
                    </div>
                    <div class="floating-tag">PPDB STERIDA</div>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="section-jurusan" id="jurusan">
    <div class="container py-5">
        <div class="section-heading text-center">
            <span>PROGRAM KEAHLIAN</span>
            <h2>Pilih Jalan Masa Depanmu</h2>
            <p>Dua program keahlian untuk membangun kompetensi dan kreativitas.</p>
        </div>

        <div class="row g-4 mt-3">
            <div class="col-md-6">
                <div class="major-card">
                    <div class="major-code">01 / RPL</div>
                    <h3>Rekayasa Perangkat Lunak</h3>
                    <p>
                        Pelajari pemrograman, pengembangan website,
                        aplikasi, database, dan teknologi digital.
                    </p>
                    <a href="formulir.php">Pilih jurusan →</a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="major-card">
                    <div class="major-code">02 / TKJ</div>
                    <h3>Teknik Komputer dan Jaringan</h3>
                    <p>
                        Pelajari komputer, jaringan, konfigurasi,
                        infrastruktur, dan teknologi komunikasi.
                    </p>
                    <a href="formulir.php">Pilih jurusan →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="information-section" id="informasi">
    <div class="container py-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span>INFORMASI PENDAFTARAN</span>
                <h2>Langkah Pertama Menuju Masa Depan Dimulai di Sini.</h2>
                <p>
                    Isi formulir pendaftaran secara online dengan
                    data yang benar dan lengkap.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="formulir.php" class="btn btn-primary-custom">
                    Mulai Pendaftaran →
                </a>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container py-4 d-flex flex-wrap justify-content-between gap-2">
        <strong>STERIDA.</strong>
        <span>SMK PGRI 2 Ponorogo</span>
        <span>© 2026 PPDB STERIDA</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
