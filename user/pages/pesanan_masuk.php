<?php
$id_user = $_SESSION['id_user'];

if (isset($_GET['aksi']) && isset($_GET['id_order'])) {
    $id_order = $_GET['id_order'];
    $status = $_GET['aksi'];

    if ($status == 'diproses' || $status == 'dibatalkan' || $status == 'selesai') {

        $cek = $db->sql("
            SELECT orders.id_produk
            FROM orders
            JOIN produk ON orders.id_produk = produk.id_produk
            WHERE orders.id_order = '$id_order'
            AND produk.id_users = '$id_user'
            AND orders.status_pesanan IN ('menunggu', 'diproses')
        ");

        if (!empty($cek)) {
            $id_produk = $cek[0]['id_produk'];

            $db->sql("
                UPDATE orders
                SET status_pesanan = '$status'
                WHERE id_order = '$id_order'
            ");

            if ($status == 'dibatalkan') {
                $db->sql("
                    UPDATE produk
                    SET status = 'tersedia'
                    WHERE id_produk = '$id_produk'
                ");
            }

            if ($status == 'selesai') {
                $db->sql("
                UPDATE produk
                SET status = 'terjual'
                WHERE id_produk = '$id_produk'
            ");
            }
        }
    }

    echo "<script>window.location='index.php?page=pesanan_masuk';</script>";
    exit;
}

$pesanan = $db->sql("
    SELECT orders.*, produk.nama_produk, users.nama AS nama_pembeli
    FROM orders
    JOIN produk ON orders.id_produk = produk.id_produk
    JOIN users ON orders.id_buyer = users.id_user
    WHERE produk.id_users = '$id_user'
    ORDER BY orders.tanggal_order DESC
");
?>

<div class="container mt-4">
    <h3>Pesanan Masuk</h3>

    <table class="table table-bordered mt-3">
        <tr>
            <th>No</th>
            <th>Produk</th>
            <th>Pembeli</th>
            <th>Harga</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; ?>
        <?php foreach ($pesanan as $p): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $p['nama_produk'] ?></td>
                <td><?= $p['nama_pembeli'] ?></td>
                <td>Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
                <td><?= $p['status_pesanan'] ?></td>
                <td>
                    <?php if ($p['status_pesanan'] == 'menunggu'): ?>
                        <a href="index.php?page=pesanan_masuk&aksi=diproses&id_order=<?= $p['id_order'] ?>"
                            class="btn btn-success btn-sm">Terima</a>
                        <a href="index.php?page=pesanan_masuk&aksi=dibatalkan&id_order=<?= $p['id_order'] ?>"
                            class="btn btn-danger btn-sm">Tolak</a>
                    <?php elseif ($p['status_pesanan'] == 'diproses'): ?>
                        <a href="index.php?page=pesanan_masuk&aksi=selesai&id_order=<?= $p['id_order'] ?>"
                            class="btn btn-primary btn-sm">Selesaikan</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>