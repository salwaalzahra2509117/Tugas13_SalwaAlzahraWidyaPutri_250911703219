<?php
require_once "service/auth.php";
wajib_admin();

include "service/database.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
mysqli_query($koneksi, "DELETE FROM koleksi_museum WHERE id_koleksi = $id");

header("Location: kelola_koleksi.php?pesan=hapus");
exit;