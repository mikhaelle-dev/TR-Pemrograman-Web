<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/business-info.php';
$judul = 'Pertanyaan Umum | Callista Tani';
$faq = callista_faq();
require __DIR__ . '/includes/header.php';
?>
<?php tampil_page_banner('page-banner-faq','BANTUAN PELANGGAN','Temukan jawaban untuk pertanyaan yang sering diajukan.','Ada yang ingin<br><em>kamu ketahui?</em>'); ?>
<section class="section-pad"><div class="container faq-page">
  <div class="section-head"><div><span class="eyebrow">FAQ CALLISTA TANI</span><h2>Pertanyaan yang sering ditanyakan</h2><p>Informasi umum seputar produk dan toko.</p></div></div>
  <div class="faq-list">
  <?php foreach ($faq as $i => $item): ?>
    <details class="faq-item" <?= $i === 0 ? 'open' : '' ?>><summary><?= e($item['q']) ?></summary><p><?= e($item['a']) ?></p></details>
  <?php endforeach; ?>
  </div>
  <div class="faq-contact"><h3>Belum menemukan jawaban?</h3><p>Silakan tanyakan langsung kepada pemilik Toko Callista.</p><a class="btn btn-green" href="<?= e(url_whatsapp('Halo Callista Tani, saya ingin bertanya.')) ?>" target="_blank" rel="noopener">Tanya melalui WhatsApp ↗</a></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
