<?php
date_default_timezone_set("Asia/Jakarta");
$judul_halaman = "Reservasi Tur";

// Data sesi tur (simulasi): jumlah pustakawan yang bertugas pada tiap sesi per hari
$daftar_sesi = [
    "pagi"  => ["nama" => "Pagi (09.00)",  "pustakawan" => 2],
    "siang" => ["nama" => "Siang (13.00)", "pustakawan" => 1],
    "sore"  => ["nama" => "Sore (15.00)",  "pustakawan" => 0],
];

$maks_peserta        = 30;
$peserta_per_pemandu = 10;
$hari_ini            = date("Y-m-d");

// Inisialisasi variabel
$nama_pengunjung       = trim($_POST["nama"] ?? "");
$tanggal_kunjungan     = $_POST["tanggal"] ?? "";
$jumlah_peserta        = (int) ($_POST["jumlah"] ?? 0);
$sesi_dipilih          = $_POST["sesi"] ?? "";
$pustakawan_dibutuhkan = 0;
$pustakawan_tersedia   = 0;
$pesan                 = "";
$berhasil              = false;
$tampil_sesi           = false;
$tanggal_tampil        = "";

// Logika pemrosesan
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($nama_pengunjung === "") {
        $pesan = "Nama wajib diisi.";
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_kunjungan) || $tanggal_kunjungan < $hari_ini) {
        $pesan = "Pilih tanggal kunjungan hari ini atau setelahnya.";
    } elseif ($jumlah_peserta < 1 || $jumlah_peserta > $maks_peserta) {
        $pesan = "Jumlah peserta harus 1 sampai $maks_peserta.";
    } elseif (!isset($daftar_sesi[$sesi_dipilih])) {
        $pesan = "Sesi yang dipilih tidak valid.";
    } else {
        $tampil_sesi           = true;
        $sesi                  = $daftar_sesi[$sesi_dipilih];
        $tanggal_tampil        = date("d/m/Y", strtotime($tanggal_kunjungan));
        $pustakawan_tersedia   = $sesi["pustakawan"];
        $pustakawan_dibutuhkan = (int) ceil($jumlah_peserta / $peserta_per_pemandu);

        if ($pustakawan_dibutuhkan <= $pustakawan_tersedia) {
            $kode_reservasi = "TUR-" . strtoupper(substr(md5($nama_pengunjung . $tanggal_kunjungan . $sesi_dipilih), 0, 6));
            $berhasil = true;
            $pesan = "Reservasi berhasil, " . htmlspecialchars($nama_pengunjung) . "! "
                   . "Tanggal " . $tanggal_tampil . ", sesi " . $sesi["nama"]
                   . " untuk " . $jumlah_peserta . " peserta, "
                   . "didampingi " . $pustakawan_dibutuhkan . " pustakawan. "
                   . "Kode reservasi: " . $kode_reservasi . ".";
        } elseif ($pustakawan_tersedia === 0) {
            $pesan = "Maaf, belum ada pustakawan yang bertugas pada sesi " . $sesi["nama"]
                   . " tanggal " . $tanggal_tampil . ". Silakan pilih sesi lain.";
        } else {
            $pesan = "Maaf, sesi " . $sesi["nama"] . " tanggal " . $tanggal_tampil
                   . " hanya memiliki " . $pustakawan_tersedia . " pustakawan, sedangkan "
                   . $jumlah_peserta . " peserta membutuhkan " . $pustakawan_dibutuhkan
                   . " pustakawan (satu pustakawan memandu maksimal " . $peserta_per_pemandu
                   . " peserta). Kurangi jumlah peserta atau pilih sesi lain.";
        }
    }
}

include "layout/header.php";
?>

<section class="card">
    <h2>Reservasi Tur Berpemandu</h2>
    <p>Koleksi Museum Digital Perpustakaan UM juga tersimpan secara fisik di perpustakaan.
       Reservasi tur untuk melihatnya langsung bersama pustakawan yang akan memandu kunjungan Anda.
       Tur tersedia setiap hari dalam tiga sesi. Satu pustakawan memandu maksimal
       <?= $peserta_per_pemandu ?> peserta.</p>

    <form method="post" action="reservasi.php">
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap"
                   value="<?= htmlspecialchars($nama_pengunjung) ?>">
        </div>

        <div class="form-group">
            <label for="tanggal">Tanggal Kunjungan</label>
            <input type="date" id="tanggal" name="tanggal" min="<?= $hari_ini ?>"
                   value="<?= htmlspecialchars($tanggal_kunjungan) ?>">
        </div>

        <div class="form-group">
            <label for="jumlah">Jumlah Peserta (maksimal <?= $maks_peserta ?>)</label>
            <input type="number" id="jumlah" name="jumlah" min="1" max="<?= $maks_peserta ?>"
                   value="<?= $jumlah_peserta > 0 ? $jumlah_peserta : "" ?>">
        </div>

        <div class="form-group">
            <label for="sesi">Sesi Kunjungan</label>
            <select id="sesi" name="sesi">
                <?php foreach ($daftar_sesi as $kunci => $s): ?>
                    <option value="<?= $kunci ?>" <?= $sesi_dipilih === $kunci ? "selected" : "" ?>>
                        <?= $s["nama"] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btn">Reservasi Sekarang</button>
    </form>

    <?php if ($pesan !== ""): ?>
        <div class="hasil <?= $berhasil ? "sukses" : "gagal" ?>">
            <h3>Hasil Reservasi</h3>
            <p><?= $pesan ?></p>
        </div>
    <?php endif; ?>
</section>

<?php if ($tampil_sesi): ?>
<section class="card">
    <h2>Ketersediaan Pustakawan, <?= $tanggal_tampil ?></h2>
    <?php foreach ($daftar_sesi as $kunci => $s): ?>
        <p>
            <strong><?= $s["nama"] ?></strong>:
            <?php if ($s["pustakawan"] > 0): ?>
                <?= $s["pustakawan"] ?> pustakawan bertugas
                (dapat memandu hingga <?= $s["pustakawan"] * $peserta_per_pemandu ?> peserta)
            <?php else: ?>
                belum ada pustakawan yang bertugas
            <?php endif; ?>
            <?= $kunci === $sesi_dipilih ? "(sesi yang Anda pilih)" : "" ?>
        </p>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<?php include "layout/footer.php"; ?>