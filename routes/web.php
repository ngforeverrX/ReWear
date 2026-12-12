<?php
$p = $_GET['page'] ?? '';
$id = $_GET['id_user'];

switch ($p) {
    case 'dashboard':
        require_once '../user/dashboard.php';
        break;

    case 'detail-produk':
        require_once '../user/detail_produk.php';
        break;

    case 'jual-produk':
        require_once '../user/jual_produk.php';
        break;

    default:
        require_once '../login.php';
        break;
}

?>