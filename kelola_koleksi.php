<?php
require_once "service/auth.php";
wajib_admin();                       // hanya admin

include "service/database.php";
$judul_halaman = "Kelola Koleksi";

$cari = isset($_GET["cari"]) ? mysqli_real_escape_string($koneksi, trim($_GET["cari"])) : "";

// JOIN: ambil NAMA kategori dan sumber dari tabel lain (bukan angka ID-nya)
$sql = "SELECT koleksi_museum.id_koleksi,
               koleksi_museum.nomor_inventaris,
               koleksi_museum.judul_koleksi,
               kategori_museum.nama_kategori,
               koleksi_museum.tahun_perolehan,
               sumber_informasi.nama_sumber
        FROM koleksi_museum
        JOIN kategori_museum ON koleksi_museum.id_kategori = kategori_museum.id_kategori
        LEFT JOIN sumber_informasi ON koleksi_museum.id_sumber = sumber_informasi.id_sumber";

if ($cari != "") {
    $sql .= " WHERE (koleksi_museum.judul_koleksi LIKE '%$cari%'
              OR koleksi_museum.nomor_inventaris LIKE '%$cari%')";
}

$sql .= " ORDER BY koleksi_museum.id_koleksi DESC";

$hasil = mysqli_query($koneksi, $sql);
if (!$hasil) {
    die("Query gagal: " . mysqli_error($koneksi));
}

// Menghitung jumlah koleksi
$jumlah = mysqli_num_rows($hasil);

$pesan = "";
if (isset($_GET["pesan"])) {
    if ($_GET["pesan"] == "edit") { $pesan = "Data koleksi berhasil diubah."; }
    if ($_GET["pesan"] == "hapus") { $pesan = "Data koleksi berhasil dihapus."; }
}

include "layout/header.php";
?>

<h2>Kelola Koleksi</h2>

<?php if ($pesan != "") { ?>
    <p class="status status-berhasil"><?= $pesan ?></p>
<?php } ?>

<form method="GET" class="form-cari">
    <input type="text" name="cari" placeholder="Cari judul atau nomor inventaris" value="<?= htmlspecialchars($cari) ?>">
    <button type="submit" class="btn">Cari</button>
</form>

<p class="jumlah-hasil"><?= $jumlah ?> koleksi ditemukan</p>

<table class="tabel-koleksi">
    <thead>
        <tr>
            <th>No</th>
            <th>Nomor Inventaris</th>
            <th>Judul Koleksi</th>
            <th>Kategori</th>
            <th>Tahun</th>
            <th>Sumber Informasi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; while ($baris = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($baris["nomor_inventaris"]) ?></td>
            <td><?= htmlspecialchars($baris["judul_koleksi"]) ?></td>
            <td><?= htmlspecialchars($baris["nama_kategori"]) ?></td>
            <td><?= $baris["tahun_perolehan"] ?: "-" ?></td>
            <td><?= htmlspecialchars($baris["nama_sumber"] ?? "-") ?></td>
            <td>
                <a href="edit_koleksi.php?id=<?= $baris["id_koleksi"] ?>" class="aksi-edit">Edit</a>
                <a href="hapus_koleksi.php?id=<?= $baris["id_koleksi"] ?>" class="aksi-hapus"
                   onclick="return confirm('Hapus koleksi ini?');">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<a href="tambah_koleksi.php" class="btn">+ Tambah Koleksi</a>

<?php include "layout/footer.php"; ?>