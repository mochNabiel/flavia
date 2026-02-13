<!-- FILE INI DIGUNAKAN UNTUK MELAKUKAN PENGECEKAN LOGIN ADMIN, JIKA BELUM LOGIN MAKA AKAN DIARAHKAN KE HALAMAN LOGIN -->
<?php
session_start();

/* Anti cache browser */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

if (!isset($_SESSION['admin_login'])) {
    header("Location: login.php");
    exit;
}
