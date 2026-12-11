<?php
require_once "service/auth.php";

// Kalau sudah login, tidak perlu lihat halaman depan lagi: langsung ke halaman masing-masing.
if (isset($_SESSION["username"])) {
    header("Location: " . (($_SESSION["role"] ?? "") === "admin" ? "kelola_koleksi.php" : "beranda.php"));
    exit;
}

// Kalau ada foto gedung di gambar_museum/gedung.jpg, dipakai sebagai latar. Kalau tidak ada, latar polos.
$ada_foto = file_exists(__DIR__ . "/gambar_museum/gedung.jpg");
$gaya_latar = $ada_foto
    ? "background-image: linear-gradient(rgba(43,36,32,.55), rgba(43,36,32,.55)), url('gambar_museum/gedung.jpg'); background-size: cover; background-position: center;"
    : "";

$halaman_publik = true;          // boleh dibuka tanpa login
$judul_halaman  = "Selamat Datang";
$main_class     = "gerbang";     // memicu gaya halaman depan di CSS
include "layout/header.php";
?>

<section class="gerbang-latar" style="<?= $gaya_latar ?>">
    <div class="gerbang-isi">
        <p class="kecil">Museum Digital Perpustakaan UM</p>
        <h1>Selamat Datang di Museum Digital</h1>
        <p>Masuk atau daftar untuk menjelajahi koleksi bersejarah perpustakaan
           Universitas Negeri Malang.</p>
        <div class="gerbang-tombol">
            <a href="login.php" class="btn">Masuk</a>
            <a href="daftar.php" class="btn btn-garis">Daftar</a>
        </div>
    </div>
</section>

<?php include "layout/footer.php"; ?>