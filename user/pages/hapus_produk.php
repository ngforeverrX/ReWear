<?php

$id=$_GET['id_produk'];
if(!empty($id)){
$db->del("produk",['id_produk'=>$id]);
echo "<script>window.location.assign('index.php?page=kelola_produk');</script>";
}