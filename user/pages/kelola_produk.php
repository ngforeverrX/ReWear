<?php
$id_user = $_SESSION['id_user'];
?>

<?php

$produk = $db->sql("
    SELECT * FROM  produk
    WHERE id_users = '$id_user' 
    ORDER BY created_at DESC
"); ?>

<section class="section" id="products" aria-labelledby="prod-h">
    <div class="container">
        <div class="section__head">
            <div>
                <p class="eyebrow">YOUR KATALOG</p>
                <h2 class="section__title" id="prod-h">Kelola semua produk anda</h2>
            </div>
        </div>



        <div class="filters" role="tablist" aria-label="Filter products by category">
            <button class="filter is-active" data-filter="all" role="tab" aria-selected="true">Semua</button>
            <?php foreach ($kategori as $k): ?>
                <button class="filter" data-filter="<?= $k['id_kategori'] ?>" role="tab" aria-selected="false">
                    <?= htmlspecialchars($k['nama_kategori']) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="pgrid" data-products id="produk">

            <?php foreach ($produk as $d): ?>
                <article class="pcard reveal" data-category="<?= $d['id_kategori'] ?>">
                    <div class="pcard__media">
                        <!-- <span class='badge-emp badge-emp--sale'>Sale</span> -->
                        <!-- <button class='pcard__wish' type='button' aria-label='<?= $d['nama_produk'] ?>' aria-pressed='false'>
                            <svg width='20' height='20' viewBox='0 0 24 24' fill='none' aria-hidden='true'>
                                <path
                                    d='M12 20s-7-4.35-9.2-8.3C1.1 8.4 2.6 5 6 5c2 0 3.2 1.2 4 2.3C10.8 6.2 12 5 14 5c3.4 0 4.9 3.4 3.2 6.7C19 15.65 12 20 12 20Z'
                                    stroke='currentColor' stroke-width='1.8' stroke-linejoin='round' />
                            </svg>
                        </button> -->

                        <a class="pcard__imglink">
                            <img src="../uploads/products/<?= htmlspecialchars($d['gambar']) ?>" width="300" height="300"
                                loading="lazy" alt="<?= htmlspecialchars($d['nama_produk']) ?>">
                        </a>
                    </div>

                    <div class="pcard__body">
                        <span class="pcard__cat"><?= htmlspecialchars($d['nama_kategori']) ?></span>
                        <h3 class="pcard__title">
                            <a class="<?= $d['id_produk'] ?>">
                                <?= htmlspecialchars($d['nama_produk']) ?>
                            </a>
                        </h3>

                        <!-- <div class='pcard__rate'><span class='stars' style='--rate:96%' aria-hidden='true'></span><span
                            class='pcard__rnum'>4.8</span></div> -->

                        <div class="pcard__price">
                            <span class="price-now">Rp <?= number_format($d['harga'], 0, ',', '.') ?></span>
                            <!-- <span class='price-was'>$179.00</span> -->
                        </div>

                        <?php if ($d['status'] == 'tersedia'): ?>
                            <div class="btn-group d-flex mb-2" role="group">
                                <a href="index.php?page=hapus_produk&id_produk=<?= $d['id_produk'] ?>"
                                    onclick="return confirm('Yakin ingin menghapus produk ini?, penghapusan tidak bisa dibatalkan!')"
                                    class="btn btn-danger w-50">Hapus</a>

                                <a href="index.php?page=edit_produk&id_produk=<?= $d['id_produk'] ?>"
                                    class="btn btn-warning w-50">Edit</a>
                            </div>

                        <?php elseif ($d['status'] == 'dipesan'): ?>
                            <div class="text-center mb-2">
                                <span class="btn btn-warning w-100">Sedang Diproses</span>
                            </div>

                        <?php elseif ($d['status'] == 'terjual'): ?>
                            <div class="text-center mb-2">
                                <span class="btn btn-success w-100">Terjual</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="pgrid__empty" data-empty hidden>Tidak ada produk ditemukan dalam kategori ini</p>
    </div>
</section>