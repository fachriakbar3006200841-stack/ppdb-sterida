<?php
session_start();

if (!isset($_SESSION["ppdb_berhasil"])) {
    header("Location: index.php");
    exit;
}

$data = $_SESSION["ppdb_berhasil"];

function e($nilai)
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Berhasil | PPDB STERIDA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand brand-lockup fw-bold" href="index.php">
            <span class="brand-logo">
                <img src="assets/images/logo-sekolah.png" alt="Logo SMK PGRI 2 Ponorogo">
            </span>
            <span class="brand-name">STERIDA<span>.</span></span>
        </a>
    </div>
</nav>

<main class="form-page py-5">
    <div class="container">
        <div class="form-card mx-auto text-center">

            <div class="mb-4">
                <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center"
                     style="width:85px;height:85px">
                    <span class="text-success fs-1">&#10003;</span>
                </div>
            </div>

            <span class="confirmation-label">PPDB SMK PGRI 2 PONOROGO</span>

            <h1 class="mt-3 mb-3" style="color:var(--dark)">
                Pendaftaran Berhasil!
            </h1>

            <p class="text-secondary">
                Terima kasih telah melakukan pendaftaran.
                Data Anda berhasil disimpan ke sistem PPDB STERIDA.
            </p>

            <div class="summary-grid text-start my-4">
                <div class="summary-item">
                    <small>Nomor Pendaftaran</small>
                    <strong><?= e($data["id"]) ?></strong>
                </div>

                <div class="summary-item">
                    <small>Nama Lengkap</small>
                    <strong><?= e($data["nama"]) ?></strong>
                </div>

                <div class="summary-item">
                    <small>NISN</small>
                    <strong><?= e($data["nisn"]) ?></strong>
                </div>

                <div class="summary-item">
                    <small>Jurusan Pilihan</small>
                    <strong><?= e($data["jurusan"]) ?></strong>
                </div>

                <div class="summary-item" style="grid-column:1/-1">
                    <small>Tanggal Pendaftaran</small>
                    <strong><?= e($data["tanggal_daftar"]) ?></strong>
                </div>
            </div>

            <a href="index.php" class="btn btn-primary-custom w-100">
                Kembali ke Beranda
            </a>

        </div>
    </div>
</main>

</body>
</html>