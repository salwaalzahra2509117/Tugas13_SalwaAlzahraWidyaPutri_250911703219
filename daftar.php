
<?php
require_once "service/auth.php";
require_once __DIR__ . "/service/database.php";

// Jika sudah login, arahkan sesuai role
if (isset($_SESSION["username"])) {

    if (($_SESSION["role"] ?? "") === "admin") {
        header("Location: kelola_koleksi.php");
    } else {
        header("Location: cek_formulir.php");
    }

    exit;
}

$nama = "";
$username = "";
$pesan = "";
$kelas = "status-gagal";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama_lengkap"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    // Validasi data
    if ($nama === "" || $username === "" || $password === "") {

        $pesan = "Semua kolom wajib diisi.";

    } elseif (!preg_match("/^[A-Za-z .'-]{3,100}$/", $nama)) {

        $pesan = "Nama hanya boleh huruf, minimal 3 karakter.";

    } elseif (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $username)) {

        $pesan = "Username 4 sampai 30 karakter: huruf, angka, atau garis bawah.";

    } elseif (strlen($password) < 6) {

        $pesan = "Password minimal 6 karakter.";

    } elseif ($password !== $konfirmasi) {

        $pesan = "Konfirmasi password tidak sama.";

    } else {

        // Periksa username agar tidak ganda
        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id_pengguna FROM pengguna WHERE username = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);
        $akun_ada = mysqli_fetch_assoc($hasil);

        mysqli_stmt_close($cek);

        if ($akun_ada) {

            $pesan = "Username sudah dipakai, pilih yang lain.";

        } else {

            // Enkripsi password
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Role pendaftaran dikunci sebagai pengunjung
            $role = "pengunjung";

            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO pengguna
                (nama_lengkap, username, password, role)
                VALUES (?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $nama,
                $username,
                $hash,
                $role
            );

            if (mysqli_stmt_execute($stmt)) {

                // Ambil ID akun yang baru dibuat
                $id_baru = mysqli_insert_id($koneksi);

                // Buat session otomatis
                session_regenerate_id(true);

                $_SESSION["id_pengguna"] = $id_baru;
                $_SESSION["nama"] = $nama;
                $_SESSION["username"] = $username;
                $_SESSION["role"] = "pengunjung";

                mysqli_stmt_close($stmt);

                // Langsung menuju formulir pengunjung
                header("Location: cek_formulir.php");
                exit;

            } else {

                $pesan = "Gagal membuat akun: " . mysqli_error($koneksi);

                mysqli_stmt_close($stmt);
            }
        }
    }
}

$halaman_publik = true;
$judul_halaman  = "Daftar";
$main_class     = "main-penuh";

include "layout/header.php";
include "layout/auth_atas.php";
?>

<h2>Daftar Akun</h2>
<p class="auth-sub">Buat akun untuk menjelajahi koleksi dan reservasi tur museum.</p>

<?php if ($pesan != "") { ?>
    <p class="status <?= $kelas ?>"><?= htmlspecialchars($pesan) ?></p>
<?php } ?>

<form method="POST" action="daftar.php" class="form-sederhana">
    <p class="catatan-wajib"><span class="wajib">*</span> Wajib diisi</p>

    <label for="nama_lengkap">Nama Lengkap <span class="wajib">*</span></label>
    <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap"
           minlength="3" maxlength="100" pattern="[A-Za-z .'\-]+" title="Hanya huruf, tanpa angka"
           value="<?= htmlspecialchars($nama) ?>" autocomplete="name" required>
    <small>Hanya huruf, minimal 3 karakter.</small>

    <label for="username">Username <span class="wajib">*</span></label>
    <input type="text" id="username" name="username" placeholder="Contoh: salwa_12"
           pattern="[A-Za-z0-9_]{4,30}" title="4 sampai 30 karakter: huruf, angka, atau garis bawah"
           value="<?= htmlspecialchars($username) ?>" autocomplete="username" required>
    <small>4 sampai 30 karakter: huruf, angka, atau garis bawah.</small>

    <label for="password">Password <span class="wajib">*</span></label>
    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter"
           minlength="6" autocomplete="new-password" required>
    <small>Minimal 6 karakter.</small>

    <label for="konfirmasi">Ulangi Password <span class="wajib">*</span></label>
    <input type="password" id="konfirmasi" name="konfirmasi" placeholder="Ketik ulang password"
           autocomplete="new-password" required>

    <button type="submit" class="btn">Buat Akun</button>

    <p class="catatan-form">Sudah punya akun? <a href="login.php">Masuk</a> &middot;
       <a href="index.php">Kembali ke halaman depan</a></p>
</form>

<script>
    // Memberi tahu browser kalau "Ulangi Password" tidak sama dengan "Password"
    const pass = document.getElementById("password");
    const konfirmasi = document.getElementById("konfirmasi");

    function cekKonfirmasi() {
        konfirmasi.setCustomValidity(
            konfirmasi.value !== pass.value ? "Konfirmasi password tidak sama." : ""
        );
    }
    pass.addEventListener("input", cekKonfirmasi);
    konfirmasi.addEventListener("input", cekKonfirmasi);
</script>

<?php
include "layout/auth_bawah.php";
include "layout/footer.php";
?>