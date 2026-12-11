<?php
// Memulai sesi kalau belum dimulai.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Dipanggil di halaman yang hanya boleh dibuka setelah login.
// Belum login -> dilempar ke login.php, dan nama halaman yang dituju diingat (?tujuan=...)
function wajib_login()
{
    if (!isset($_SESSION["username"])) {
        header("Location: login.php?tujuan=" . urlencode(basename($_SERVER["PHP_SELF"])));
        exit;
    }
}

// Dipanggil di halaman khusus admin.
// Sudah login tapi bukan admin -> dikembalikan ke beranda.
function wajib_admin()
{
    wajib_login();
    if (($_SESSION["role"] ?? "") !== "admin") {
        header("Location: beranda.php");
        exit;
    }
}