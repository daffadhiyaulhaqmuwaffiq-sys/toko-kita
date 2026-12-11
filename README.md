# TokoKita — Panduan Menjalankan

TokoKita adalah proyek toko online sederhana berbasis HTML, CSS, JavaScript, PHP, dan MySQL.

## 1. Persiapan

- Install XAMPP.
- Jalankan Apache dan MySQL dari XAMPP Control Panel.
- Pastikan ekstensi PHP mysqli aktif.

## 2. Salin file aplikasi

1. Download repository ini sebagai ZIP.
2. Ekstrak ZIP.
3. Buka folder php payment.
4. Salin seluruh isi folder tersebut ke folder baru C:\xampp\htdocs\tokokita.
5. Pastikan file index.html, katalog.html, config.php, checkout.php, dan database.sql berada langsung di dalam folder tokokita.

Folder bernama php payment sengaja tidak perlu dipakai sebagai nama URL. Menyalin isinya ke tokokita membuat alamat lokal lebih sederhana.

## 3. Buat database

1. Buka http://localhost/phpmyadmin.
2. Pilih menu Import.
3. Pilih file database.sql dari folder aplikasi.
4. Klik Import/Go.
5. Pastikan database toko_ecommerce, tabel transaksi, dan tabel transaksi_item sudah terbentuk.

Konfigurasi default pada config.php mengikuti XAMPP standar:
- Host: localhost
- Database: toko_ecommerce
- User: root
- Password: kosong

Ubah config.php jika konfigurasi MySQL di komputermu berbeda.

## 4. Buka aplikasi

Kunjungi:

http://localhost/tokokita/

Halaman akan dialihkan ke katalog. Pengguna dapat membuat akun dari menu Akun.

Akun admin demo:
- Email: admin@toko.com
- Password: admin123

## 5. Cara menguji alur toko

1. Buat akun pelanggan melalui halaman Akun.
2. Buka katalog dan tambahkan produk ke keranjang.
3. Buka Keranjang, ubah jumlah atau hapus produk, lalu lanjut ke checkout.
4. Isi nama, nomor HP, dan alamat pengiriman.
5. Buat pesanan.
6. Pilih Transfer, E-Wallet, atau COD pada halaman pembayaran.
7. Buka halaman Admin > Kelola Pesanan untuk melihat pesanan dan mengubah statusnya.

## 6. Catatan penting

- Pembayaran Transfer dan E-Wallet pada versi ini adalah simulasi. Tidak ada transfer uang atau verifikasi bank sungguhan.
- Akun dan daftar produk masih disimpan di localStorage browser. Pesanan dan status pembayaran disimpan di MySQL.
- Login admin saat ini masih pemeriksaan sisi browser untuk demonstrasi. Jangan gunakan aplikasi ini untuk transaksi publik/produksi sebelum autentikasi server, kontrol akses admin, validasi harga dan stok berbasis database, serta integrasi payment gateway resmi diterapkan.
- Jalankan melalui http://localhost, bukan membuka file HTML langsung dengan file://, karena fitur PHP dan API memerlukan web server.
