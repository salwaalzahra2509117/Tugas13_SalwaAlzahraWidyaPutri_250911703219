<?php
require_once __DIR__ . "/../service/auth.php";

// Pengaturan halaman
$halaman_publik = $halaman_publik ?? false;

if (!$halaman_publik) {
    wajib_login();
}

$sudah_login  = isset($_SESSION["username"]);
$adalah_admin = $sudah_login && ($_SESSION["role"] ?? "") === "admin";

$main_class    = $main_class ?? "";
$judul_halaman = $judul_halaman ?? "Museum Digital Perpustakaan UM";
$body_class    = $body_class ?? "";
$tampil_cari   = $tampil_cari ?? false;

// Data akun
$nama_akun = $sudah_login ? ($_SESSION["nama"] ?? $_SESSION["username"]) : "";
$inisial   = $nama_akun !== "" ? mb_strtoupper(mb_substr($nama_akun, 0, 1)) : "";

// Halaman aktif (untuk menandai menu)
$halaman_aktif = basename($_SERVER["PHP_SELF"]);
if (!function_exists('menu_aktif')) {
    function menu_aktif($file, $halaman_aktif) {
        return $file === $halaman_aktif ? "aktif" : "";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($judul_halaman) ?> - Museum Digital Perpustakaan UM</title>
    <!-- <link> CSS kamu tetap di sini -->
</head>
<body>



<!-- menu Beranda, Koleksi, Reservasi Tur, Tentang Museum tetap di bawahnya -->

    <title><?= htmlspecialchars($judul_halaman) ?> - Museum Digital Perpustakaan UM</title>

    <link rel="stylesheet"
          href="style.css?v=<?= filemtime(__DIR__ . '/../style.css') ?>">
</head>

<body class="<?= htmlspecialchars($body_class) ?>">

    <!-- HEADER -->
    <header>

        <div class="header-atas">

           <a href="beranda.php" class="logo">
    <img src="gambar_koleksi/logos.png" alt="Logo Perpustakaan UM" class="logo-img">
    Museum Digital Perpustakaan Universitas Negeri Malang
</a>

            <?php if ($sudah_login): ?>
                <div class="akun-pengguna">
                    <span class="avatar"><?= htmlspecialchars($inisial) ?></span>
                    <span class="nama-akun"><?= htmlspecialchars($nama_akun) ?></span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            <?php endif; ?>

        </div>

        <?php if ($tampil_cari): ?>
            <div class="bar-cari">
                <input type="text" id="cari" class="search-bar"
                       placeholder="Cari koleksi...">

                <select id="kategori">
                    <option value="semua">Semua Kategori</option>
                    <option value="Alat Hitung">Alat Hitung</option>
                    <option value="Alat Komunikasi">Alat Komunikasi</option>
                    <option value="Alat Presentasi">Alat Presentasi</option>
                    <option value="Alat Tulis &amp; Salin">Alat Tulis &amp; Salin</option>
                    <option value="Alat Temu Kembali">Alat Temu Kembali</option>
                </select>
            </div>
        <?php endif; ?>

    </header>

    <!-- NAVIGASI -->
    <?php if ($sudah_login): ?>
        <nav>
            <a href="beranda.php" class="<?= menu_aktif('beranda.php', $halaman_aktif) ?>">Beranda</a>
            <a href="katalog.php" class="<?= menu_aktif('katalog.php', $halaman_aktif) ?>">Koleksi</a>
            <a href="reservasi.php" class="<?= menu_aktif('reservasi.php', $halaman_aktif) ?>">Reservasi Tur</a>
            <a href="tentang.php" class="<?= menu_aktif('tentang.php', $halaman_aktif) ?>">Tentang Museum</a>

            <?php if ($adalah_admin): ?>
                <a href="kelola_koleksi.php" class="<?= menu_aktif('kelola_koleksi.php', $halaman_aktif) ?>">Kelola Koleksi</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>

    <!-- KONTEN UTAMA -->
    <main class="<?= htmlspecialchars($main_class) ?>">