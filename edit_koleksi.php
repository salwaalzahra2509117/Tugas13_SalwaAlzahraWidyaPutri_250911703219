
<?php
require_once "service/auth.php";
wajib_admin();

include "service/database.php";

$judul_halaman = "Edit Koleksi";
$pesan = "";
$kelas = "";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

// 1. Mengambil data koleksi lama
$hasil = mysqli_query(
    $koneksi,
    "SELECT *
     FROM koleksi_museum
     WHERE id_koleksi = $id"
);

$data = $hasil ? mysqli_fetch_assoc($hasil) : null;

if (!$data) {
    header("Location: kelola_koleksi.php");
    exit;
}

// 2. Memproses formulir edit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nomor = trim($_POST["nomor_inventaris"] ?? "");
    $judul = trim($_POST["judul_koleksi"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");

    // Tahun perolehan boleh kosong
    $tahun = ($_POST["tahun_perolehan"] ?? "") !== ""
        ? (int) $_POST["tahun_perolehan"]
        : null;

    $id_kategori = (int) ($_POST["id_kategori"] ?? 0);

    // Sumber informasi boleh kosong
    $id_sumber = ($_POST["id_sumber"] ?? "") !== ""
        ? (int) $_POST["id_sumber"]
        : null;

    // Foto lama dipertahankan jika tidak ada foto baru
    $gambar = $data["gambar"];
    $gambarLama = $data["gambar"];
    $fileBaru = null;

    // 3. Memeriksa data wajib
    if (
        $nomor === "" ||
        $judul === "" ||
        $id_kategori <= 0 ||
        $deskripsi === ""
    ) {

        $pesan = "Nomor inventaris, nama, kategori, dan deskripsi wajib diisi.";
        $kelas = "status-gagal";

    } else {

        $bolehSimpan = true;

        // 4. Memeriksa apakah ada foto baru
        if (
            isset($_FILES["gambar"]) &&
            $_FILES["gambar"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            $file = $_FILES["gambar"];
            $ukuranMaksimal = 5 * 1024 * 1024;

            if ($file["error"] !== UPLOAD_ERR_OK) {

                $pesan = "Foto gagal diunggah.";
                $kelas = "status-gagal";
                $bolehSimpan = false;

            } else {

                $infoGambar = @getimagesize($file["tmp_name"]);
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

                    $pesan = "Foto harus JPG atau PNG dengan ukuran maksimal 5 MB.";
                    $kelas = "status-gagal";
                    $bolehSimpan = false;

                } else {

                    // 5. Menyimpan foto baru
                    $ekstensi = $formatDiizinkan[$tipeGambar];
                    $gambar = "koleksi_" . uniqid() . "." . $ekstensi;

                    $folder = __DIR__ . "/gambar_koleksi/";

                    if (!is_dir($folder)) {
                        mkdir($folder, 0755, true);
                    }

                    if (!is_writable($folder)) {

                        $pesan = "Folder gambar_koleksi tidak memiliki izin tulis.";
                        $kelas = "status-gagal";
                        $bolehSimpan = false;

                    } else {

                        $fileBaru = $folder . $gambar;

                        if (!move_uploaded_file($file["tmp_name"], $fileBaru)) {

                            $pesan = "Foto baru gagal disimpan.";
                            $kelas = "status-gagal";
                            $bolehSimpan = false;
                            $fileBaru = null;
                        }
                    }
                }
            }
        }

        // 6. Memperbarui seluruh data koleksi
        if ($bolehSimpan) {

            $sql = "UPDATE koleksi_museum
                    SET nomor_inventaris = ?,
                        judul_koleksi = ?,
                        tahun_perolehan = ?,
                        id_kategori = ?,
                        id_sumber = ?,
                        gambar = ?,
                        deskripsi = ?
                    WHERE id_koleksi = ?";

            $stmt = mysqli_prepare($koneksi, $sql);

            if ($stmt) {

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssiiissi",
                    $nomor,
                    $judul,
                    $tahun,
                    $id_kategori,
                    $id_sumber,
                    $gambar,
                    $deskripsi,
                    $id
                );

                if (mysqli_stmt_execute($stmt)) {

                    // Hapus foto lama setelah foto baru berhasil disimpan
                    if (
                        $fileBaru !== null &&
                        !empty($gambarLama)
                    ) {

                        $pathLama = __DIR__ . "/gambar_koleksi/" . $gambarLama;

                        if (is_file($pathLama)) {
                            unlink($pathLama);
                        }
                    }

                    mysqli_stmt_close($stmt);

                    header("Location: kelola_koleksi.php?pesan=edit");
                    exit;

                } else {

                    $pesan = "Gagal memperbarui koleksi: " . mysqli_stmt_error($stmt);
                    $kelas = "status-gagal";

                    // Hapus foto baru jika update gagal
                    if ($fileBaru !== null && is_file($fileBaru)) {
                        unlink($fileBaru);
                    }
                }

                mysqli_stmt_close($stmt);

            } else {

                $pesan = "Query gagal disiapkan: " . mysqli_error($koneksi);
                $kelas = "status-gagal";

                if ($fileBaru !== null && is_file($fileBaru)) {
                    unlink($fileBaru);
                }
            }
        }
    }

    // Mempertahankan isian formulir jika terjadi kesalahan
    $data["nomor_inventaris"] = $nomor;
    $data["judul_koleksi"] = $judul;
    $data["tahun_perolehan"] = $tahun;
    $data["id_kategori"] = $id_kategori;
    $data["id_sumber"] = $id_sumber;
    $data["deskripsi"] = $deskripsi;

    // Jika foto baru berhasil dipindahkan, tampilkan preview-nya
    if ($fileBaru !== null && is_file($fileBaru)) {
        $data["gambar"] = $gambar;
    }
}

