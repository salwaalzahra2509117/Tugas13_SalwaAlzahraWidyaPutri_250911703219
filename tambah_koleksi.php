
<?php
require_once "service/auth.php";
wajib_admin();

include "service/database.php";

$judul_halaman = "Tambah Koleksi";
$pesan = "";
$kelas = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Mengambil data dari formulir
    $nomor = trim($_POST["nomor_inventaris"] ?? "");
    $judul = trim($_POST["judul_koleksi"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    // Tahun boleh kosong
    $tahun = ($_POST["tahun_perolehan"] ?? "") !== ""
        ? (int) $_POST["tahun_perolehan"]
        : null;

    $id_kategori = (int) ($_POST["id_kategori"] ?? 0);

    // Sumber informasi boleh kosong
    $id_sumber = ($_POST["id_sumber"] ?? "") !== ""
        ? (int) $_POST["id_sumber"]
        : null;

    $gambar = null;
    $fileBaru = null;

    // 2. Memeriksa kelengkapan data
    if ($nomor === "" || $judul === "" || $id_kategori <= 0 || $deskripsi === "") {

        $pesan = "Nomor inventaris, nama, kategori, dan deskripsi wajib diisi.";
        $kelas = "status-gagal";

    } elseif (!isset($_FILES["gambar"]) || $_FILES["gambar"]["error"] !== UPLOAD_ERR_OK) {

        $pesan = "Foto koleksi wajib diunggah.";
        $kelas = "status-gagal";

    } else {

        // 3. Memeriksa format dan ukuran foto
        $file = $_FILES["gambar"];
        $ukuranMaksimal = 5 * 1024 * 1024;

        $infoGambar = getimagesize($file["tmp_name"]);
        $tipeGambar = $infoGambar["mime"] ?? "";

        $formatDiizinkan = [
            "image/jpeg" => "jpg",
            "image/png" => "png"
        ];

        if (
            !$infoGambar ||
            !isset($formatDiizinkan[$tipeGambar]) ||
            $file["size"] > $ukuranMaksimal
        ) {

            $pesan = "Foto harus berupa JPG atau PNG dengan ukuran maksimal 5 MB.";
            $kelas = "status-gagal";

        } else {

            // 4. Menyimpan foto ke folder gambar_koleksi
            $ekstensi = $formatDiizinkan[$tipeGambar];
            $gambar = "koleksi_" . uniqid() . "." . $ekstensi;

            $folder = __DIR__ . "/gambar_koleksi/";

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $fileBaru = $folder . $gambar;

            if (!is_writable($folder)) {

    $pesan = "Folder gambar_koleksi tidak memiliki izin tulis.";
    $kelas = "status-gagal";

} elseif (!move_uploaded_file($file["tmp_name"], $fileBaru)) {

    $pesan = "Foto gagal dipindahkan. Kode error: " . $file["error"];
    $kelas = "status-gagal";

} else {

                // 5. Menyimpan seluruh data ke database
                $sql = "INSERT INTO koleksi_museum
                        (nomor_inventaris, judul_koleksi, tahun_perolehan,
                         id_kategori, id_sumber, gambar, deskripsi)
                        VALUES (?, ?, ?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare($koneksi, $sql);

                if ($stmt) {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssiiiss",
                        $nomor,
                        $judul,
                        $tahun,
                        $id_kategori,
                        $id_sumber,
                        $gambar,
                        $deskripsi
                    );

                    if (mysqli_stmt_execute($stmt)) {

                        $pesan = "Koleksi berhasil ditambahkan.";
                        $kelas = "status-berhasil";

                    } elseif (mysqli_errno($koneksi) == 1062) {

                        $pesan = "Nomor inventaris sudah dipakai koleksi lain.";
                        $kelas = "status-gagal";

                        // Menghapus foto jika data gagal disimpan
                        if (file_exists($fileBaru)) {
                            unlink($fileBaru);
                        }

                    } else {

                        $pesan = "Gagal menyimpan data: " . mysqli_error($koneksi);
                        $kelas = "status-gagal";

                        if (file_exists($fileBaru)) {
                            unlink($fileBaru);
                        }
                    }

                    mysqli_stmt_close($stmt);

                } else {

                    $pesan = "Query gagal disiapkan: " . mysqli_error($koneksi);
                    $kelas = "status-gagal";

                    if (file_exists($fileBaru)) {
                        unlink($fileBaru);
                    }
                }
            }
        }
    }
}

// 6. Mengambil pilihan kategori dan sumber dari database
$daftar_kategori = mysqli_query(
    $koneksi,
    "SELECT id_kategori, nama_kategori
     FROM kategori_museum ORDER BY nama_kategori"
);

$daftar_sumber = mysqli_query(
    $koneksi,
    "SELECT id_sumber, nama_sumber
     FROM sumber_informasi ORDER BY nama_sumber"
);

include "layout/header.php";
?>

<h2>Tambah Koleksi</h2>

<?php if ($pesan != "") { ?>
    <p class="status <?= $kelas ?>">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php } ?>

<form method="POST" enctype="multipart/form-data" class="form-sederhana">

    <label for="gambar">Foto Koleksi</label>
    <input type="file" id="gambar" name="gambar"
           accept=".jpg,.jpeg,.png" required>

    <label for="nomor_inventaris">Nomor Inventaris</label>
    <input type="text" id="nomor_inventaris"
           name="nomor_inventaris" maxlength="30"
           placeholder="Contoh: INV-008" required>

    <label for="judul_koleksi">Nama Koleksi</label>
    <input type="text" id="judul_koleksi"
           name="judul_koleksi" maxlength="150" required>

    <label for="id_kategori">Kategori</label>
    <select id="id_kategori" name="id_kategori" required>
        <option value="">-- Pilih kategori --</option>
        <?php while ($k = mysqli_fetch_assoc($daftar_kategori)) { ?>
            <option value="<?= $k["id_kategori"] ?>">
                <?= htmlspecialchars($k["nama_kategori"]) ?>
            </option>
        <?php } ?>
    </select>

    <label for="tahun_perolehan">Tahun Perolehan</label>
    <input type="number" id="tahun_perolehan"
           name="tahun_perolehan" min="1976"
           max="<?= date("Y") ?>"
           placeholder="Kosongkan jika belum tersedia">

    <label for="id_sumber">Sumber Informasi</label>
    <select id="id_sumber" name="id_sumber">
        <option value="">-- Pilih sumber informasi (opsional) --</option>
        <?php while ($s = mysqli_fetch_assoc($daftar_sumber)) { ?>
            <option value="<?= $s["id_sumber"] ?>">
                <?= htmlspecialchars($s["nama_sumber"]) ?>
            </option>
        <?php } ?>
    </select>

    <label for="deskripsi">Deskripsi Koleksi</label>
    <textarea id="deskripsi" name="deskripsi"
              rows="6" required
              placeholder="Tuliskan deskripsi dan fungsi koleksi..."></textarea>

    <button type="submit" class="btn">Simpan Koleksi</button>

</form>

<p class="catatan-form">
    <a href="kelola_koleksi.php">&larr; Kembali ke Kelola Koleksi</a>
</p>

<?php include "layout/footer.php"; ?>
