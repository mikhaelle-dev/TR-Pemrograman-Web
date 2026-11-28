<?php
require __DIR__ . '/includes/functions.php';
$judul = 'Tentang Kami | Callista Tani';
require __DIR__ . '/includes/header.php';
?>
<?php tampil_page_banner('page-banner-about','TENTANG KAMI','Mengenal Toko Callista dan kebutuhan pertanian yang tersedia.','Lebih dekat dengan<br><em>Callista Tani.</em>'); ?>
<section class="section-pad"><div class="container"><div class="row align-items-center g-5">
 <div class="col-lg-5"><figure class="about-photo-frame"><img class="about-photo" src="<?= e(url('assets/images/foto-asli-toko.jpeg')) ?>" alt="Callista di kebun sawit" loading="lazy"></figure></div>
 <div class="col-lg-7"><span class="eyebrow">PROFIL USAHA</span><h2 class="content-title">Menyediakan kebutuhan untuk kegiatan pertanian.</h2>
 <p class="body-copy">Toko Callista merupakan usaha reseller yang menyediakan berbagai kebutuhan pertanian. Toko ini berdiri sejak tahun 2015 dan melayani pelanggan di Desa Harapan Jaya serta wilayah sekitarnya.</p>
 <p class="body-copy">Produk yang ditawarkan mencakup pupuk, obat dan perawatan tanaman, alat semprot, polybag dan perlengkapan tanam, mesin serta peralatan pertanian, dan produk lainnya seperti madu kemasan.</p>
 <p class="body-copy">Melalui website Callista Tani, pelanggan dapat melihat katalog dan informasi produk terlebih dahulu. Untuk memastikan harga, merek, ukuran, serta ketersediaan terbaru, pelanggan dapat menghubungi toko secara langsung.</p></div>
</div></div></section>
<section class="section-pad sage-bg"><div class="container"><div class="section-head"><div><span class="eyebrow">INFORMASI TOKO</span><h2>Temukan Toko Callista</h2><p>Informasi lokasi dan waktu operasional toko.</p></div></div><div class="row g-4">
 <div class="col-md-6"><div class="info-card h-100"><h3>Lokasi</h3><p><?= e(STORE_ADDRESS) ?></p><a class="simple-link" href="<?= e(STORE_MAP_URL) ?>" target="_blank" rel="noopener">Lihat lokasi di Google Maps ↗</a></div></div>
 <div class="col-md-6"><div class="info-card h-100"><h3>Jam operasional</h3><p><?= e(STORE_HOURS) ?></p><a class="simple-link" href="<?= e(url('kontak.php')) ?>">Informasi kontak ↗</a></div></div>
</div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
