<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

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

if (isset($_POST['jual_produk'])) {

    //mengambil data produk dari form berdasarkan atribut name
    $nama_produk = trim($_POST['nama_produk']);
    $id_kategori = $_POST['id_kategori'];
    $harga = $_POST['harga'];
    $kondisi = $_POST['kondisi'];
    $deskripsi = trim($_POST['deskripsi']);

    //mengambil informasi gambar yang diupload pengguna
    $tfile = $_FILES['gambar'];
    //menghilangkan duplikasi nama gambar yg sama
    $gambar = uniqid() . '_' . basename($tfile['name']);

    //membuat array $data untuk mengelompokkan data sesuai kolom tabel produk
    $data = [
        'id_users' => $id_user,
        'id_kategori' => $id_kategori,
        'nama_produk' => $nama_produk,
        'deskripsi' => $deskripsi,
        'harga' => $harga,
        'kondisi' => $kondisi,
        'gambar' => $gambar,
        'status' => 'tersedia'
    ];

    //menyimpan data produk ke database
    $hasil = $db->insert('produk', $data);

    // if ($hasil == 1) {
//     echo "Data berhasil masuk database";
// } else {
//     echo "Data gagal masuk database";
// }

    //memindahkan gambar dari lokasi sementara ke folder uploads/products
    if (!empty($gambar)) {
        move_uploaded_file($tfile['tmp_name'], __DIR__ . '/../../uploads/products/' . $gambar);
    }

    echo "<script>alert('Produk berhasil dijual!');</script>";
    echo "<script>window.location.assign(index.php?page=katalog);</script>";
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
                    <input type="text" name="nama_produk" class="form-control" placeholder="Masukkan nama produk"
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
                    <input type="number" name="harga" class="form-control" placeholder="Contoh: 150000" required>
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
                        placeholder="Jelaskan detail dan kondisi produk" required></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Produk</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*" required>
                    <small class="text-muted">
                        Unggah foto produk dengan format gambar.
                    </small>
                </div>

                <button type="submit" name="jual_produk" class="btn btn-primary">
                    Jual Produk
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