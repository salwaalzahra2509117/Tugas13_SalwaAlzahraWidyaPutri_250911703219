
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

$username = "";
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {

        $pesan = "Username dan password wajib diisi.";

    } else {

        // Cari akun berdasarkan username
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT * FROM pengguna WHERE username = ? LIMIT 1"
        );

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $pengguna = mysqli_fetch_assoc($hasil);

        mysqli_stmt_close($stmt);

        // Periksa password
        if ($pengguna && password_verify(
            $password,
            $pengguna["password"]
        )) {

            session_regenerate_id(true);

            $_SESSION["id_pengguna"] = $pengguna["id_pengguna"];
            $_SESSION["username"] = $pengguna["username"];
            $_SESSION["nama"] = $pengguna["nama_lengkap"];
            $_SESSION["role"] = $pengguna["role"];

            // Arahkan sesuai role
            if ($pengguna["role"] === "admin") {

                header("Location: kelola_koleksi.php");

            } else {

                header("Location: cek_formulir.php");

            }

            exit;

        } else {

            $pesan = "Username atau password salah.";

        }
    }
}

$halaman_publik = true;
$judul_halaman = "Masuk";
$main_class = "main-penuh";

include "layout/header.php";
include "layout/auth_atas.php";
?>

<h2>Masuk</h2>
<p class="auth-sub">Masuk untuk menjelajahi koleksi museum.</p>

<?php if ($pesan != "") { ?>
    <p class="status status-gagal">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php } ?>

<form method="POST" action="login.php" class="form-sederhana">

    <label for="username">
        Username <span class="wajib">*</span>
    </label>

    <input
        type="text"
        id="username"
        name="username"
        placeholder="Masukkan username"
        value="<?= htmlspecialchars($username) ?>"
        autocomplete="username"
        required
    >

    <label for="password">
        Password <span class="wajib">*</span>
    </label>

    <input
        type="password"
        id="password"
        name="password"
        placeholder="Masukkan password"
        autocomplete="current-password"
        required
    >

    <button type="submit" class="btn">
        Masuk
    </button>

    <p class="catatan-form">
        Belum punya akun?
        <a href="daftar.php">Daftar di sini</a>
        &middot;
        <a href="index.php">Kembali ke halaman depan</a>
    </p>

</form>

<?php
include "layout/auth_bawah.php";
include "layout/footer.php";
?>