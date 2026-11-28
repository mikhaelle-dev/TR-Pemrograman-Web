<?php

require __DIR__ . '/includes/functions.php';

$judul  = 'Kontak | Callista Tani';
$input  = ['name' => '', 'message' => ''];   
$error  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();                               

    $input = ['name' => teks_post('name'), 'message' => teks_post('message')];
    $error = validasi_kontak($input);

    if (!$error) {
        
        redirect(url_whatsapp("Halo Callista Tani, saya {$input['name']}.\n\n{$input['message']}"));
    }
}

require __DIR__ . '/includes/header.php';
?>
    <?php tampil_page_banner(
        'page-banner-contact',
        'HUBUNGI KAMI',
        'Silakan hubungi Callista Tani untuk informasi produk dan pemesanan.',
        'Ada yang ingin<br><em>ditanyakan?</em>'
    ); ?>

    <section class="section-pad">
        <div class="container"><div class="row g-4">
            <div class="col-lg-7">
                <div class="form-panel">
                    <h2>Kirim pesan</h2>
                    <p class="body-copy">Pesan akan diteruskan ke WhatsApp penjual.</p>
                    <form method="POST" action="<?= e(url('kontak.php')) ?>">
                        <?= csrf_field() ?>
                        <label class="form-label" for="name">Nama</label>
                        <input id="name" name="name" class="form-control mb-3 <?= isset($error['name']) ? 'is-invalid' : '' ?>" value="<?= e($input['name']) ?>" required maxlength="100" placeholder="Nama kamu">
                        <?php if (isset($error['name'])): ?><div class="invalid-feedback d-block mb-3"><?= e($error['name']) ?></div><?php endif; ?>

                        <label class="form-label" for="message">Pesan</label>
                        <textarea id="message" name="message" class="form-control mb-3 <?= isset($error['message']) ? 'is-invalid' : '' ?>" rows="4" required maxlength="1000" placeholder="Tulis pertanyaanmu..."><?= e($input['message']) ?></textarea>
                        <?php if (isset($error['message'])): ?><div class="invalid-feedback d-block mb-3"><?= e($error['message']) ?></div><?php endif; ?>

                        <button class="btn btn-green" type="submit">Lanjut ke WhatsApp ↗</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="contact-panel h-100">
                    <h3>WhatsApp Callista Tani</h3>
                    <p>Untuk bertanya tentang harga, ketersediaan, dan pemesanan produk.</p>
                    <a href="<?= e(url_whatsapp()) ?>" target="_blank" rel="noopener">+62 831-7615-4324 · Mulai percakapan ↗</a>
                    <hr>
                    <h3>Jam operasional</h3>
                    <p><?= e(STORE_HOURS) ?></p>
                    <hr>
                    <h3>Lokasi toko</h3>
                    <p><?= e(STORE_ADDRESS) ?></p>
                    <a href="<?= e(STORE_MAP_URL) ?>" target="_blank" rel="noopener">Buka petunjuk lokasi di Google Maps ↗</a>
                </div>
            </div>
            <div class="col-12">
                <div class="map-panel">
                    <div class="map-panel-heading">
                        <div><span class="eyebrow">TEMUKAN TOKO KAMI</span><h2>Lokasi Toko Callista</h2></div>
                        <a class="btn btn-outline-brown" href="<?= e(STORE_MAP_URL) ?>" target="_blank" rel="noopener">Buka Google Maps ↗</a>
                    </div>
                    <iframe title="Peta lokasi Toko Callista" src="https://www.google.com/maps?q=<?= e(STORE_LAT) ?>,<?= e(STORE_LNG) ?>&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div></div>
        </div>
    </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