// 7. Mengambil pilihan kategori dan sumber
$daftar_kategori = mysqli_query(
    $koneksi,
    "SELECT id_kategori, nama_kategori
     FROM kategori_museum
     ORDER BY nama_kategori"
);

$daftar_sumber = mysqli_query(
    $koneksi,
    "SELECT id_sumber, nama_sumber
     FROM sumber_informasi
     ORDER BY nama_sumber"
);

include "layout/header.php";
?>

<h2>Edit Koleksi</h2>

<?php if ($pesan != "") { ?>
    <p class="status <?= $kelas ?>">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php } ?>

<form method="POST"
      enctype="multipart/form-data"
      class="form-sederhana">

    <!-- Foto lama -->
    <label>Foto Koleksi Saat Ini</label>

    <?php if (!empty($data["gambar"])) { ?>

        <img
            src="gambar_koleksi/<?= rawurlencode($data["gambar"]) ?>"
            alt="Foto <?= htmlspecialchars($data["judul_koleksi"]) ?>"
            style="width: 200px; height: auto; display: block; margin-bottom: 12px;">

    <?php } else { ?>

        <p>Foto koleksi belum tersedia.</p>

    <?php } ?>

    <!-- Foto baru -->
    <label for="gambar">Ganti Foto Koleksi (Opsional)</label>

    <input
        type="file"
        id="gambar"
        name="gambar"
        accept=".jpg,.jpeg,.png">

    <p class="catatan-form">
        Kosongkan jika tidak ingin mengganti foto.
        Format JPG atau PNG, maksimal 5 MB.
    </p>

    <!-- Nomor inventaris -->
    <label for="nomor_inventaris">Nomor Inventaris</label>

    <input
        type="text"
        id="nomor_inventaris"
        name="nomor_inventaris"
        maxlength="30"
        value="<?= htmlspecialchars($data["nomor_inventaris"]) ?>"
        required>

    <!-- Nama koleksi -->
    <label for="judul_koleksi">Nama Koleksi</label>

    <input
        type="text"
        id="judul_koleksi"
        name="judul_koleksi"
        maxlength="150"
        value="<?= htmlspecialchars($data["judul_koleksi"]) ?>"
        required>

    <!-- Kategori -->
    <label for="id_kategori">Kategori</label>

    <select id="id_kategori" name="id_kategori" required>

        <option value="">-- Pilih kategori --</option>

        <?php while ($k = mysqli_fetch_assoc($daftar_kategori)) { ?>

            <option
                value="<?= $k["id_kategori"] ?>"
                <?= $k["id_kategori"] == $data["id_kategori"] ? "selected" : "" ?>>

                <?= htmlspecialchars($k["nama_kategori"]) ?>

            </option>

        <?php } ?>

    </select>

    <!-- Tahun perolehan -->
    <label for="tahun_perolehan">Tahun Perolehan</label>

    <input
        type="number"
        id="tahun_perolehan"
        name="tahun_perolehan"
        min="1976"
        max="<?= date("Y") ?>"
        value="<?= htmlspecialchars((string) ($data["tahun_perolehan"] ?? "")) ?>"
        placeholder="Kosongkan jika belum tersedia">

    <!-- Sumber informasi -->
    <label for="id_sumber">Sumber Informasi</label>

    <select id="id_sumber" name="id_sumber">

        <option value="">-- Pilih sumber informasi (opsional) --</option>

        <?php while ($s = mysqli_fetch_assoc($daftar_sumber)) { ?>

            <option
                value="<?= $s["id_sumber"] ?>"
                <?= $s["id_sumber"] == $data["id_sumber"] ? "selected" : "" ?>>

                <?= htmlspecialchars($s["nama_sumber"]) ?>

            </option>

        <?php } ?>

    </select>

    <!-- Deskripsi -->
    <label for="deskripsi">Deskripsi Koleksi</label>

    <textarea
        id="deskripsi"
        name="deskripsi"
        rows="6"
        required
        placeholder="Tuliskan deskripsi dan fungsi koleksi..."><?= htmlspecialchars($data["deskripsi"] ?? "") ?></textarea>

    <button type="submit" class="btn">
        Simpan Perubahan
    </button>

</form>

<p class="catatan-form">
    <a href="kelola_koleksi.php">
        &larr; Kembali ke Kelola Koleksi
    </a>
</p>

<?php include "layout/footer.php"; ?>
