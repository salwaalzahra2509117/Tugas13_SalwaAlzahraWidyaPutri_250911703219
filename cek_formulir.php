
<?php
require_once "service/auth.php";
require_once "service/database.php";

// Pastikan pengguna sudah login
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

// Admin tidak perlu mengisi formulir
if ($_SESSION["role"] === "admin") {
    header("Location: kelola_koleksi.php");
    exit;
}

// Periksa apakah akun sudah pernah mengisi formulir
$id_pengguna = (int) $_SESSION["id_pengguna"];

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id_formulir FROM formulir_pengunjung
     WHERE id_pengguna = ? LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $id_pengguna);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

// Tentukan halaman tujuan
if ($data) {
    header("Location: katalog.php");
} else {
    header("Location: formulir_pengunjung.php");
}

exit;
?>
