<?php

$p = $_GET['page'] ?? 'katalog';

switch ($p) {
    case 'katalog':
        require_once 'pages/katalog.php';
        break;

    case 'jual_produk':
        require_once 'pages/jual_produk.php';
        break;

    case 'kelola_produk':
        require_once 'pages/kelola_produk.php';
        break;

    case 'edit_produk':
        require_once 'pages/edit_produk.php';
        break;

    case 'hapus_produk':
        require_once 'pages/hapus_produk.php';
        break;

    case 'detail_produk':
        require_once 'pages/detail_produk.php';
        break;

    case 'checkout':
        require_once 'pages/checkout.php';
        break;

    case 'riwayat_pesanan':
        require_once 'pages/riwayat_pesanan.php';
        break;
    case 'pesanan_masuk':
        require_once 'pages/pesanan_masuk.php';
        break;
    default:
        echo "<h2>Halaman tidak ditemukan.</h2>";
        break;
}