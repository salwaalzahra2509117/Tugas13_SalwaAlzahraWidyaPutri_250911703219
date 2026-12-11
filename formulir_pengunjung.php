
<?php
require_once "service/auth.php";
require_once "service/database.php";

// Harus login terlebih dahulu
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

// Admin tidak perlu mengisi formulir
if ($_SESSION["role"] === "admin") {
    header("Location: kelola_koleksi.php");
    exit;
}

$id_pengguna = (int) $_SESSION["id_pengguna"];

// Periksa apakah sudah pernah mengisi
$cek = mysqli_prepare(
    $koneksi,
    "SELECT id_formulir FROM formulir_pengunjung
     WHERE id_pengguna = ? LIMIT 1"
);

mysqli_stmt_bind_param($cek, "i", $id_pengguna);
mysqli_stmt_execute($cek);
$hasil_cek = mysqli_stmt_get_result($cek);
$sudah_isi = mysqli_fetch_assoc($hasil_cek);
mysqli_stmt_close($cek);

if ($sudah_isi) {
    header("Location: katalog.php");
    exit;
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama_lengkap"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $tujuan = $_POST["tujuan_kunjungan"] ?? "";
    $minat = $_POST["minat_koleksi"] ?? [];
    $status = $_POST["jenis_pengunjung"] ?? "";
    $sumber = $_POST["sumber_informasi"] ?? "";

    $tujuan_valid = [
        "Edukasi/Pembelajaran",
        "Penelitian",
        "Menambah wawasan",
        "Rekreasi"
    ];

    $status_valid = [
        "Mahasiswa",
        "Dosen",
        "Tenaga Kependidikan",
        "Umum"
    ];

    $sumber_valid = [
        "Teman",
        "Keluarga",
        "Instagram",
        "TikTok",
        "Google",
        "Website Perpustakaan UM",
        "Lainnya"
    ];

    $minat_valid = [
    "Sejarah koleksi",
    "Fungsi dan kegunaan benda",
    "Cara penggunaan benda pada masanya",
    "Perkembangan teknologi dari masa ke masa",
    "Dokumentasi koleksi museum"
];
    

    if (
        $nama === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !in_array($tujuan, $tujuan_valid, true) ||
        !in_array($status, $status_valid, true) ||
        !in_array($sumber, $sumber_valid, true) ||
        !is_array($minat) ||
        count($minat) === 0 ||
        count(array_diff($minat, $minat_valid)) > 0
    ) {
        $pesan = "Periksa kembali seluruh isian formulir.";
    } else {

        $minat_koleksi = implode(", ", $minat);

        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO formulir_pengunjung
            (id_pengguna, nama_lengkap, email,
            jenis_pengunjung, tujuan_kunjungan,
            minat_koleksi, sumber_informasi)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "issssss",
            $id_pengguna,
            $nama,
            $email,
            $status,
            $tujuan,
            $minat_koleksi,
            $sumber
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: katalog.php");
            exit;
        } else {
            $pesan = "Formulir gagal disimpan. Silakan coba lagi.";
        }

        mysqli_stmt_close($stmt);
    }
}

$judul_halaman = "Formulir Pengunjung";
include "layout/header.php";
?>

<div class="formulir-kunjungan">

    <h2>Formulir Kunjungan Museum</h2>

    <p>
        Silakan lengkapi formulir berikut sebelum menjelajahi
        koleksi Museum Digital Perpustakaan UM.
    </p>

    <?php if ($pesan !== ""): ?>
        <p class="status status-gagal">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php endif; ?>

    <form method="POST" class="form-sederhana"
          id="formKunjungan">

        <label for="nama_lengkap">Nama Lengkap *</label>
        <input
            type="text"
            id="nama_lengkap"
            name="nama_lengkap"
            value="<?= htmlspecialchars($_SESSION["nama"] ?? "") ?>"
            required
        >

        <label for="email">Alamat Email *</label>
        <input
            type="email"
            id="email"
            name="email"
            placeholder="Contoh: nama@email.com"
            required
        >

        <fieldset>
            <legend>Tujuan Kunjungan *</legend>

            <?php
            $pilihan_tujuan = [
                "Edukasi/Pembelajaran",
                "Penelitian",
                "Menambah wawasan",
                "Rekreasi"
            ];
            ?>

            <?php foreach ($pilihan_tujuan as $pilihan): ?>
                <label>
                    <input type="radio"
                           name="tujuan_kunjungan"
                           value="<?= htmlspecialchars($pilihan) ?>"
                           required>
                    <?= htmlspecialchars($pilihan) ?>
                </label>
            <?php endforeach; ?>
        </fieldset>

       
<fieldset id="pilihanMinat">
    <legend>Informasi yang Ingin Diketahui dari Koleksi Museum *</legend>

    <?php
    $kategori = [
        "Sejarah koleksi",
        "Fungsi dan kegunaan benda",
        "Cara penggunaan benda pada masanya",
        "Perkembangan teknologi dari masa ke masa",
        "Dokumentasi koleksi museum"
    ];
    ?>

    <p class="catatan-form">
        Kamu dapat memilih lebih dari satu jawaban.
    </p>

    <?php foreach ($kategori as $item): ?>
        <label>
            <input
                type="checkbox"
                name="minat_koleksi[]"
                value="<?= htmlspecialchars($item) ?>"
            >
            <?= htmlspecialchars($item) ?>
        </label>
    <?php endforeach; ?>

    <small id="pesanMinat" class="status status-gagal"
           style="display:none">
        Pilih minimal satu informasi yang ingin diketahui.
    </small>
</fieldset>


        <label for="jenis_pengunjung">Status Pengunjung *</label>
        <select id="jenis_pengunjung"
                name="jenis_pengunjung" required>
            <option value="">Pilih status pengunjung</option>
            <option value="Mahasiswa">Mahasiswa</option>
            <option value="Dosen">Dosen</option>
            <option value="Tenaga Kependidikan">
                Tenaga Kependidikan
            </option>
            <option value="Umum">Umum</option>
        </select>

        <label for="sumber_informasi">
            Mengetahui Website dari Mana? *
        </label>

        <select id="sumber_informasi"
                name="sumber_informasi" required>
            <option value="">Pilih sumber informasi</option>
            <option value="Teman">Teman</option>
            <option value="Keluarga">Keluarga</option>
            <option value="Instagram">Instagram</option>
            <option value="TikTok">TikTok</option>
            <option value="Google">Google</option>
            <option value="Website Perpustakaan UM">
                Website Perpustakaan UM
            </option>
            <option value="Lainnya">Lainnya</option>
        </select>

        <button type="submit" class="btn">
            Kirim Formulir
        </button>

    </form>
</div>

<script>
document.getElementById("formKunjungan").addEventListener("submit", function(e) {
    const pilihan = document.querySelectorAll(
        'input[name="minat_koleksi[]"]:checked'
    );

    const pesan = document.getElementById("pesanMinat");

    if (pilihan.length === 0) {
        e.preventDefault();
        pesan.style.display = "block";
    } else {
        pesan.style.display = "none";
    }
});
</script>

<?php include "layout/footer.php"; ?>
