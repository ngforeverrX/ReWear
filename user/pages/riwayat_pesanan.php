<?php
$id_user = $_SESSION['id_user'];
// echo "ID User Login: " . $id_user;

$pesanan = $db->sql("
    SELECT orders.*, produk.nama_produk
    FROM orders
    JOIN produk ON orders.id_produk = produk.id_produk
    WHERE orders.id_buyer = '$id_user'
    ORDER BY orders.tanggal_order DESC
");
?>

<div class="container mt-4">
    <h3>Pesanan Saya</h3>

    <table class="table table-bordered mt-3">
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Tanggal</th>
            <th>Total Harga</th>
            <th>Metode Pembayaran</th>
            <th>Status Pesanan</th>
        </tr>

        <?php if (!empty($pesanan)) : ?>
            <?php $no = 1; ?>
            <?php foreach ($pesanan as $p) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $p['nama_produk'] ?></td>
                    <td><?= $p['tanggal_order'] ?></td>
                    <td>Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
                    <td><?= $p['metode_pembayaran'] ?></td>
                    <td><?= $p['status_pesanan'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="6" class="text-center">
                    Kamu belum memiliki pesanan.
                </td>
            </tr>
        <?php endif; ?>
    </table>
</div>