# Rencana Implementasi Landing Page Milza Mart

Landing page ini dirancang sebagai gerbang utama bagi pelanggan untuk mengenal Milza Mart, melihat katalog produk/promo terbaru, mengetahui lokasi toko, melakukan pemesanan via WhatsApp, serta melakukan tanya jawab interaktif melalui fitur **Chatbot**.

---

## 🛠️ Pilihan Teknologi Stack

Untuk memastikan landing page ini memiliki performa pemuatan yang sangat cepat, SEO optimal, dan kompatibel dengan hosting yang sama dengan `milzamart_web`:
* **Frontend**: HTML5 Semantik, Vanilla CSS3 (Custom properties, Grid, Flexbox), dan Vanilla JavaScript (ES6) untuk logika interaktif.
* **Integrasi/Backend**: PHP (jika diintegrasikan dengan database `milzamart_web`) atau fetch API (jika mengambil dari JSON/Google Sheets).

---

## 🏷️ Opsi Pengelolaan Promo & Penanganan Gambar

Berikut adalah detail bagaimana data produk beserta **gambar produk** dikelola pada masing-masing opsi:

### Opsi A: Menggunakan File `promos.json` (Sederhana & Mandiri)
* **Cara Update Teks**: Mengedit file `promos.json` langsung lewat cPanel File Manager.
* **Cara Update Gambar**: 
  1. Upload file gambar produk (misal: `indomie.jpg`) ke folder `/assets/images/` di hosting via cPanel.
  2. Di file JSON, tuliskan alamat filenya, contoh: `"gambar": "assets/images/indomie.jpg"`.

### Opsi B: Sinkronisasi dengan Database `milzamart_web` (Otomatis & Terintegrasi - DIREKOMENDASIKAN)
* **Cara Update Teks**: Cukup gunakan panel admin `milzamart_web` yang sudah ada untuk mengelola produk.
* **Cara Update Gambar**:
  1. Upload gambar produk melalui form input admin panel `milzamart_web` yang biasa Anda gunakan.
  2. Landing page akan membaca database dan menampilkan gambar langsung dari direktori penyimpanan `milzamart_web`. **Satu kali upload untuk semua halaman.**

### Opsi C: Menggunakan Google Sheets (Sangat User-Friendly)
* **Cara Update Teks**: Mengisi tabel nama produk, kategori, dan harga di Google Sheets.
* **Cara Update Gambar**:
  * Upload gambar ke hosting lalu tulis nama filenya di kolom Google Sheets (seperti Opsi A), ATAU
  * Upload gambar ke layanan penyimpanan gratis (seperti Postimages / Imgur) dan masukkan link langsung gambar tersebut (`https://.../gambar.jpg`) ke kolom Google Sheets.

---

## Tahapan Pengembangan (Phases)

### 🚀 Fase 1: Pembuatan Landing Page Utama & Aset Placeholder
Pada fase ini, kami akan fokus membangun seluruh tampilan dan interaksi utama landing page:
* **Struktur HTML & CSS**: Desain modern, responsivitas penuh, dan performa tinggi.
* **Katalog Promo**: Halaman promo yang menampilkan produk dari `promos.json` secara dinamis dengan filter kategori.
* **Integrasi WhatsApp**: Tombol order promo langsung mengarah ke chat WhatsApp dengan format pesan otomatis.
* **Aset Gambar**: Menyiapkan folder `assets/` (atau `images/`) berisi gambar placeholder modern.
* **UI Chatbot Dasar**: Widget chat melayang di pojok kanan bawah dengan desain premium, sapaan pembuka ramah, dan menu navigasi dasar.

### 🤖 Fase 2: Penyesuaian Detail & Logika Chatbot
* Menentukan FAQ spesifik pelanggan.
* Menyesuaikan logika jawaban bot.
* Integrasi final dengan WhatsApp Admin.

---

## 🎨 Konsep Desain & Estetika Premium

Halaman ini dirancang dengan fokus tinggi pada keindahan visual dan kenyamanan pengguna (User Experience):
* **Glassmorphism**: Header navigasi dan tombol melayang menggunakan efek kaca buram transparan (`backdrop-filter: blur`) yang modern.
* **Palet Warna Modern**: Kombinasi hijau segar (Emerald Green `#059669` ke `#10B981`) melambangkan mart modern yang segar, dikombinasikan dengan warna amber/kuning hangat (`#D97706`) untuk penanda promo/diskon dan tombol aksi.
* **Micro-Animations**:
  * Efek transisi halus dan glow lembut pada tombol saat di-hover.
  * Kartu produk yang naik sedikit (`translateY`) dengan bayangan menyebar saat di-hover.
  * Animasi floating melayang secara konstan pada gelembung Chatbot untuk mengundang interaksi.
  * *Scroll Reveal*: Konten muncul perlahan (*fade-in & slide-up*) menggunakan **Intersection Observer API** saat pengguna melakukan scroll.
* **Tipografi**: Menggunakan font **Plus Jakarta Sans** dari Google Fonts yang clean dan modern.

---

## Proposed Changes

### Landing Page Assets & Code

* **index.html**: Struktur utama landing page menggunakan HTML5 semantik, tag SEO, navigasi, hero, promo, kontak, tata letak chat widget, serta footer.
* **style.css**: Sistem styling modern menggunakan CSS Variables, flexbox/grid responsif, efek hover premium, transisi, animasi floating chatbot, dan gelembung percakapan.
* **script.js**: Logika JavaScript untuk filter katalog promo, fetching data promo (sesuai opsi yang dipilih), interaksi dasar buka/tutup chatbot dengan pesan sambutan awal, dan format pesan WhatsApp untuk pemesanan.
* **promos.json**: Data promo awal yang mudah diedit, berisi nama produk, kategori, harga, harga lama, gambar, badge promo, dan status aktif.
* **manifest.json**: Konfigurasi PWA ringan agar halaman tampil lebih rapi saat disimpan ke home screen perangkat mobile.

