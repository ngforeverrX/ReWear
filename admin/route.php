<?php

$p = $_GET['page'] ?? 'dashboard';

switch ($p) {
    case 'dashboard':
        require_once 'pages/dashboard.php';
        break;
    case 'daftar_pengguna':
        require_once 'pages/daftar_pengguna.php';
        break;
    case 'produk':
        require_once 'pages/produk.php';
        break;
    default:
        echo "<h2>Halaman tidak ditemukan.</h2>";
        break;
}