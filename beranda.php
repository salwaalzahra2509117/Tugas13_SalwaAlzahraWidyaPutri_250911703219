<?php
require_once "service/auth.php";
wajib_login();

include "service/database.php";

$judul_halaman = "Beranda";
$main_class = "main-penuh";

// Foto hero: Lemari Kartu Ktalog & Proyektor Overhead
$sql_hero = "SELECT judul_koleksi, gambar
             FROM koleksi_museum
             WHERE judul_koleksi IN ('Lemari Kartu Katalog', 'Proyektor Overhead')
               AND gambar IS NOT NULL AND gambar <> ''
             ORDER BY FIELD(judul_koleksi, 'Lemari Kartu Katalog', 'Proyektor Overhead')";
$hasil_hero = mysqli_query($koneksi, $sql_hero);

$foto_hero = [];
while ($baris = mysqli_fetch_assoc($hasil_hero)) {
    $foto_hero[] = $baris;
}

include "layout/header.php";
?>

<section class="hero">

    <div class="hero-isi">
        <p class="hero-label">MUSEUM DIGITAL PERPUSTAKAAN UM</p>

        <h1>Menjaga Jejak,<br>Menyimpan Cerita<br>Perpustakaan</h1>

        <p class="hero-teks">
            Selamat datang di Museum Digital Perpustakaan UM, ruang digital untuk
            melestarikan, mendokumentasikan, dan memperkenalkan koleksi sejarah
            perpustakaan UM secara lebih interaktif dan mudah diakses.
        </p>

        <p class="hero-teks">
            Lihat berbagai koleksi bersejarah yang menggambarkan perkembangan
            teknologi pengolahan informasi dan kegiatan perpustakaan dari masa ke masa.
        </p>

        <a href="katalog.php" class="btn-hero">Lihat Katalog</a>
    </div>

    <?php if (count($foto_hero) > 0): ?>
        <div class="hero-gambar">
            <?php foreach ($foto_hero as $f): ?>
                <img src="gambar_koleksi/<?= rawurlencode($f["gambar"]) ?>"
                     alt="<?= htmlspecialchars($f["judul_koleksi"]) ?>">
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</section>

<?php include "layout/footer.php"; ?>