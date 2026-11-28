<?php

/** Public information shared by the FAQ page and chatbot. */
function callista_faq(): array
{
    return [
        ['q' => 'Di mana lokasi Toko Callista?', 'a' => 'Toko Callista berlokasi di ' . STORE_ADDRESS . '. Kamu bisa membuka tautan Google Maps pada halaman Kontak untuk melihat petunjuk lokasi.'],
        ['q' => 'Jam berapa toko buka?', 'a' => 'Jam operasional yang tercatat adalah ' . STORE_HOURS . '.'],
        ['q' => 'Produk apa saja yang tersedia di Callista Tani?', 'a' => 'Katalog Callista Tani dikelompokkan menjadi pupuk, obat dan perawatan tanaman, alat semprot, polybag dan perlengkapan tanam, mesin dan peralatan pertanian, serta produk lainnya. Hubungi toko untuk memastikan jenis produk yang sedang tersedia.'],
        ['q' => 'Bagaimana cara mengetahui harga produk?', 'a' => 'Harga dapat dilihat pada katalog jika sudah dicantumkan. Jika belum tercantum, silakan tanyakan harga terbaru melalui WhatsApp karena harga dapat berubah.'],
        ['q' => 'Bagaimana cara memastikan stok produk?', 'a' => 'Status pada katalog merupakan informasi yang ditampilkan website. Untuk memastikan ketersediaan terbaru, silakan konfirmasi langsung kepada pemilik toko melalui WhatsApp.'],
        ['q' => 'Bagaimana cara memesan produk?', 'a' => 'Pilih produk pada katalog, lalu gunakan tombol WhatsApp untuk mengirim pertanyaan atau melakukan pemesanan langsung kepada toko.'],
        ['q' => 'Apakah bisa bertanya tentang produk sebelum membeli?', 'a' => 'Tentu. Kamu bisa menggunakan asisten chat di website untuk mencari informasi awal atau menghubungi Callista Tani melalui WhatsApp untuk bertanya langsung.'],
    ];
}

function callista_public_profile(): array
{
    return [
        'jenis_usaha' => 'Toko reseller kebutuhan pertanian',
        'berdiri_sejak' => 2015,
        'wilayah_layanan' => 'Desa Harapan Jaya dan wilayah sekitarnya',
        'tentang' => 'Menyediakan kebutuhan untuk kegiatan pertanian. Produk mencakup pupuk, obat dan perawatan tanaman, alat semprot, polybag dan perlengkapan tanam, mesin serta peralatan pertanian, dan produk lainnya seperti madu kemasan.',
        'alamat' => STORE_ADDRESS,
        'jam_operasional' => STORE_HOURS,
        'whatsapp' => '+' . WHATSAPP_NUMBER,
        'tautan_google_maps' => STORE_MAP_URL,
        'cara_pesan' => 'Buka detail produk di katalog, lalu gunakan tombol WhatsApp untuk bertanya atau memesan langsung ke toko.',
        'faq' => callista_faq(),
    ];
}
