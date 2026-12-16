<?php
$p = $_GET['page'] ?? '';

switch ($p) {
    default:
        require_once '../login.php';
        break;
}
?>
