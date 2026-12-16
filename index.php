<?php
session_start();

require_once 'config/koneksi.php';

$db = new Database();
$keyword = addslashes(trim($_GET['cari'] ?? ''));

$produk = $db->sql("
    SELECT produk.*, kategori.nama_kategori, users.nama
    FROM produk
    JOIN kategori ON produk.id_kategori = kategori.id_kategori
    JOIN users ON produk.id_users = users.id_user
    WHERE produk.status = 'tersedia'
    AND produk.nama_produk LIKE '%$keyword%'
    ORDER BY produk.created_at DESC
");

$kategori = $db->show('kategori');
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

  <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <!-- Announcement bar -->
  <div class="announce" role="region" aria-label="Store announcements">
    <div class="container announce__inner">
      <p class="announce__msg"><span aria-hidden="true">✦ Setiap barang punya kesempatan kedua.</p>
      <div class="announce__links">
        <a href="#">Track order</a>
        <a href="#">Help</a>
        <!-- <span class="announce__cc" aria-label="Currency">USD $</span> -->
      </div>
    </div>
  </div>

  <!-- Header / Navbar -->
  <header class="site-header" id="site-header">
    <div class="container">
      <nav class="navbar navbar-expand-lg emp-nav" aria-label="Main navigation">
        <a class="navbar-brand emp-brand" href="index.php" aria-label="ReWear home">
          <span class="emp-brand__mark" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M4 8h18l-1.6 9.2a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6L4 8Z" stroke="currentColor" stroke-width="2"
                stroke-linejoin="round" />
              <path d="M9 8V6.5a4 4 0 0 1 8 0V8" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
          </span>
          <span class="emp-brand__name">ReWear</span>
        </a>

        <!-- Search (desktop) -->
        <form method="GET" action="index.php#produk" class="emp-search" role="search" aria-label="Search products">
          <label for="q" class="visually-hidden">Search products</label>
          <input id="q" type="search" name="cari" class="emp-search__input"
            placeholder="Cari produk yang kamu butuhkan..." value="<?= htmlspecialchars($_GET['cari'] ?? '') ?>"
            autocomplete="off">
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
          <a href="<?= isset($_SESSION['id_user']) ? 'user/index.php?page=kelola_produk' : 'login.php' ?>"
            class="emp-iconlink" aria-label="Account">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8" />
              <path d="M5 20c0-3.3 3.1-5.5 7-5.5s7 2.2 7 5.5" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" />
            </svg>
            <span class="visually-hidden">Account</span>
          </a>
          <!-- <a href="/ReWear/logout.php" onclick="return confirm('Yakin ingin Log out?');" class="emp-iconlink"
            aria-label="Log out">
            <ion-icon name="log-out-outline"></ion-icon>
            <span class="visually-hidden">Log out</span>
          </a> -->
          <button type="button" class="emp-cartpill" data-cart-open aria-label="Open cart">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              class="lucide lucide-shopping-cart preview-icon">
              <path d="m2.05 2.05 1.099-.028a1 1 0 0 1 1.008.815l2.69 14.347A1 1 0 0 0 7.83 18H18" />
              <path d="M4.563 5h16.435a1 1 0 0 1 .981 1.204l-1.026 6.226A2 2 0 0 1 18.962 14H6.25" />
              <circle cx="18" cy="20" r="2" />
              <circle cx="8" cy="20" r="2" />
            </svg>
            <span class="emp-cartpill__label">Keranjang</span>
            <span class="emp-cartpill__count" data-cart-count>0</span>
          </button>

          <a href="<?= isset($_SESSION['id_user']) ? 'user/index.php?page=jual_produk' : 'login.php' ?>"
            class="emp-cartpill">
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

          <a href="<?= isset($_SESSION['id_user']) ? 'user/index.php?page=kelola_produk' : 'login.php' ?>"
            class="emp-cartpill">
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
          <li><a href="#categories" class="is-current"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              </svg>Semua Kategori</a></li>

          <?php foreach ($kategori as $kt) { ?>
            <li>
              <a href="#products" data-filter-link="<?= $kt['id_kategori'] ?>">
                <?= htmlspecialchars($kt['nama_kategori']) ?>
              </a>
            </li>
          <?php } ?>

          <!-- <li><a href="#products" data-filter-link="electronics"><?= $kategori[''] ?></a></li>
          <li><a href="#products" data-filter-link="home">Home & Living</a></li>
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
        <li><a href="#products" data-filter-link="home">Home & Living</a></li>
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

  <main id="main">

    <!-- Hero -->
    <section class="hero" aria-label="Featured promotion">
      <div class="container">
        <div class="hero__grid">
          <div class="hero__main">
            <p class="hero__eyebrow reveal">Summer Sale · Up to 40% off</p>
            <h1 class="hero__title reveal">Barang Layak, Harga Bersahabat. <em>dalam satu platform</em></h1>
            <p class="hero__lead reveal">Temukan berbagai barang bekas berkualitas dari sesama mahasiswa. Mulai
              dari elektronik, fashion, buku, hingga perlengkapan kuliah. Belanja lebih hemat dan temukan
              manfaat baru dari setiap barang.
            </p>
            <div class="hero__cta reveal">
              <a href="#products" class="btn-emp btn-emp--primary">Jelajahi produk</a>
              <a href="#categories" class="btn-emp btn-emp--ghost">Lihat kategori</a>
            </div>
            <ul class="hero__meta reveal">
              <li><strong>2M+</strong> happy customers</li>
              <li><strong>4.8/5</strong> average rating</li>
              <li><strong>30-day</strong> free returns</li>
            </ul>
          </div>
          <div class="hero__media">
            <img src="assets/images/hero-product.jpeg" width="640" height="720"
              alt="A curated flat-lay of headphones, a smart watch, sneakers and home goods on a bright surface"
              fetchpriority="high" class="hero__img">
            <div class="hero__badge" aria-hidden="true">
              <span class="hero__badge-off">-40%</span>
              <span class="hero__badge-txt">Season<br>Deals</span>
            </div>
          </div>
        </div>

        <!-- Secondary promo cards -->
        <div class="hero__promos">
          <a href="#products" class="promo promo--a reveal" data-filter-link="1">
            <img src="assets/images/elektronik.jpeg" width="360" height="220" loading="lazy"
              alt="Wireless earbuds and a smart speaker on a teal backdrop">
            <div class="promo__body">
              <span class="promo__kicker">Produk baru</span>
              <span class="promo__title">Elektronik mulai dari Rp 20.000</span>
              <span class="promo__link">Belanja sekarang →</span>
            </div>
          </a>
          <a href="#products" class="promo promo--b reveal" data-filter-link="4">
            <img src="assets/images/perlengkapan.jpeg" width="360" height="220" loading="lazy"
              alt="A styled shelf with a ceramic lamp, mugs and folded linens">
            <div class="promo__body">
              <span class="promo__kicker">Butuh perlengkapan kuliah?</span>
              <span class="promo__title">Kebutuhan kuliah & aksesoris</span>
              <span class="promo__link">Belanja sekarang →</span>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- Shop by category -->
    <section class="section" id="categories" aria-labelledby="cat-h">
      <div class="container">
        <div class="section__head">
          <div>
            <p class="eyebrow">Browse the store</p>
            <h2 class="section__title" id="cat-h">Belanja berdasarkan kategori</h2>
          </div>
          <a href="#products" class="section__link">Lihat semua produk →</a>
        </div>
        <div class="cats">

          <?php foreach ($kategori as $kt) { ?>
            <a href="#products" class="cat reveal" data-filter-link="<?= $kt['id_kategori'] ?>">
              <span class="cat__img"><img src="assets/images/kategori/<?= htmlspecialchars($kt['gambar']) ?>" width="200"
                  height="200" loading="lazy" alt="Over-ear headphones"></span>
              <span class="cat__name"><?= htmlspecialchars($kt['nama_kategori']) ?></span>
              <!-- <span class="cat__count">320+ items</span> -->
            </a>
          <?php } ?>

          <!-- <a href="#products" class="cat reveal" data-filter-link="home">
            <span class="cat__img"><img src="assets/images/cat-home.jpg" width="200" height="200" loading="lazy"
                alt="A ceramic table lamp"></span>
            <span class="cat__name">Home & Living</span>
            <span class="cat__count">540+ items</span>
          </a>
          <a href="#products" class="cat reveal" data-filter-link="fashion">
            <span class="cat__img"><img src="assets/images/cat-fashion.jpg" width="200" height="200" loading="lazy"
                alt="A folded leather wallet"></span>
            <span class="cat__name">Fashion</span>
            <span class="cat__count">780+ items</span>
          </a>
          <a href="#products" class="cat reveal" data-filter-link="sports">
            <span class="cat__img"><img src="assets/images/cat-sports.jpg" width="200" height="200" loading="lazy"
                alt="A pair of running shoes"></span>
            <span class="cat__name">Sports</span>
            <span class="cat__count">410+ items</span>
          </a>
          <a href="#products" class="cat reveal" data-filter-link="beauty">
            <span class="cat__img"><img src="assets/images/cat-beauty.jpg" width="200" height="200" loading="lazy"
                alt="A glass serum dropper bottle"></span>
            <span class="cat__name">Beauty</span>
            <span class="cat__count">260+ items</span>
          </a>
          <a href="#deals" class="cat cat--deal reveal">
            <span class="cat__img"><img src="assets/images/cat-deals.jpg" width="200" height="200" loading="lazy"
                alt="A gift box with a sale tag"></span>
            <span class="cat__name">Deals</span>
            <span class="cat__count">Save up to 40%</span> -->
          </a>
        </div>
      </div>
    </section>

    <!-- Deal of the day -->
    <section class="section deal" id="deals" aria-labelledby="deal-h">
      <div class="container">
        <div class="deal__card reveal">
          <div class="deal__media">
            <img src="assets/images/deal-earbuds.jpg" width="520" height="440" loading="lazy"
              alt="Orbit Pro wireless earbuds with charging case">
            <span class="deal__flag">Deal of the day</span>
          </div>
          <div class="deal__body">
            <p class="eyebrow eyebrow--light">Today only · while stocks last</p>
            <h2 class="deal__title" id="deal-h">Orbit Pro Wireless Earbuds</h2>
            <!-- <div class="deal__rating" aria-label="Rated 4.9 out of 5">
              <span class="stars" style="--rate:98%" aria-hidden="true"></span>
              <span class="deal__reviews">4.9 (2,140 reviews)</span>
            </div> -->
            <p class="deal__desc">Active noise cancelling, 36-hour battery with the case, and a secure sport fit. Our
              lowest price of the season — only for the next few hours.</p>
            <div class="deal__price">
              <span class="price-now">Rp 100.000</span>
              <span class="price-was">Rp 150.000</span>
              <span class="price-save">Save 33,3%</span>
            </div>
            <div class="deal__count" role="timer" aria-live="off" aria-label="Time remaining on this deal">
              <div class="cd" data-countdown>
                <span class="cd__unit"><b data-cd="hours">00</b><small>Hrs</small></span>
                <span class="cd__sep">:</span>
                <span class="cd__unit"><b data-cd="minutes">00</b><small>Min</small></span>
                <span class="cd__sep">:</span>
                <span class="cd__unit"><b data-cd="seconds">00</b><small>Sec</small></span>
              </div>
            </div>
            <div class="deal__stock">
              <div class="deal__stockbar"><span style="width:38%"></span></div>
              <p><strong>76 sold</strong> · only 24 left in stock</p>
            </div>
            <button class="btn-emp btn-emp--primary btn-emp--lg" type="button" data-add-to-cart data-id="orbit-pro"
              data-name="Orbit Pro Wireless Earbuds" data-price="59.00" data-img="assets/images/deal-earbuds.jpg">Add
              to cart · $59.00</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured products -->
    <section class="section" id="products" aria-labelledby="prod-h">
      <div class="container">
        <div class="section__head">
          <div>
            <p class="eyebrow">Handpicked this week</p>
            <h2 class="section__title" id="prod-h">Featured products</h2>
          </div>
        </div>

        <div class="filters" role="tablist" aria-label="Filter products by category">
          <button class="filter is-active" data-filter="all" role="tab" aria-selected="true">Semua</button>
          <?php foreach ($kategori as $k): ?>
            <button class="filter" data-filter="<?= htmlspecialchars($k['id_kategori']) ?>" role="tab"
              aria-selected="false">
              <?= htmlspecialchars($k['nama_kategori']) ?>
            </button>
          <?php endforeach; ?>
          <!-- <button class="filter" data-filter="" role="tab" aria-selected="false">Elektronik</button>
          <button class="filter" data-filter="home" role="tab" aria-selected="false">Fashion</button>
          <button class="filter" data-filter="fashion" role="tab" aria-selected="false">Buku</button>
          <button class="filter" data-filter="sports" role="tab" aria-selected="false">Perlengkapan Kuliah</button>
          <button class="filter" data-filter="beauty" role="tab" aria-selected="false">Aksesoris</button> -->
        </div>

        <div class="pgrid" data-products id="produk">
          <?php
          if (empty($produk)) {
            ?>
            <div class="text-center py-5" style="text-align: center; width:100%;">
              <h4>Produk tidak ditemukan</h4>
              <p class="text-muted">
                Maaf, produk yang kamu cari belum tersedia.
              </p>
            </div>
            <?php
          } else {
            foreach ($produk as $d) {
              ?>
              <article class='pcard reveal' data-category='<?= $d['id_kategori'] ?>'>
                <div class='pcard__media'>
                  <!-- <span class='badge-emp badge-emp--sale'>Sale</span> -->
                  <!-- <button class='pcard__wish' type='button' aria-label='<?= $d['nama_produk'] ?>' aria-pressed='false'>
                    <svg width='20' height='20' viewBox='0 0 24 24' fill='none' aria-hidden='true'>
                      <path
                        d='M12 20s-7-4.35-9.2-8.3C1.1 8.4 2.6 5 6 5c2 0 3.2 1.2 4 2.3C10.8 6.2 12 5 14 5c3.4 0 4.9 3.4 3.2 6.7C19 15.65 12 20 12 20Z'
                        stroke='currentColor' stroke-width='1.8' stroke-linejoin='round' />
                    </svg>
                  </button> -->
                  <a href="<?= 'login.php' ?>" class='pcard__imglink'>
                    <img src='uploads/products/<?= htmlspecialchars($d['gambar']) ?>' width='300' height='300'
                      loading='lazy' alt='<?= htmlspecialchars($d['nama_produk'], ENT_QUOTES, 'UTF-8') ?>'>
                  </a>
                  <button class='pcard__quick' type='button' data-add-to-cart data-id='<?= $d['id_produk'] ?>'
                    data-name='<?= htmlspecialchars($d['nama_produk'], ENT_QUOTES, 'UTF-8') ?>'
                    data-price='<?= $d['harga'] ?>' data-img='uploads/products/<?= htmlspecialchars($d['gambar']) ?>'>Quick
                    add
                  </button>
                </div>
                <div class='pcard__body'>
                  <span class='pcard__cat'><?= htmlspecialchars($d['nama_kategori']) ?></span>
                  <h3 class='pcard__title'>
                    <a href="<?= 'login.php' ?>">
                      <?= htmlspecialchars($d['nama_produk']) ?></a>
                  </h3>
                  <!-- <div class='pcard__rate'><span class='stars' style='--rate:96%' aria-hidden='true'></span><span
                    class='pcard__rnum'>4.8</span></div> -->
                  <div class='pcard__price'><span class='price-now'>Rp <?= number_format($d['harga'], 0, ',', '.') ?></span>
                    <!-- <span class='price-was'>$179.00</span> -->
                  </div>
                </div>
              </article>
              <?php
            }
          }
          ?>
        </div>
        <p class="pgrid__empty" data-empty hidden>No products in this category yet — check back soon.</p>
      </div>
    </section>

    <!-- Best sellers scroll row -->
    <section class="section section--tint" aria-labelledby="best-h">
      <div class="container">
        <div class="section__head">
          <div>
            <p class="eyebrow">Loved by shoppers</p>
            <h2 class="section__title" id="best-h">This week's best sellers</h2>
          </div>
          <div class="scroller__nav" aria-hidden="true">
            <button class="scroller__btn" type="button" data-scroll="prev"
              aria-label="Scroll best sellers left">‹</button>
            <button class="scroller__btn" type="button" data-scroll="next"
              aria-label="Scroll best sellers right">›</button>
          </div>
        </div>
        <div class="scroller" data-scroller tabindex="0" role="group" aria-label="Best sellers, scrollable">
          <article class="scard">
            <a href="login.php" class="scard__img"><img src="assets/images/best-speaker.jpg" width="240" height="240"
                loading="lazy" alt="Portable Bluetooth speaker in forest green"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="login.php">Boom Mini Speaker</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:96%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.8</span></div>
              <span class="price-now">Rp 50.000</span>
            </div>
          </article>
          <article class="scard">
            <a href="login.php" class="scard__img"><img src="assets/images/best-backpack.jpg" width="240" height="240"
                loading="lazy" alt="Everyday commuter backpack in slate grey"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="login.php">Transit Commuter Backpack</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:94%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.7</span></div>
              <span class="price-now">Rp 80.000</span>
            </div>
          </article>
          <article class="scard">
            <a href="login.php" class="scard__img"><img src="assets/images/best-bottle.jpg" width="240" height="240"
                loading="lazy" alt="Insulated stainless steel water bottle"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="login.php">Hydra Insulated Bottle</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:92%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.6</span></div>
              <span class="price-now">Rp 30.000</span>
            </div>
          </article>
          <article class="scard">
            <a href="login.php" class="scard__img"><img src="assets/images/best-keyboard.jpg" width="240" height="240"
                loading="lazy" alt="Compact mechanical keyboard in white and grey"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="login.php">Clack Mechanical Keyboard</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:98%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.9</span></div>
              <span class="price-now">Rp 100.000</span>
            </div>
          </article>
          <article class="scard">
            <a href="login.php" class="scard__img"><img src="assets/images/best-planter.jpg" width="240" height="240"
                loading="lazy" alt="Ceramic planter with a small potted plant"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="login.php">Terra Ceramic Planter</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:90%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.5</span></div>
              <span class="price-now">Rp 50.000</span>
            </div>
          </article>
          <article class="scard">
            <a href="login.php" class="scard__img"><img src="assets/images/best-sunglasses.jpg" width="240" height="240"
                loading="lazy" alt="Classic tortoiseshell sunglasses"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="login.php">Cove Polarized Sunglasses</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:94%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.7</span></div>
              <span class="price-now">Rp 30.000</span>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Brand trust bar -->
    <section class="trust" aria-label="Why shop with ReWear">
      <div class="container">
        <ul class="trust__list">
          <li class="trust__item reveal">
            <span class="trust__icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                <path d="M2 7h11v9H2zM13 10h5l3 3v3h-8z" stroke="currentColor" stroke-width="1.8"
                  stroke-linejoin="round" />
                <circle cx="6" cy="18" r="1.8" stroke="currentColor" stroke-width="1.8" />
                <circle cx="17" cy="18" r="1.8" stroke="currentColor" stroke-width="1.8" />
              </svg></span>
            <span class="trust__txt"><strong>Free shipping</strong>On all orders over $49</span>
          </li>
          <li class="trust__item reveal">
            <span class="trust__icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                <path d="M12 3l7 3v5c0 4.4-3 7.8-7 9-4-1.2-7-4.6-7-9V6l7-3Z" stroke="currentColor" stroke-width="1.8"
                  stroke-linejoin="round" />
                <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" />
              </svg></span>
            <span class="trust__txt"><strong>Secure checkout</strong>256-bit SSL encryption</span>
          </li>
          <li class="trust__item reveal">
            <span class="trust__icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                <path d="M20 12a8 8 0 1 1-2.3-5.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                <path d="M20 4v4h-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round" />
              </svg></span>
            <span class="trust__txt"><strong>Easy returns</strong>30-day money-back promise</span>
          </li>
          <li class="trust__item reveal">
            <span class="trust__icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                <path
                  d="M12 3a7 7 0 0 0-7 7v3a3 3 0 0 0 3 3h1v-6H7v-.5a5 5 0 0 1 10 0V13h-2v6h1a3 3 0 0 0 3-3v-3a7 7 0 0 0-7-7Z"
                  stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
              </svg></span>
            <span class="trust__txt"><strong>24/7 support</strong>Real people, any time zone</span>
          </li>
        </ul>
      </div>
    </section>

    <!-- Testimonials -->
    <!-- <section class="section" aria-labelledby="rev-h">
      <div class="container">
        <div class="section__head section__head--center">
          <div>
            <p class="eyebrow">What customers say</p>
            <h2 class="section__title" id="rev-h">Over 40,000 five-star reviews</h2>
          </div>
        </div>
        <div class="tgrid">
          <figure class="tcard reveal">
            <div class="pcard__rate"><span class="stars" style="--rate:100%" aria-hidden="true"></span></div>
            <blockquote class="tcard__quote">“Ordered a lamp and a coffee maker on Sunday and both arrived Tuesday.
              Everything was packed properly and the prices genuinely beat the big marketplaces.”</blockquote>
            <figcaption class="tcard__who">
              <img src="assets/images/person-1.jpg" width="52" height="52" loading="lazy"
                alt="Portrait of Danielle Osei">
              <span><strong>Danielle Osei</strong>Verified buyer · Home & Living</span>
            </figcaption>
          </figure>
          <figure class="tcard reveal">
            <div class="pcard__rate"><span class="stars" style="--rate:100%" aria-hidden="true"></span></div>
            <blockquote class="tcard__quote">“The Orbit earbuds were the deal of the day and I almost missed the
              countdown. So glad I didn't — the noise cancelling is better than pairs twice the price.”</blockquote>
            <figcaption class="tcard__who">
              <img src="assets/images/person-2.jpg" width="52" height="52" loading="lazy"
                alt="Portrait of Marcus Feld">
              <span><strong>Marcus Feld</strong>Verified buyer · Electronics</span>
            </figcaption>
          </figure>
          <figure class="tcard reveal">
            <div class="pcard__rate"><span class="stars" style="--rate:90%" aria-hidden="true"></span></div>
            <blockquote class="tcard__quote">“Returns were painless. A size didn't fit, I printed the label from my
              account, and the refund was back on my card within three days. That's why I keep coming back.”
            </blockquote>
            <figcaption class="tcard__who">
              <img src="assets/images/person-3.jpg" width="52" height="52" loading="lazy"
                alt="Portrait of Priya Raman">
              <span><strong>Priya Raman</strong>Verified buyer · Fashion</span>
            </figcaption>
          </figure>
        </div>
      </div>
    </section> -->

    <!-- Newsletter -->
    <section class="news" aria-labelledby="news-h">
      <div class="container">
        <div class="news__card reveal">
          <div class="news__copy">
            <h2 class="news__title" id="news-h">Get $10 off your first order</h2>
            <p class="news__lead">Join the list for early access to deals, restock alerts and members-only prices. One
              email a week, unsubscribe any time.</p>
          </div>
          <form class="news__form" novalidate data-newsletter>
            <div class="news__field">
              <label for="news-email" class="visually-hidden">Email address</label>
              <input id="news-email" type="email" name="email" class="news__input" placeholder="you@example.com"
                required aria-describedby="news-msg">
              <button type="submit" class="btn-emp btn-emp--primary">Subscribe</button>
            </div>
            <p class="news__msg" id="news-msg" role="status" aria-live="polite"></p>
          </form>
        </div>
      </div>
    </section>

  </main>

  <!-- Footer -->
  <footer class="foot">
    <div class="container">
      <div class="foot__top">
        <div class="foot__brandcol">
          <a class="emp-brand emp-brand--foot" href="index.html" aria-label="ReWear home">
            <span class="emp-brand__mark" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 26 26" fill="none">
                <path d="M4 8h18l-1.6 9.2a2 2 0 0 1-2 1.6H7.6a2 2 0 0 1-2-1.6L4 8Z" stroke="currentColor"
                  stroke-width="2" stroke-linejoin="round" />
                <path d="M9 8V6.5a4 4 0 0 1 8 0V8" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
              </svg>
            </span>
            <span class="emp-brand__name">ReWear</span>
          </a>
          <p class="foot__blurb">Temukan barang berkualitas dengan harga terjangkau. Jual, beli, dan berikan
            kesempatan kedua bagi barang yang masih bermanfaat.</p>
          <ul class="foot__social" aria-label="Social media">
            <li><a href="#" aria-label="ReWear on X"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"
                  aria-hidden="true">
                  <path
                    d="M18.9 2H22l-7.3 8.4L23 22h-6.8l-5.3-6.9L4.8 22H2l7.8-9L1.5 2h6.9l4.8 6.3L18.9 2Zm-2.4 18h1.9L7.6 4H5.6l10.9 16Z" />
                </svg></a></li>
            <li><a href="https://www.instagram.com/ngumarrkh_?hvrq=MXAwN2txc2NsbHRlcg==" target="_blank"
                aria-label="ReWear on Instagram"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                  aria-hidden="true">
                  <rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.8" />
                  <circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.8" />
                  <circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" />
                </svg></a></li>
            <li><a href="#" aria-label="ReWear on Facebook"><svg width="18" height="18" viewBox="0 0 24 24"
                  fill="currentColor" aria-hidden="true">
                  <path
                    d="M14 9h3V5.5h-3c-2.2 0-4 1.8-4 4V12H7v3.5h3V22h3.5v-6.5H16l.5-3.5h-3v-1.7c0-.7.5-1.3 1.3-1.3Z" />
                </svg></a></li>
            <li><a href="#" aria-label="ReWear on YouTube"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                  aria-hidden="true">
                  <rect x="3" y="6" width="18" height="12" rx="3" stroke="currentColor" stroke-width="1.8" />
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
            </ul>
          </div>
          <div class="foot__col">
            <h3>Help</h3>
            <ul>
              <li><a href="#">Track your order</a></li>
              <li><a href="#">Shipping & delivery</a></li>
              <li><a href="#">Returns & refunds</a></li>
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
        <p>© 2026 ReWear. Barang Lama, Manfaat Baru.
          <!-- <a href="https://uicookies.com/free-html-website-templates/">Bootstrap templates</a> by uiCookies.</p> -->
          <!-- <ul class="foot__pay" aria-label="Accepted payment methods">
          <li>Visa</li>
          <li>Mastercard</li>
          <li>Amex</li>
          <li>PayPal</li>
          <li>Apple Pay</li> -->
          </ul>
      </div>
    </div>
  </footer>

  <!-- Cart drawer -->
  <div class="cart-overlay" data-cart-overlay hidden></div>
  <aside class="cart" id="cartDrawer" aria-label="Shopping cart" aria-modal="true" role="dialog" aria-hidden="true"
    tabindex="-1">
    <div class="cart__head">
      <h2 class="cart__title">Keranjangmu <span data-cart-count-text>(0)</span></h2>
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
      <p>Keranjangmu kosong</p>
      <button type="button" class="btn-emp btn-emp--ghost" data-cart-close>Mulai belanja</button>
    </div>
    <div class="cart__foot" data-cart-foot hidden>
      <div class="cart__subtotal">
        <span>Subtotal</span>
        <strong data-cart-subtotal></strong>
      </div>
      <!-- <p class="cart__note">Shipping & taxes calculated at checkout.</p> -->
      <button type="button" class="btn-emp btn-emp--primary btn-emp--block">Checkout</button>
      <button type="button" class="cart__continue" data-cart-close>Lanjutkan belanja</button>
    </div>
  </aside>

  <!-- Toasts -->
  <div class="toasts" data-toasts aria-live="polite" aria-atomic="false"></div>

  <script src="assets/js/vendor/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>

  <script type="module" src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@8.0.13/dist/ionicons/ionicons.js"></script>

</body>