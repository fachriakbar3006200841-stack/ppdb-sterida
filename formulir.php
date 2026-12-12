<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran | PPDB STERIDA</title>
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
        <a href="index.php" class="btn btn-outline-custom">Kembali ke Beranda</a>
    </div>
</nav>

<main class="form-page py-5">
    <div class="container">
        <div class="form-heading text-center mb-4">
            <span>PPDB SMK PGRI 2 PONOROGO</span>
            <h1>Formulir Pendaftaran</h1>
            <p>Lengkapi data diri dengan benar untuk melanjutkan pendaftaran.</p>
        </div>

        <div class="form-card mx-auto">
            <div class="form-progress mb-4">
                <div class="progress-label">
                    <span>DATA CALON SISWA</span>
                    <span>WAJIB DIISI</span>
                </div>
                <div class="progress-track">
                    <div class="progress-fill"></div>
                </div>
            </div>

            <form id="formPendaftaran" action="proses/simpan.php" method="POST" novalidate>

                <h5 class="form-section-title">01. Identitas Pribadi</h5>

                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap"
                        name="nama_lengkap" maxlength="100" placeholder="Masukkan nama lengkap" required>
                    <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
                </div>

                <div class="mb-3">
                    <label for="nisn" class="form-label">NISN</label>
                    <input type="text" class="form-control" id="nisn"
                        name="nisn" maxlength="10" inputmode="numeric"
                        placeholder="Masukkan 10 digit NISN" required>
                    <div class="invalid-feedback">NISN harus terdiri dari tepat 10 angka.</div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                        <input type="text" class="form-control" id="tempat_lahir"
                            name="tempat_lahir" maxlength="50" placeholder="Kota kelahiran" required>
                        <div class="invalid-feedback">Tempat lahir wajib diisi.</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control" id="tanggal_lahir"
                            name="tanggal_lahir" required>
                        <div class="invalid-feedback">Tanggal lahir wajib diisi.</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Jenis Kelamin</label>
                    <div class="gender-options">
                        <label class="gender-option">
                            <input type="radio" name="jenis_kelamin" value="Laki-laki" required>
                            <span>Laki-laki</span>
                        </label>
                        <label class="gender-option">
                            <input type="radio" name="jenis_kelamin" value="Perempuan" required>
                            <span>Perempuan</span>
                        </label>
                    </div>
                    <div class="form-hint">Pilih salah satu jenis kelamin.</div>
                </div>

                <div class="mb-4">
                    <label for="alamat" class="form-label">Alamat Lengkap</label>
                    <textarea class="form-control" id="alamat" name="alamat"
                        rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                    <div class="invalid-feedback">Alamat wajib diisi.</div>
                </div>

                <h5 class="form-section-title">02. Informasi Sekolah dan Kontak</h5>

                <div class="mb-3">
                    <label for="asal_sekolah" class="form-label">Asal Sekolah</label>
                    <input type="text" class="form-control" id="asal_sekolah"
                        name="asal_sekolah" maxlength="100"
                        placeholder="Contoh: SMP Negeri 1 Ponorogo" required>
                    <div class="invalid-feedback">Asal sekolah wajib diisi.</div>
                </div>

                <div class="mb-4">
                    <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
                    <input type="tel" class="form-control" id="no_hp"
                        name="no_hp" maxlength="15" inputmode="numeric"
                        placeholder="Contoh: 081234567890" required>
                    <div class="invalid-feedback">Nomor HP harus berisi angka, maksimal 15 digit.</div>
                </div>

                <h5 class="form-section-title">03. Pilihan Program Keahlian</h5>

                <div class="mb-4">
                    <label for="jurusan" class="form-label">Pilih Jurusan</label>
                    <select class="form-select" id="jurusan" name="jurusan" required>
                        <option value="">-- Pilih Program Keahlian --</option>
                        <option value="RPL">Rekayasa Perangkat Lunak (RPL)</option>
                        <option value="TKJ">Teknik Komputer dan Jaringan (TKJ)</option>
                    </select>
                    <div class="invalid-feedback">Silakan pilih jurusan.</div>
                </div>

                <div class="form-note mb-4">
                    <strong>Periksa kembali data Anda.</strong>
                    Pastikan seluruh informasi yang dimasukkan sudah benar sebelum dikirim.
                </div>

                <button type="submit" class="btn btn-primary-custom w-100">
                    Periksa dan Konfirmasi Pendaftaran
                </button>
            </form>
        </div>
    </div>
</main>

<!-- MODAL KONFIRMASI -->
<div class="modal fade" id="konfirmasiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content confirmation-card">
            <div class="modal-header">
                <div>
                    <span class="confirmation-label">TAHAP TERAKHIR</span>
                    <h5 class="modal-title">Konfirmasi Data Pendaftaran</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                <p class="text-secondary">Pastikan data berikut sudah benar sebelum dikirim.</p>
                <div id="ringkasanData" class="summary-grid"></div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                    Periksa Kembali
                </button>
                <button type="button" class="btn btn-primary-custom" id="btnKirimFinal">
                    Ya, Kirim Pendaftaran
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
