<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

//memeriksa apakah sesi sudah dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
//memeriksa apakah user memiliki id_user di session, jika tidak masuk ke login
if (!isset($_SESSION['id_user'])) {
    header('Location: ../../login.php');
    exit;
}

//jika ada maka id pengguna disimpan ke $id_user
$id_user = $_SESSION['id_user'];

//ambil data produk yg mau di edit
$id_user = $_SESSION['id_user'];
$id_produk = $_GET['id_produk'];

$produk = $db->sql("
    SELECT * FROM produk
    WHERE id_produk = '$id_produk'
    AND id_users = '$id_user'
");

$produk = $produk[0];

if (isset($_POST['edit_produk'])) {
    //mengambil data produk dari form berdasarkan atribut name
    $nama_produk = $_POST['nama_produk'];
    $id_kategori = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $kondisi = $_POST['kondisi'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $produk['gambar'];

    //mengganti gambar produk hanya jika pengguna memilih gambar baru
    if ($_FILES['gambar']['name'] != '') {
        $gambar = basename($_FILES['gambar']['name']);
        //untuk memindahkan gambar ke folder uploads/products
        move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../../uploads/products/' . $gambar);
    }

    //query untuk edit/update produk
    $db->sql("
        UPDATE produk SET
        nama_produk = '$nama_produk',
        id_kategori = '$id_kategori',
        harga = '$harga',
        kondisi = '$kondisi',
        deskripsi = '$deskripsi',
        gambar = '$gambar'
        WHERE id_produk = '$id_produk' AND id_users = '$id_user'
    ");

    echo "<script>alert('Produk berhasil diperbarui!');</script>";
    echo "<script>window.location.assign('index.php?page=kelola_produk');</script>";
}
?>

<main>
    <section class="container py-5">

        <div class="mb-4">
            <h2>Jual Produk</h2>
            <p class="text-muted">
                Jual barang bekas berkualitas kepada sesama mahasiswa.
            </p>
        </div>

        <div class="card border-0 shadow-sm p-4">
            <form action="" method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control"
                        value="<?= htmlspecialchars($produk['nama_produk']) ?>" placeholder="Masukkan nama produk"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">Pilih kategori</option>

                        <?php foreach ($kategori as $kt) { ?>
                            <option value="<?= $kt['id_kategori'] ?>">
                                <?= htmlspecialchars($kt['nama_kategori']) ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control"
                        value="<?= htmlspecialchars($produk['harga']) ?>" placeholder="Contoh: 150000" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kondisi Barang</label>
                    <select name="kondisi" class="form-select" required>
                        <option value="">Pilih kondisi</option>
                        <option value="baru">Baru</option>
                        <option value="seperti_baru">Seperti Baru</option>
                        <option value="bekas">Bekas</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Produk</label>
                    <textarea name="deskripsi" class="form-control" rows="5"
                        placeholder="Jelaskan detail dan kondisi produk" required><?= htmlspecialchars($produk['deskripsi']) ?>  
                    </textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label">Foto Produk</label>
                    <img src="/ReWear/uploads/products/<?= htmlspecialchars($produk['gambar']) ?>" width="150"
                        class="d-block mb-2">
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto produk.
                    </small>
                </div>

                <button type="submit" name="edit_produk" class="btn btn-primary">
                    Simpan perubahan
                </button>

                <a href="index.php?page=katalog" class="btn btn-outline-secondary">
                    Batal
                </a>

            </form>
        </div>

    </section>
</main>

<?php
// include '../includes/footer.php'; 
?>