---

## Ide Tambahan & Penyempurnaan

### Struktur Halaman yang Disarankan
Landing page sebaiknya memiliki alur konten yang jelas dari atas ke bawah:
1. **Hero Section**: Menampilkan identitas Milza Mart, value proposition singkat, tombol WhatsApp, dan highlight promo.
2. **Promo Unggulan**: Menampilkan produk diskon atau paket hemat yang paling ingin didorong.
3. **Kategori Produk**: Filter cepat seperti Sembako, Minuman, Snack, Perawatan, Rumah Tangga, dan Paket Hemat.
4. **Keunggulan Toko**: Contoh: harga bersahabat, stok harian, bisa pesan via WhatsApp, lokasi mudah dijangkau.
5. **Lokasi & Jam Buka**: Alamat, jam operasional, tombol buka Google Maps, dan tombol telepon/WhatsApp.
6. **FAQ**: Pertanyaan umum seperti cara pesan, metode pembayaran, pengantaran, dan ketersediaan stok.
7. **Chatbot Widget**: Bantuan cepat untuk navigasi promo, jam buka, lokasi, dan pemesanan.
8. **Footer**: Informasi toko, kontak, sosial media, dan copyright.

### Konfigurasi Data Toko Terpusat
Tambahkan konfigurasi toko di satu tempat, misalnya di bagian awal `script.js` atau file `config.js`, agar mudah diubah tanpa menyentuh banyak bagian kode.

Data yang disarankan:
* Nama toko.
* Nomor WhatsApp admin.
* Alamat lengkap.
* Jam buka.
* Link Google Maps.
* Link sosial media.
* Template pesan WhatsApp default.

### Fitur Pencarian Produk
Selain filter kategori, tambahkan kolom pencarian agar pelanggan bisa langsung mencari produk seperti "beras", "minyak", "susu", atau "mie instan". Fitur ini cukup dibuat di sisi frontend agar tetap cepat dan ringan.

### Badge Promo
Setiap produk dapat memiliki badge agar katalog terasa lebih informatif dan menarik. Contoh badge:
* **Diskon**
* **Best Seller**
* **Stok Terbatas**
* **Paket Hemat**
* **Baru**

### Fallback Data & Error State
Jika `promos.json` gagal dimuat, kosong, atau formatnya salah, halaman tetap harus tampil rapi dengan:
* Pesan "Promo belum tersedia".
* Tombol WhatsApp tetap aktif.
* Tampilan placeholder produk secukupnya jika dibutuhkan.

### SEO Lokal
Tambahkan optimasi SEO agar landing page lebih siap ditemukan calon pelanggan:
* Meta title dan meta description yang jelas.
* Open Graph image untuk preview saat dibagikan.
* Schema.org `LocalBusiness`.
* Keyword lokal sesuai area toko Milza Mart.
* Alt text yang deskriptif pada gambar produk dan logo.

### Tracking Interaksi Sederhana
Siapkan event tracking ringan untuk mengetahui perilaku pengunjung:
* Klik tombol WhatsApp.
* Klik produk promo.
* Klik kategori.
* Pencarian produk.
* Interaksi chatbot.

Tracking dapat disiapkan sebagai fungsi JavaScript sederhana terlebih dahulu, lalu nanti diarahkan ke Google Analytics, Meta Pixel, atau database internal jika dibutuhkan.

### PWA Ringan
Tambahkan fitur Progressive Web App sederhana:
* `manifest.json`.
* Ikon toko.
* Theme color.
* Basic caching untuk aset utama.

Fitur ini opsional untuk fase awal, tetapi berguna agar landing page terasa lebih cepat dan lebih nyaman diakses dari mobile.

### Format Data Promo yang Disarankan
Untuk versi awal berbasis `promos.json`, format data dapat dibuat seperti berikut:

```json
[
  {
    "nama": "Minyak Goreng 2L",
    "kategori": "Sembako",
    "harga": 32000,
    "hargaLama": 36000,
    "gambar": "assets/images/minyak-goreng.jpg",
    "badge": "Diskon",
    "aktif": true
  }
]
```

### Rekomendasi Urutan Implementasi
Untuk mempercepat pengerjaan dan mengurangi risiko, implementasi disarankan dimulai dari **Opsi A: `promos.json`**. Setelah tampilan, interaksi, dan alur WhatsApp stabil, sistem dapat ditingkatkan ke **Opsi B: sinkronisasi database `milzamart_web`** agar promo dikelola langsung dari admin panel.

---

## Verification Plan

### Manual Verification
1. Uji responsivitas di layar Desktop, Tablet, dan Mobile.
2. Uji klik kategori promo pada katalog.
3. Klik tombol pesan via WhatsApp untuk memverifikasi format teks yang terbuat.
4. Uji simulasi perubahan data promo (mengubah file JSON / database / Google Sheets) dan pastikan landing page langsung menampilkan data yang baru.

### Technical Verification
1. Validasi struktur HTML dan pastikan tidak ada elemen penting yang kosong.
2. Pastikan semua gambar produk, logo, dan aset visual berhasil dimuat.
3. Pastikan link WhatsApp menggunakan nomor dan format pesan yang benar.
4. Pastikan fallback muncul saat data promo gagal dimuat.
5. Jalankan pemeriksaan responsive menggunakan browser di viewport desktop, tablet, dan mobile.
6. Jalankan audit performa dasar menggunakan Lighthouse atau pemeriksaan manual pada ukuran aset, jumlah request, dan waktu muat awal.
