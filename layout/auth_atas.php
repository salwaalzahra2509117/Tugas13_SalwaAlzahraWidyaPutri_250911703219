<?php
// Foto & jumlah koleksi untuk panel kiri halaman masuk/daftar
$foto_auth = [];
$total_koleksi = 0;

if (isset($koneksi)) {
    $q = mysqli_query(
        $koneksi,
        "SELECT judul_koleksi, gambar
         FROM koleksi_museum
         WHERE judul_koleksi IN ('Mesin Ketik', 'Proyektor Overhead')
           AND gambar IS NOT NULL AND gambar <> ''
         ORDER BY FIELD(judul_koleksi, 'Mesin Ketik', 'Proyektor Overhead')"
    );
    while ($q && $r = mysqli_fetch_assoc($q)) {
        $foto_auth[] = $r;
    }

    $q2 = mysqli_query($koneksi, "SELECT COUNT(*) AS n FROM koleksi_museum");
    if ($q2) {
        $total_koleksi = (int) mysqli_fetch_assoc($q2)["n"];
    }
}
?>
<div class="auth-wrap">

    <aside class="auth-visual">
        <div class="auth-visual-isi">
            <p class="hero-label auth-label">MUSEUM DIGITAL PERPUSTAKAAN UM</p>

            <h2 class="auth-judul">Menjaga Jejak,<br>Menyimpan Cerita<br>Perpustakaan</h2>

            <p class="auth-teks">
                Jelajahi koleksi bersejarah perpustakaan: dari mesin ketik,
                telepon putar, hingga pembaca microfiche. Semuanya
                terdokumentasi dan bisa dilihat kapan saja.
            </p>

            <?php if (count($foto_auth) > 0): ?>
                <div class="auth-foto">
                    <?php foreach ($foto_auth as $f): ?>
                        <img src="gambar_koleksi/<?= rawurlencode($f["gambar"]) ?>"
                             alt="<?= htmlspecialchars($f["judul_koleksi"]) ?>">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($total_koleksi > 0): ?>
                <div class="auth-statistik">
                    <strong><?= $total_koleksi ?></strong>
                    <span>koleksi bersejarah<br>siap dijelajahi</span>
                </div>
            <?php endif; ?>
        </div>
    </aside>

    <div class="auth-panel">
        <div class="auth-kotak">