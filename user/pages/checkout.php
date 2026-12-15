<?php
$id_produk = $_GET['id_produk'];

$produk = $db->sql("
    SELECT produk.*, users.nama
    FROM produk
    JOIN users ON produk.id_users = users.id_user
    WHERE produk.id_produk = '$id_produk'
    AND produk.status = 'tersedia'
");

$produk = $produk[0];
?>

<?php
if ($produk['id_users'] == $_SESSION['id_user']) {
    echo "<script>alert('Kamu tidak bisa membeli produk sendiri!');</script>";
    echo "<script>window.location.assign('index.php?page=katalog');</script>";
    exit;
}
if (isset($_POST['buat_pesanan'])) {

    $data = [
        'id_produk' => $id_produk,
        'id_buyer' => $_SESSION['id_user'],
        'total_harga' => $produk['harga'],
        'metode_pembayaran' => 'COD',
        'status_pembayaran' => 'belum_bayar',
        'status_pesanan' => 'menunggu'
    ];

    $db->insert('orders', $data);
    $db->sql("
    UPDATE produk
    SET status = 'dipesan'
    WHERE id_produk = '$id_produk'
    ");

    echo "<script>alert('Pesanan berhasil dibuat!');</script>";
    echo "<script>window.location.assign('index.php?page=katalog');</script>";
}
?>

<div class="container mt-4">
    <h3>Checkout Pesanan</h3>       

    <div class="row mt-3">
        <div class="col-md-6">
            <h5>Detail Produk</h5>

            <img src="../uploads/products/<?= htmlspecialchars($produk['gambar']) ?>" width="300">

            <p>Nama Produk: <?= htmlspecialchars($produk['nama_produk']) ?></p>
            <p>Harga: Rp <?= number_format($produk['harga'], 0, ',', '.') ?></p>
            <p>Penjual: <?= htmlspecialchars($produk['nama']) ?></p>
        </div>

        <div class="col-md-6">
            <h5>Informasi Pembelian</h5>

            <form method="POST">
                <p>Metode Pembayaran: COD (Tunai)</p>
                <p><span class="text-warning">Lokasi default COD ada dikampus</span></p>
                <p>Segala bentuk penipuan dan kerugian pembeli
                    <span class="text-danger">tidak ditanggung admin ReWear</span>
                </p>

                <button type="submit" name="buat_pesanan" class="btn btn-primary">
                    Buat Pesanan
                </button>
            </form>
        </div>
    </div>
</div>