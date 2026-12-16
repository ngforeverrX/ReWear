<?php
session_start();

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'user') {
    header('Location: ../login.php');
    exit;
}
require_once '../config/koneksi.php';

$db = new Database();
$kategori = $db->show('kategori');
$id_user = $_SESSION['id_user'];
$user = $db->sql("
    SELECT * FROM users
    WHERE id_user = '$id_user'
");
$user = $user[0];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <script>document.documentElement.classList.add('js')</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ReWear — Barang lama manfaat baru</title>

    <meta name="description" content="ReWear — Barang lama manfaat baru">
    <meta name="theme-color" content="#0c6b58">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <!-- Announcement bar -->
    <div class="announce" role="region" aria-label="Store announcements">
        <div class="container announce__inner">
            <p class="announce__msg"><span aria-hidden="true">✦&nbsp; Setiap barang punya kesempatan kedua.</p>
            <div class="announce__links">
                <p class="announce__msg">
                    <span aria-hidden="true">
                        Tetap semangat kuliahnya, <?= $user['nama'] ?>!
                        <ion-icon name="heart"></ion-icon>
                    </span>
                </p>
                <!-- <span class="announce__cc" aria-label="Currency">USD $</span> -->
            </div>
        </div>
    </div>

    <!-- Header / Navbar -->
    <header class="site-header" id="site-header">
        <div class="container">
            <nav class="navbar navbar-expand-lg emp-nav" aria-label="Main navigation">
                <a class="navbar-brand emp-brand" href="index.php?page=katalog" aria-label="ReWear home">
                    <span class="emp-brand__mark" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 8h18l-1.6 9.2a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6L4 8Z" stroke="currentColor"
                                stroke-width="2" stroke-linejoin="round" />
                            <path d="M9 8V6.5a4 4 0 0 1 8 0V8" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" />
                        </svg>
                    </span>
                    <span class="emp-brand__name">ReWear</span>
                </a>

                <!-- Search (desktop) -->
                <form method="GET" action="index.php?page=katalog#produk" class="emp-search" role="search"
                    aria-label="Search products">
                    <label for="q" class="visually-hidden">Search products</label>
                    <input id="q" type="search" name="cari" class="emp-search__input"
                        placeholder="Cari produk yang kamu butuhkan..."
                        value="<?= htmlspecialchars($_GET['cari'] ?? '') ?>" autocomplete="off">
                    <button type="submit" class="emp-search__btn" aria-label="Search">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" />
                            <path d="m20 20-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                        </svg>
                    </button>
                </form>

                <div class="emp-nav__actions">
                    <!-- <a href="#" class="emp-iconlink" aria-label="Wishlist">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path
                    d="M12 20s-7-4.35-9.2-8.3C1.1 8.4 2.6 5 6 5c2 0 3.2 1.2 4 2.3C10.8 6.2 12 5 14 5c3.4 0 4.9 3.4 3.2 6.7C19 15.65 12 20 12 20Z"
                    stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                </svg>
                <span class="visually-hidden">Wishlist</span>
            </a> -->
                    <a href="#" class="emp-iconlink" aria-label="Account">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8" />
                            <path d="M5 20c0-3.3 3.1-5.5 7-5.5s7 2.2 7 5.5" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" />
                        </svg>
                        <span class="visually-hidden">Account</span>
                    </a>
                    <a href="/ReWear/logout.php" onclick="return confirm('Yakin ingin Log out?');" class="emp-iconlink"
                        aria-label="Log out">
                        <ion-icon name="log-out-outline"></ion-icon>
                        <span class="visually-hidden">Log out</span>
                    </a>
                    <button type="button" class="emp-cartpill" data-cart-open aria-label="Open cart">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-shopping-cart preview-icon">
                            <path d="m2.05 2.05 1.099-.028a1 1 0 0 1 1.008.815l2.69 14.347A1 1 0 0 0 7.83 18H18" />
                            <path d="M4.563 5h16.435a1 1 0 0 1 .981 1.204l-1.026 6.226A2 2 0 0 1 18.962 14H6.25" />
                            <circle cx="18" cy="20" r="2" />
                            <circle cx="8" cy="20" r="2" />
                        </svg>
                        <span class="emp-cartpill__label">Pesanan</span>

                    </button>

                    <a href="index.php?page=jual_produk" class="emp-cartpill">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-store preview-icon">
                            <path d="M15 21v-5a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v5" />
                            <path
                                d="M17.774 10.31a1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.451 0 1.12 1.12 0 0 0-1.548 0 2.5 2.5 0 0 1-3.452 0 1.12 1.12 0 0 0-1.549 0 2.5 2.5 0 0 1-3.77-3.248l2.889-4.184A2 2 0 0 1 7 2h10a2 2 0 0 1 1.653.873l2.895 4.192a2.5 2.5 0 0 1-3.774 3.244" />
                            <path d="M4 10.95V19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8.05" />
                        </svg>
                        <span class="emp-cartpill__label">Jual produk
                        </span>
                        <!-- <span class="emp-cartpill__count" data-cart-count>0</span> -->
                    </a>

                    <a href="index.php?page=kelola_produk" class="emp-cartpill">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-package-search preview-icon">
                            <path d="M12 22V12" />
                            <path d="M20.27 18.27 22 20" />
                            <path
                                d="M21 10.498V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.729l7 4a2 2 0 0 0 2 .001l.98-.559" />
                            <path d="M3.29 7 12 12l8.71-5" />
                            <path d="m7.5 4.27 8.997 5.148" />
                            <circle cx="18.5" cy="16.5" r="2.5" />
                        </svg>
                        <span class="emp-cartpill__label">Kelola produk
                        </span>
                        <!-- <span class="emp-cartpill__count" data-cart-count>0</span> -->
                    </a>

                    <button class="emp-burger" type="button" aria-expanded="false" aria-controls="mobileMenu"
                        aria-label="Open menu" data-menu-toggle>
                        <span></span><span></span><span></span>
                    </button>
                </div>
            </nav>
        </div>

        <!-- Categories row (desktop) -->
        <div class="emp-catbar">
            <div class="container">
                <ul class="emp-catbar__list" aria-label="Shop categories">
                    <li><a href="#categories" class="is-current"><svg width="16" height="16" viewBox="0 0 24 24"
                                fill="none" aria-hidden="true">
                                <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" />
                            </svg>Semua Kategori</a></li>

                    <?php foreach ($kategori as $kt) { ?>
                        <li>
                            <a href="#products" data-filter-link="<?= $kt['id_kategori'] ?>">
                                <?= htmlspecialchars($kt['nama_kategori']) ?>
                            </a>
                        </li>
                    <?php } ?>

                    <!-- <li><a href="#products" data-filter-link="electronics"><?= $kategori[''] ?></a></li>
            <li><a href="#products" data-filter-link="home">Home &amp; Living</a></li>
            <li><a href="#products" data-filter-link="fashion">Fashion</a></li>
            <li><a href="#products" data-filter-link="sports">Sports</a></li>
            <li><a href="#products" data-filter-link="beauty">Beauty</a></li>
            <li><a href="#deals" class="emp-catbar__deal">Deals</a></li> -->
                </ul>
            </div>
        </div>
    </header>

    <div class="emp-mobile" id="mobileMenu" hidden>
        <form class="emp-search emp-search--mobile" role="search" aria-label="Search products">
            <label for="qm" class="visually-hidden">Search products</label>
            <input id="qm" type="search" class="emp-search__input" placeholder="Search products…" autocomplete="off">
            <button type="submit" class="emp-search__btn" aria-label="Search">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" />
                    <path d="m20 20-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
            </button>
        </form>
        <nav aria-label="Mobile categories">
            <ul class="emp-mobile__list">
                <li><a href="#categories">All Categories</a></li>
                <li><a href="#products" data-filter-link="electronics">Electronics</a></li>
                <li><a href="#products" data-filter-link="home">Home &amp; Living</a></li>
                <li><a href="#products" data-filter-link="fashion">Fashion</a></li>
                <li><a href="#products" data-filter-link="sports">Sports</a></li>
                <li><a href="#products" data-filter-link="beauty">Beauty</a></li>
                <li><a href="#deals">Deals</a></li>
            </ul>
        </nav>
        <div class="emp-mobile__foot">
            <a href="#" class="btn-line">My account</a>
            <a href="#" class="btn-line">Wishlist</a>
        </div>
    </div>

    <?php require_once 'route.php'; ?>
    <!-- Footer -->
    <footer class="foot">
        <div class="container">
            <div class="foot__top">
                <div class="foot__brandcol">
                    <a class="emp-brand emp-brand--foot" href="index.html" aria-label="ReWear home">
                        <span class="emp-brand__mark" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 26 26" fill="none">
                                <path d="M4 8h18l-1.6 9.2a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6L4 8Z"
                                    stroke="currentColor" stroke-width="2" stroke-linejoin="round" />
                                <path d="M9 8V6.5a4 4 0 0 1 8 0V8" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" />
                            </svg>
                        </span>
                        <span class="emp-brand__name">ReWear</span>
                    </a>
                    <p class="foot__blurb">Temukan barang berkualitas dengan harga terjangkau. Jual, beli, dan berikan
                        kesempatan kedua bagi barang yang masih bermanfaat.</p>
                    <ul class="foot__social" aria-label="Social media">
                        <li><a href="#" aria-label="ReWear on X"><svg width="18" height="18" viewBox="0 0 24 24"
                                    fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M18.9 2H22l-7.3 8.4L23 22h-6.8l-5.3-6.9L4.8 22H2l7.8-9L1.5 2h6.9l4.8 6.3L18.9 2Zm-2.4 18h1.9L7.6 4H5.6l10.9 16Z" />
                                </svg></a></li>
                        <li><a href="https://www.instagram.com/ngumarrkh_?hvrq=MXAwN2txc2NsbHRlcg==" target="_blank"
                                aria-label="ReWear on Instagram"><svg width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor"
                                        stroke-width="1.8" />
                                    <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8" />
                                    <circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" />
                                </svg></a></li>
                        <li><a href="#" aria-label="ReWear on Facebook"><svg width="18" height="18" viewBox="0 0 24 24"
                                    fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M14 9h3V5.5h-3c-2.2 0-4 1.8-4 4V12H7v3.5h3V22h3.5v-6.5H16l.5-3.5h-3v-1.7c0-.7.5-1.3 1.3-1.3Z" />
                                </svg></a></li>
                        <li><a href="#" aria-label="ReWear on YouTube"><svg width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" aria-hidden="true">
                                    <rect x="3" y="6" width="18" height="12" rx="3" stroke="currentColor"
                                        stroke-width="1.8" />
                                    <path d="M11 9.5v5l4-2.5-4-2.5Z" fill="currentColor" />
                                </svg></a></li>
                    </ul>
                </div>
                <div class="foot__links">
                    <div class="foot__col">
                        <h3>Shop</h3>
                        <ul>
                            <li> <?php foreach ($kategori as $kt) { ?>
                                <li>
                                    <a href="#products" data-filter-link="<?= $kt['id_kategori'] ?>">
                                        <?= htmlspecialchars($kt['nama_kategori']) ?>
                                    </a>
                                </li>
                            <?php } ?></li>
                            <!-- <li><a href="#products" data-filter-link="home">Home &amp; Living</a></li>
                            <li><a href="#products" data-filter-link="fashion">Fashion</a></li>
                            <li><a href="#products" pwddata-filter-link="sports">Sports</a></li>
                            <li><a href="#deals">Today's deals</a></li> -->
                        </ul>
                    </div>
                    <div class="foot__col">
                        <h3>Help</h3>
                        <ul>
                            <li><a href="#">Track your order</a></li>
                            <li><a href="#">Shipping &amp; delivery</a></li>
                            <li><a href="#">Returns &amp; refunds</a></li>
                            <li><a href="#">Size guides</a></li>
                            <li><a href="#">Contact support</a></li>
                        </ul>
                    </div>
                    <div class="foot__col">
                        <h3>Company</h3>
                        <ul>
                            <li><a href="#">About ReWear</a></li>
                            <li><a href="#">Careers</a></li>
                            <li><a href="#">Sustainability</a></li>
                            <li><a href="#">Affiliates</a></li>
                            <li><a href="#">Press</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="foot__bottom">
                <p>&copy; 2026 ReWear. Barang Lama, Manfaat Baru.
                    <!-- <a href="https://uicookies.com/free-html-website-templates/">Bootstrap templates</a> by uiCookies.</p> -->
                    <!-- <ul class="foot__pay" aria-label="Accepted payment methods">
            <li>Visa</li>
            <li>Mastercard</li>
            <li>Amex</li>
            <li>PayPal</li>
            <li>Apple&nbsp;Pay</li> -->
                    </ul>
            </div>
        </div>
    </footer>

    <!-- Cart drawer -->
    <div class="cart-overlay" data-cart-overlay hidden></div>
    <aside class="cart" id="cartDrawer" aria-label="Shopping cart" aria-modal="true" role="dialog" aria-hidden="true"
        tabindex="-1">
        <div class="cart__head">
            <h2 class="cart__title">Pesanan &nbsp;</h2>
            <button type="button" class="cart__close" data-cart-close aria-label="Close cart">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
            </button>
        </div>
        <!-- <div class="cart__ship" data-ship-wrap>
                <p class="cart__shipmsg" data-ship-msg>Add <strong>$49.00</strong> more for free shipping</p>
                <div class="cart__shipbar"><span data-ship-bar style="width:0%"></span></div>
            </div> -->
        <ul class="cart__items" data-cart-items></ul>
        <div class="cart__empty" data-cart-empty>
            <a href="index.php?page=riwayat_pesanan" class="emp-cartpill">
                <span class="emp-cartpill__label">Pesanan saya
                </span>
                <!-- <span class="emp-cartpill__count" data-cart-count>0</span> -->
            </a>

            <a href="index.php?page=pesanan_masuk" class="emp-cartpill">
                <span class="emp-cartpill__label">Pesanan masuk
                </span>
                <!-- <span class="emp-cartpill__count" data-cart-count>0</span> -->
            </a>
            <button type="button" class="btn-emp btn-emp--ghost" data-cart-close>Mulai belanja</button>
        </div>

    </aside>

    <!-- Toasts -->
    <div class="toasts" data-toasts aria-live="polite" aria-atomic="false"></div>


    <script src="../assets/js/vendor/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>

    <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>
</body>

</html>