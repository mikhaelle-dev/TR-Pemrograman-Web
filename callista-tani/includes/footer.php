</main>
<footer class="site-footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-6">
                <?php tampil_brand(url(''), 'KEBUTUHAN PERTANIAN', '', 'footer-brand-logo'); ?>
                <p class="footer-copy">Berbagai kebutuhan pertanian dari produk pilihan untuk mendukung kegiatan pertanian dan perkebunan.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Jelajahi</h6>
                <a href="<?= e(url('produk.php')) ?>">Katalog produk</a>
                <a href="<?= e(url('tentang.php')) ?>">Tentang kami</a>
                <a href="<?= e(url('faq.php')) ?>">Pertanyaan umum</a>
                <a href="<?= e(url('kontak.php')) ?>">Kontak</a>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Hubungi</h6>
                <a href="<?= e(url_whatsapp()) ?>">WhatsApp +62 831-7615-4324 ↗</a>
                <a href="<?= e(url('kontak.php')) ?>"><?= e(STORE_ADDRESS) ?></a>
                <a href="<?= e(url('kontak.php')) ?>"><?= e(STORE_HOURS) ?></a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© <?= date('Y') ?> Callista Tani</span>
            <span>Dirancang sederhana untuk UMKM</span>
        </div>
    </div>
</footer>
<div class="chatbot-widget" data-chatbot data-endpoint="<?= e(url('chatbot.php')) ?>" data-token="<?= e(csrf_token()) ?>">
  <section class="chatbot-panel" data-chat-panel hidden aria-label="Asisten Callista Tani">
    <div class="chatbot-head"><div><strong>Asisten Callista Tani</strong><small>Asisten informasi toko</small></div><button type="button" data-chat-close aria-label="Tutup chat">×</button></div>
    <div class="chatbot-messages" data-chat-messages aria-live="polite"><div class="chat-bubble bot">Halo! 😊 Ada yang ingin kamu ketahui tentang produk atau Toko Callista?</div></div>
    <div class="chatbot-suggestions" data-chat-suggestions>
      <button type="button">Produk apa saja yang tersedia?</button><button type="button">Di mana lokasi toko?</button>
      <button type="button">Jam operasional toko?</button><button type="button">Bagaimana cara mengetahui harga?</button>
    </div>
    <form class="chatbot-form" data-chat-form><input type="text" maxlength="700" placeholder="Tulis pertanyaan..." aria-label="Tulis pertanyaan" data-chat-input required><button type="submit" aria-label="Kirim pertanyaan">➤</button></form>
    <div class="chatbot-wa"><span>Ingin bertanya langsung?</span><a href="<?= e(url_whatsapp('Halo Callista Tani, saya ingin bertanya lebih lanjut.')) ?>" target="_blank" rel="noopener">Chat pemilik via WhatsApp ↗</a></div>
  </section>
  <button class="chatbot-launcher" type="button" data-chat-open><span>✳</span> Tanya AI</button>
</div>
<script src="<?= e(url('assets/vendor/bootstrap/bootstrap.bundle.min.js')) ?>"></script>
<script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
