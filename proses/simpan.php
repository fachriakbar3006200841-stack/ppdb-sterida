<?php
session_start();

require_once __DIR__ . "/../config/koneksi.php";

function gagal($pesan, $status = 422)
{
    http_response_code($status);
    $pesan = htmlspecialchars($pesan, ENT_QUOTES, "UTF-8");
    echo "<!DOCTYPE html><html lang='id'><head><meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1'>";
    echo "<title>Pendaftaran Gagal</title>";
    echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>";
    echo "</head><body class='bg-light'>";
    echo "<div class='container py-5'><div class='card shadow-sm mx-auto' style='max-width:550px'>";
    echo "<div class='card-body p-4 text-center'>";
    echo "<h4 class='text-danger mb-3'>Pendaftaran Belum Berhasil</h4>";
    echo "<p>" . $pesan . "</p>";
    echo "<a href='../formulir.php' class='btn btn-primary'>Kembali ke Formulir</a>";
    echo "</div></div></div></body></html>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../formulir.php");
    exit;
}

// Mengambil dan membersihkan data
$nama = trim($_POST["nama_lengkap"] ?? "");
$nisn = trim($_POST["nisn"] ?? "");
$tempatLahir = trim($_POST["tempat_lahir"] ?? "");
$tanggalLahir = trim($_POST["tanggal_lahir"] ?? "");
$jenisKelamin = trim($_POST["jenis_kelamin"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$asalSekolah = trim($_POST["asal_sekolah"] ?? "");
$noHp = trim($_POST["no_hp"] ?? "");
$jurusan = trim($_POST["jurusan"] ?? "");

// Validasi data wajib
$dataWajib = [
    $nama,
    $nisn,
    $tempatLahir,
    $tanggalLahir,
    $jenisKelamin,
    $alamat,
    $asalSekolah,
    $noHp,
    $jurusan
];

foreach ($dataWajib as $data) {
    if ($data === "") {
        gagal("Semua kolom wajib diisi.");
    }
}

// Validasi panjang dan format
if (strlen($nama) > 100 || strlen($tempatLahir) > 50 ||
    strlen($asalSekolah) > 100) {
    gagal("Terdapat data yang melebihi batas karakter.");
}

if (!preg_match("/^[0-9]{10}$/", $nisn)) {
    gagal("NISN harus terdiri dari tepat 10 angka.");
}

if (!preg_match("/^[0-9]{1,15}$/", $noHp)) {
    gagal("Nomor HP harus terdiri dari 1 sampai 15 angka.");
}

if (!in_array($jenisKelamin, ["Laki-laki", "Perempuan"], true)) {
    gagal("Pilihan jenis kelamin tidak valid.");
}

if (!in_array($jurusan, ["RPL", "TKJ"], true)) {
    gagal("Pilihan jurusan tidak valid.");
}

// Validasi tanggal lahir
$tanggal = DateTime::createFromFormat("!Y-m-d", $tanggalLahir);

if (!$tanggal || $tanggal->format("Y-m-d") !== $tanggalLahir) {
    gagal("Format tanggal lahir tidak valid.");
}

if ($tanggal > new DateTime("today")) {
    gagal("Tanggal lahir tidak boleh melebihi hari ini.");
}

// Cek NISN agar tidak terdaftar dua kali
try {
    $cek = $conn->prepare(
        "SELECT id FROM pendaftaran WHERE nisn = ? LIMIT 1"
    );

    $cek->bind_param("s", $nisn);
    $cek->execute();
    $cek->store_result();

    if ($cek->num_rows > 0) {
        $cek->close();
        gagal("NISN tersebut sudah terdaftar. Periksa kembali NISN Anda.");
    }

    $cek->close();

    // Simpan menggunakan prepared statement
    $stmt = $conn->prepare(
        "INSERT INTO pendaftaran
        (nama_lengkap, nisn, tempat_lahir, tanggal_lahir,
        jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan, tanggal_daftar)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())"
    );

    $stmt->bind_param(
        "sssssssss",
        $nama,
        $nisn,
        $tempatLahir,
        $tanggalLahir,
        $jenisKelamin,
        $alamat,
        $asalSekolah,
        $noHp,
        $jurusan
    );

    $stmt->execute();

    // Simpan informasi keberhasilan untuk halaman hasil
    $_SESSION["ppdb_berhasil"] = [
        "id" => $stmt->insert_id,
        "nama" => $nama,
        "nisn" => $nisn,
        "jurusan" => $jurusan,
        "tanggal_daftar" => date("d-m-Y H:i:s")
    ];

    $stmt->close();

    header("Location: ../hasil.php");
    exit;

} catch (mysqli_sql_exception $e) {
    error_log("PPDB Database Error: " . $e->getMessage());
    gagal("Terjadi kesalahan saat menyimpan data. Silakan coba kembali.", 500);
}