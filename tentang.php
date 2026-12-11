<?php
require_once "service/auth.php";
wajib_login();

$judul_halaman = "Tentang Museum";

// ===== ISI DATA KONTAK DI SINI =====
$kontak = [
    ["nama" => "Email",     "isi" => "library.um.ac.id",      "link" => "mailto:library.um.ac.id"],
    ["nama" => "Kontak",   "isi" => "(0341) 571035",      "link" => "tel:(0341) 571035"],
    ["nama" => "Instagram", "isi" => "@perpustakaan.um",  "link" => "https://instagram.com/perpustakaan.um"],
    ["nama" => "TikTok",    "isi" => "@perpustakaan.um",  "link" => "https://tiktok.com/@perpustakaan.um"],
];

include "layout/header.php";
?>

<section class="tentang-hero">
    <h2>Tentang Museum Digital Perpustakaan UM</h2>
    <p>
        Museum Digital Perpustakaan UM adalah ruang
        pamer virtual yang menyimpan jejak perkembangan teknologi
        perpustakaan, mulai dari alat hitung, alat komunikasi, alat
        presentasi, alat tulis dan salin, hingga alat temu kembali informasi.
    </p>
</section>

<section class="tentang-blok">
    <h3>Latar Belakang</h3>
    <p>
        Perpustakaan terus berubah mengikuti zaman. Banyak peralatan yang
        dahulu menjadi tulang punggung layanan kini sudah tidak digunakan
        lagi, padahal setiap benda menyimpan cerita tentang bagaimana
        informasi dikelola, disimpan, dan diakses pada masanya.
    </p>
    <p>
        Museum Digital ini dibuat agar koleksi tersebut tidak hilang begitu
        saja. Setiap benda didokumentasikan lengkap dengan foto, nomor
        inventaris, kategori, tahun perolehan, dan deskripsinya, sehingga
        bisa dipelajari kapan saja tanpa harus datang langsung.
    </p>
</section>

<section class="tentang-blok tentang-dua-kolom">
    <div class="kotak">
        <h3>Visi</h3>
        <p>
            Menjadi sarana pelestarian dan pembelajaran sejarah perpustakaan
            yang mudah diakses oleh seluruh sivitas akademika dan masyarakat.
        </p>
    </div>

    <div class="kotak">
        <h3>Misi</h3>
        <ul>
            <li>Mendokumentasikan koleksi bersejarah perpustakaan UM secara digital.</li>
            <li>Menyediakan informasi koleksi yang akurat dan mudah dicari.</li>
            <li>Mendukung kegiatan belajar, penelitian, dan edukasi.</li>
            <li>Memperkenalkan sejarah teknologi perpustakaan kepada generasi muda.</li>
        </ul>
    </div>
</section>

<section class="tentang-blok">
    <h3>Kategori Koleksi</h3>
    <div class="grid-kategori">
        <div class="kotak"><h4>Alat Hitung</h4><p>Perangkat hitung yang dulu membantu pengelolaan data dan administrasi.</p></div>
        <div class="kotak"><h4>Alat Komunikasi</h4><p>Perangkat penghubung antarpetugas dan layanan perpustakaan.</p></div>
        <div class="kotak"><h4>Alat Presentasi</h4><p>Perangkat penunjang kegiatan edukasi, pelatihan, dan seminar.</p></div>
        <div class="kotak"><h4>Alat Tulis &amp; Salin</h4><p>Perangkat pencatatan dan penggandaan dokumen sebelum era digital.</p></div>
        <div class="kotak"><h4>Alat Temu Kembali</h4><p>Perangkat untuk menyimpan dan membaca kembali informasi, seperti pembaca mikrofis.</p></div>
    </div>
</section>

<section class="tentang-blok tentang-dua-kolom">
    <div class="kotak">
        <h3>Informasi Kunjungan</h3>
        <ul>
            <li>Lokasi: Jl. Semarang 5 Malang 65145
Jawa Timur Indonesia</li>
            <li>Hari &amp; jam buka: 07.00-18.00</li>
        </ul>
    </div>

    <div class="kotak">
        <h3>Tata Tertib</h3>
        <ul>
            <li>Dilarang menyentuh koleksi tanpa izin petugas.</li>
            <li>Dilarang makan dan minum di area koleksi.</li>
            <li>Pengambilan foto dipersilakan tanpa blitz.</li>
            <li>Ikuti arahan petugas selama tur.</li>
        </ul>
    </div>
</section>

<section class="tentang-blok">
    <h3>Hubungi Kami</h3>
    <div class="grid-kontak">
        <?php foreach ($kontak as $c): ?>
            <a class="kartu-kontak" href="<?= htmlspecialchars($c["link"]) ?>" target="_blank" rel="noopener">
                <span class="kontak-nama"><?= htmlspecialchars($c["nama"]) ?></span>
                <span class="kontak-isi"><?= htmlspecialchars($c["isi"]) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php include "layout/footer.php"; ?>