<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

session_start();

date_default_timezone_set("asia/jakarta");
if (!isset($_SESSION['id_user'])) {
    header('Location: ../../login.php');
    exit;
}

require_once '../config/koneksi.php';

$db = new Database();

$keyword = $_GET['cari'] ?? '';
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

$cari = $_GET['cari'] ?? '';
if ($cari != '') {
  $produk = $db->sql("
        SELECT produk.*, kategori.nama_kategori, users.nama
        FROM produk
        JOIN kategori ON produk.id_kategori = kategori.id_kategori
        JOIN users ON produk.id_users = users.id_user
        WHERE produk.status = 'tersedia'
        AND produk.nama_produk LIKE '%$cari%'
        ORDER BY produk.created_at DESC
    ");
} else {
  $produk = $db->sql("
        SELECT produk.*, kategori.nama_kategori, users.nama
        FROM produk
        JOIN kategori ON produk.id_kategori = kategori.id_kategori
        JOIN users ON produk.id_users = users.id_user
        WHERE produk.status = 'tersedia'
        ORDER BY produk.created_at DESC
    ");
}

// echo "QUERY BERHASIL: " . count($produk);
?>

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
            <img src="../assets/images/hero-product.jpeg" width="640" height="720"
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
            <img src="../assets/images/elektronik.jpeg" width="360" height="220" loading="lazy"
              alt="Wireless earbuds and a smart speaker on a teal backdrop">
            <div class="promo__body">
              <span class="promo__kicker">Produk baru</span>
              <span class="promo__title">Elektronik mulai dari Rp 20.000</span>
              <span class="promo__link">Belanja sekarang →</span>
            </div>
          </a>
          <a href="#products" class="promo promo--b reveal" data-filter-link="4">
            <img src="../assets/images/perlengkapan.jpeg" width="360" height="220" loading="lazy"
              alt="A styled shelf with a ceramic lamp, mugs and folded linens">
            <div class="promo__body">
              <span class="promo__kicker">Butuh perlengkapan kuliah?</span>
              <span class="promo__title">Kebutuhan kuliah &amp; aksesoris</span>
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
              <span class="cat__img"><img src="../assets/images/kategori/<?= htmlspecialchars($kt['gambar']) ?>"
                  width="200" height="200" loading="lazy" alt="Over-ear headphones"></span>
              <span class="cat__name"><?= htmlspecialchars($kt['nama_kategori']) ?></span>
              <!-- <span class="cat__count">320+ items</span> -->
            </a>

          <?php } ?>


          <!-- <a href="#products" class="cat reveal" data-filter-link="home">
            <span class="cat__img"><img src="../assets/images/cat-home.jpg" width="200" height="200" loading="lazy"
                alt="A ceramic table lamp"></span>
            <span class="cat__name">Home &amp; Living</span>
            <span class="cat__count">540+ items</span>
          </a>
          <a href="#products" class="cat reveal" data-filter-link="fashion">
            <span class="cat__img"><img src="../assets/images/cat-fashion.jpg" width="200" height="200" loading="lazy"
                alt="A folded leather wallet"></span>
            <span class="cat__name">Fashion</span>
            <span class="cat__count">780+ items</span>
          </a>
          <a href="#products" class="cat reveal" data-filter-link="sports">
            <span class="cat__img"><img src="../assets/images/cat-sports.jpg" width="200" height="200" loading="lazy"
                alt="A pair of running shoes"></span>
            <span class="cat__name">Sports</span>
            <span class="cat__count">410+ items</span>
          </a>
          <a href="#products" class="cat reveal" data-filter-link="beauty">
            <span class="cat__img"><img src="../assets/images/cat-beauty.jpg" width="200" height="200" loading="lazy"
                alt="A glass serum dropper bottle"></span>
            <span class="cat__name">Beauty</span>
            <span class="cat__count">260+ items</span>
          </a>
          <a href="#deals" class="cat cat--deal reveal">
            <span class="cat__img"><img src="../assets/images/cat-deals.jpg" width="200" height="200" loading="lazy"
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
            <img src="../assets/images/deal-earbuds.jpg" width="520" height="440" loading="lazy"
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
              <span class="price-now">$59.00</span>
              <span class="price-was">$99.00</span>
              <span class="price-save">Save 40%</span>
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
              data-name="Orbit Pro Wireless Earbuds" data-price="59.00" data-img="../assets/images/deal-earbuds.jpg">Add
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
            <button class="filter is-active" data-filter="<?= $k['id_kategori'] ?>" role="tab" aria-selected="false">
              <?= htmlspecialchars($k['nama_kategori']) ?>
              </buton>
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
            <div class="text-center py-5" style="text-align: center; widht:100%;">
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
                  <a href='../routes/web.php?page=detail_produk.php?id_produk=<?= $d['id_produk'] ?>'
                    class='pcard__imglink'>
                    <img src='../uploads/products/<?= htmlspecialchars($d['gambar']) ?>' width='300' height='300'
                      loading='lazy' alt='<?= $d['nama_produk'] ?>'>
                  </a>
                  <button class='pcard__quick' type='button' data-add-to-cart data-id='<?= $d['id_produk'] ?>'
                    data-name='<?= $d['nama_produk'] ?>' data-price='<?= $d['harga'] ?>'
                    data-img='../uploads/products/<?= htmlspecialchars($d['gambar']) ?>'>Quick add
                  </button>
                </div>
                <div class='pcard__body'>
                  <span class='pcard__cat'><?= htmlspecialchars($d['nama_kategori']) ?></span>
                  <h3 class='pcard__title'>
                    <a href="detail_produk.php?id_produk=<?= $d['id_produk'] ?>">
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
            <a href="product.html" class="scard__img"><img src="../assets/images/best-speaker.jpg" width="240"
                height="240" loading="lazy" alt="Portable Bluetooth speaker in forest green"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="product.html">Boom Mini Speaker</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:96%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.8</span></div>
              <span class="price-now">$45.00</span>
            </div>
          </article>
          <article class="scard">
            <a href="product.html" class="scard__img"><img src="../assets/images/best-backpack.jpg" width="240"
                height="240" loading="lazy" alt="Everyday commuter backpack in slate grey"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="product.html">Transit Commuter Backpack</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:94%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.7</span></div>
              <span class="price-now">$68.00</span>
            </div>
          </article>
          <article class="scard">
            <a href="product.html" class="scard__img"><img src="../assets/images/best-bottle.jpg" width="240"
                height="240" loading="lazy" alt="Insulated stainless steel water bottle"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="product.html">Hydra Insulated Bottle</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:92%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.6</span></div>
              <span class="price-now">$24.00</span>
            </div>
          </article>
          <article class="scard">
            <a href="product.html" class="scard__img"><img src="../assets/images/best-keyboard.jpg" width="240"
                height="240" loading="lazy" alt="Compact mechanical keyboard in white and grey"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="product.html">Clack Mechanical Keyboard</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:98%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.9</span></div>
              <span class="price-now">$79.00</span>
            </div>
          </article>
          <article class="scard">
            <a href="product.html" class="scard__img"><img src="../assets/images/best-planter.jpg" width="240"
                height="240" loading="lazy" alt="Ceramic planter with a small potted plant"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="product.html">Terra Ceramic Planter</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:90%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.5</span></div>
              <span class="price-now">$32.00</span>
            </div>
          </article>
          <article class="scard">
            <a href="product.html" class="scard__img"><img src="../assets/images/best-sunglasses.jpg" width="240"
                height="240" loading="lazy" alt="Classic tortoiseshell sunglasses"></a>
            <div class="scard__body">
              <h3 class="scard__title"><a href="product.html">Cove Polarized Sunglasses</a></h3>
              <div class="pcard__rate"><span class="stars" style="--rate:94%" aria-hidden="true"></span><span
                  class="pcard__rnum">4.7</span></div>
              <span class="price-now">$52.00</span>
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
              <img src="../assets/images/person-1.jpg" width="52" height="52" loading="lazy"
                alt="Portrait of Danielle Osei">
              <span><strong>Danielle Osei</strong>Verified buyer · Home &amp; Living</span>
            </figcaption>
          </figure>
          <figure class="tcard reveal">
            <div class="pcard__rate"><span class="stars" style="--rate:100%" aria-hidden="true"></span></div>
            <blockquote class="tcard__quote">“The Orbit earbuds were the deal of the day and I almost missed the
              countdown. So glad I didn't — the noise cancelling is better than pairs twice the price.”</blockquote>
            <figcaption class="tcard__who">
              <img src="../assets/images/person-2.jpg" width="52" height="52" loading="lazy"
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
              <img src="../assets/images/person-3.jpg" width="52" height="52" loading="lazy"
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