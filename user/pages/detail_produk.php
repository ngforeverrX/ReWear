<?php
$id_produk = $_GET['id_produk'];

$produk = $db->sql("
    SELECT produk.*, users.nama
    FROM produk
    JOIN users ON produk.id_users = users.id_user
    WHERE produk.id_produk = '$id_produk'
");

$produk = $produk[0];
?>

<div class="container py-5">
    <div class="row">

        <!-- Gambar Produk -->
        <div class="col-md-5">
            <img src="../uploads/products/<?= htmlspecialchars($produk['gambar']) ?>" class="img-fluid rounded"
                alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
        </div>

        <!-- Informasi Produk -->
        <div class="col-md-7">
            <h3><?= htmlspecialchars($produk['nama_produk']) ?></h3>

            <h4 class="text-primary">
                Rp <?= number_format($produk['harga'], 0, ',', '.') ?>
            </h4>

            <p>Kondisi: <?php if ($produk['kondisi'] == 'baru') {
                echo 'Baru';
            } elseif ($produk['kondisi'] == 'seperti_baru') {
                echo 'Seperti baru';
            } else {
                echo 'Bekas';
            }
            ?></p>
            <hr>

            <h5>Deskripsi Produk</h5>
            <p><?= nl2br(htmlspecialchars($produk['deskripsi'])) ?></p>

            <hr>

            <h5>Informasi Penjual</h5>
            <p><?= htmlspecialchars($produk['nama']) ?></p>
            <a href="index.php?page=checkout&id_produk=<?= $produk['id_produk'] ?>" class="btn btn-primary">
                Beli Sekarang
            </a>
        </div>

    </div>
</div>