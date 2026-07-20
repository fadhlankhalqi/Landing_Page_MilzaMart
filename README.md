# 🛒 Landing Page Milza Mart

Landing Page modern, interaktif, dan responsif untuk **Milza Mart** dengan mengusung slogan *"Dekat, Lebih Hemat"*. Website ini dilengkapi dengan katalog promo dinamis, asisten chatbot Q&A, formulir pengiriman ulasan pelanggan secara mandiri, dan dasbor admin tertutup untuk mengelola data promo serta menyensor/menyetujui ulasan pelanggan secara lokal tanpa database (DB-less).

---

## ✨ Fitur Utama

1. **Desain Visual Premium & Responsif**:
   * Menampilkan identitas visual resmi Milza Mart (Oranye & Biru).
   * Tipografi khusus menggunakan Google Fonts **Bricolage Grotesque** (Heading) dan **Jost** (Body).
   * Transisi, efek hover interaktif, dan animasi tampilan (*scroll reveal*) yang halus.
   * 100% responsif dan dioptimalkan untuk perangkat seluler (smartphone/tablet).

2. **Katalog Promo Dinamis (Tanpa Database)**:
   * Menampilkan daftar barang promo aktif dari file `promos.json`.
   * Dilengkapi tombol pintas **"Pesan via WhatsApp"** yang otomatis memformat draf chat belanja untuk dikirim ke WhatsApp Admin.

3. **Sistem Ulasan Mandiri (Customer Reviews with Moderation)**:
   * Pelanggan dapat menulis ulasan, memberikan rating bintang, dan mengirimkannya langsung dari halaman depan.
   * Ulasan yang dikirim akan berstatus `pending` terlebih dahulu demi alasan keamanan (mencegah spam/kalimat tidak sopan).
   * Hanya ulasan berstatus `approved` yang akan ditampilkan secara dinamis di halaman utama.

4. **Dasbor Admin Tertutup (`admin_promo.php`)**:
   * Form terproteksi untuk menambahkan promo baru beserta pengunggahan foto produk langsung dari HP/laptop.
   * Panel khusus untuk menyetujui (*Approve*) atau menghapus (*Delete*) testimoni dari pelanggan.
   * Hapus barang promo aktif sekali klik (otomatis membersihkan file gambar dari server).

5. **Asisten Chatbot Q&A**:
   * Widget chatbot pintar untuk merespons pertanyaan pelanggan secara otomatis seputar promo, lokasi, jam operasional, dan info pemesanan.

6. **SEO & Lokasi Lokal**:
   * Peta interaktif Google Maps yang presisi menuju gerai fisik Milza Mart Tarai Bangun, Kampar, Riau.
   * Skema JSON-LD terstruktur (`ConvenienceStore`) untuk optimasi pencarian lokal Google SEO.

---

## 🔒 Fitur Keamanan (OWASP Standard)

Website ini telah diaudit dan diperkuat menggunakan standar keamanan web OWASP:
* **Proteksi Autentikasi**: Dasbor admin diamankan dengan pembatasan session kata sandi (`admin123`).
* **Validasi File Upload Ketat**: Sistem upload foto produk membatasi ekstensi hanya untuk gambar (`.jpg`, `.jpeg`, `.png`, `.webp`, `.gif`), membatasi ukuran maksimal 2 MB, dan memverifikasi tipe MIME fisik berkas menggunakan `getimagesize()` untuk mencegah backdoor/RCE (Remote Code Execution).
* **Perlindungan CSRF**: Seluruh pengiriman form POST dan link aksi penghapusan GET dilindungi dengan token CSRF acak unik berbasis PHP Session.
* **Sanitasi Input**: Mencegah celah XSS (Cross-Site Scripting) dengan menerapkan fungsi sanitasi teks HTML entitas secara menyeluruh.

---

## 🛠️ Teknologi yang Digunakan

* **Frontend**: HTML5, Vanilla CSS3 (Custom Grid & Flexbox), Javascript ES6 (Fetch API, Intersection Observer).
* **Backend**: PHP 8.x (Session, File System Handler, Upload Processor).
* **Penyimpanan**: JSON (`promos.json` & `testimonials.json`).

---

## 🚀 Cara Menjalankan secara Lokal (XAMPP)

1. Unduh atau clone repositori ini ke dalam direktori server lokal Anda (biasanya `C:\xampp\htdocs\` di Windows).
   ```bash
   git clone https://github.com/fadhlankhalqi/Landing_Page_MilzaMart.git
   ```
2. Pastikan folder proyek Anda bernama **`Landing_Page_MilzaMart`**.
3. Aktifkan modul **Apache** pada XAMPP Control Panel Anda.
4. Buka browser Anda dan akses halaman landing page utama melalui:
   👉 **[http://localhost/Landing_Page_MilzaMart/index.html](http://localhost/Landing_Page_MilzaMart/index.html)**
5. Masuk ke halaman admin penginputan ulasan dan promo melalui:
   👉 **[http://localhost/Landing_Page_MilzaMart/admin_promo.php](http://localhost/Landing_Page_MilzaMart/admin_promo.php)**
   * Kata Sandi Akses Default: **`admin123`** *(Ubah konstanta `ADMIN_PASSWORD` di baris 5 file `admin_promo.php` untuk menggantinya)*.

---

## ☁️ Panduan Deploy ke Hosting (cPanel / Domainesia)

Agar landing page pelanggan dan sistem aplikasi kasir utama (`milzamart_web`) dapat berjalan dalam **1 domain dan 1 hosting yang sama** tanpa bentrok, ikuti tata letak folder berikut di File Manager hosting Anda (`public_html/`):

```text
public_html/ (Direktori utama domain Anda, misal: milzamart.com)
 ├── index.html               <-- File utama Landing Page
 ├── admin_promo.php          <-- File utama Admin Promo & Ulasan
 ├── script.js
 ├── style.css
 ├── promos.json
 ├── testimonials.json
 ├── get_token.php
 ├── submit_testimonial.php
 ├── assets/                  <-- Folder gambar produk & logo
 │    └── images/
 │
 └── milzamart_web/           <-- Tempatkan seluruh file Sistem Kasir Anda di sub-folder ini
```

### URL Akses Publik:
* **Landing Page**: `https://milzamart.com`
* **Dasbor Kasir**: `https://milzamart.com/milzamart_web`
* **Kelola Promo**: `https://milzamart.com/admin_promo.php`
