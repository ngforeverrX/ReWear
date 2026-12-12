<?php

$page = $_GET['page'] ?? 'katalog';

$allowed_pages = [
    'katalog',
    'jual_produk',
    'edit_produk',
    'hapus_produk'
];

if (in_array($page, $allowed_pages)) {
    require_once "pages/$page.php";
} else {
    echo "<h2>Halaman tidak ditemukan.</h2>";
}