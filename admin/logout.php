<?php
session_start();

// Pastikan file auth & database tetap boleh dipakai, tapi TIDAK menghapus data admin
require_once __DIR__ . "/../main/auth.php";
require_once __DIR__ . "/../main/connect.php";

// HANYA hapus sesi admin
unset($_SESSION['adminId']);
unset($_SESSION['adminUsername']);

session_destroy();

// Arahkan ke login
header("Location: index.php");
exit;
?>
