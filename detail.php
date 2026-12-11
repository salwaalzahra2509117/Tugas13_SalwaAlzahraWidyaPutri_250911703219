<?php
require_once "service/auth.php";
wajib_login();

include "service/database.php";

// 1. Ambil id dari URL
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id <= 0) {
    header("Location: katalog.php");
    exit;
}

// 2. Ambil koleksi sesuai id
$sql = "SELECT
            k.id_koleksi,
            k.id_kategori,
            k.nomor_inventaris,
            k.judul_koleksi,
            k.tahun_perolehan,
            k.gambar,
            k.deskripsi,
            c.nama_kategori
        FROM koleksi_museum k
        JOIN kategori_museum c ON k.id_kategori = c.id_kategori
        WHERE k.id_koleksi = ?
        LIMIT 1";

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$k = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// 3. Koleksi lain di kategori yang sama
$lainnya = [];
if ($k) {
    $sql2 = "SELECT id_koleksi, judul_koleksi, gambar
             FROM koleksi_museum
             WHERE id_kategori = ? AND id_koleksi <> ?
             ORDER BY RAND()
             LIMIT 3";
    $stmt2 = mysqli_prepare($koneksi, $sql2);
    mysqli_stmt_bind_param($stmt2, "ii", $k["id_kategori"], $k["id_koleksi"]);
    mysqli_stmt_execute($stmt2);
    $hasil2 = mysqli_stmt_get_result($stmt2);
    while ($baris = mysqli_fetch_assoc($hasil2)) {
        $lainnya[] = $baris;
    }
}

$judul_halaman = $k ? "Detail " . $k["judul_koleksi"] : "Koleksi Tidak Ditemukan";
include "layout/header.php";
?>

<?php if (!$k): ?>

    <section>
        <h2>Koleksi tidak ditemukan</h2>
        <p>Koleksi yang kamu cari tidak ada atau sudah dihapus.</p>
        <a href="katalog.php" class="btn btn-secondary">← Kembali ke Katalog</a>
    </section>

<?php else:
    $nama_file = strtolower(preg_replace('/[^A-Za-z0-9]+/', '-', $k["judul_koleksi"]));
    $ext = pathinfo($k["gambar"] ?? "", PATHINFO_EXTENSION) ?: "png";
?>

    <section>
        <h2>Detail Koleksi</h2>

        <article class="collection-card detail-card">
            <h3><?= htmlspecialchars($k["judul_koleksi"]) ?></h3>

            <?php if (!empty($k["gambar"])): ?>
                <img src="gambar_koleksi/<?= rawurlencode($k["gambar"]) ?>"
                     alt="<?= htmlspecialchars($k["judul_koleksi"]) ?>">
            <?php else: ?>
                <p>Foto koleksi belum tersedia.</p>
            <?php endif; ?>

            <p><?= nl2br(htmlspecialchars($k["deskripsi"] ?: "Deskripsi belum tersedia.")) ?></p>

            <h3>Metadata Koleksi</h3>
            <table class="tabel-detail">
                <tr><th>Nama Koleksi</th><td><?= htmlspecialchars($k["judul_koleksi"]) ?></td></tr>
                <tr><th>Nomor Inventaris</th><td><?= htmlspecialchars($k["nomor_inventaris"] ?: "Belum tersedia") ?></td></tr>
                <tr><th>Kategori</th><td><?= htmlspecialchars($k["nama_kategori"]) ?></td></tr>
                <tr><th>Tahun</th><td><?= htmlspecialchars($k["tahun_perolehan"] ?: "Belum tersedia") ?></td></tr>
            </table>

            <div class="actions">
                <?php if (!empty($k["gambar"])): ?>
                    <a href="gambar_koleksi/<?= rawurlencode($k["gambar"]) ?>"
                       download="<?= htmlspecialchars($nama_file . "." . $ext) ?>"
                       class="btn">Unduh Gambar</a>
                <?php endif; ?>
                <a href="katalog.php" class="btn btn-secondary">← Kembali ke Katalog</a>
            </div>
        </article>
    </section>

    <?php if (count($lainnya) > 0): ?>
        <section>
            <h2>Koleksi Lainnya di Kategori <?= htmlspecialchars($k["nama_kategori"]) ?></h2>
            <div class="collection-list">
                <?php foreach ($lainnya as $l): ?>
                    <article class="collection-card">
                        <h3><?= htmlspecialchars($l["judul_koleksi"]) ?></h3>
                        <?php if (!empty($l["gambar"])): ?>
                            <img src="gambar_koleksi/<?= rawurlencode($l["gambar"]) ?>"
                                 alt="<?= htmlspecialchars($l["judul_koleksi"]) ?>">
                        <?php endif; ?>
                        <a href="detail.php?id=<?= (int) $l["id_koleksi"] ?>" class="btn">Lihat Detail</a>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

<?php endif; ?>

<?php include "layout/footer.php"; ?>