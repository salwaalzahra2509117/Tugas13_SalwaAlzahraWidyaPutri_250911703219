<?php
session_start();
$_SESSION = [];       // kosongkan data sesi
session_destroy();    // hancurkan sesinya
header("Location: index.php");
exit;