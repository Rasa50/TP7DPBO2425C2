# TP7DPBO2425C2

PHP

# Janji

Saya Rafi Ahmad Al Farisi mengerjakan evaluasi Tugas Praktikum dalam mata kuliah Desain Pemrograman Berbasis Objek untuk keberkahan-Nya, maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

# Tema Website

Website ini dibuat dengan konsep sistem manajemen investasi sederhana.
Intinya, web ini dipakai buat ngatur data seputar dunia investasi — mulai dari siapa investornya, aset apa yang diinvestasikan, sampai portofolio atau hasil investasi yang dimiliki setiap orang.

Ada tiga bagian utama di sistem ini:
Investor -> data orang yang berinvestasi.
Asset -> daftar aset yang bisa dibeli/dimiliki investor (kayak saham, properti, dll).
Portfolio -> catatan hubungan antara investor dan aset yang dia miliki.

Website-nya dibangun pakai PHP dengan konsep OOP (Object Oriented Programming), dan fitur-fitur dasarnya berupa CRUD (Create, Read, Update, Delete).
Tiap bagian punya class dan tampilan (form & tabel) masing-masing.

# Struktur Database

## Tabel

Secara umum, ada tiga tabel utama:

investor -> Nyimpen data identitas investor.
asset -> Nyimpen data aset investasi.
portfolio -> Nyimpen data hubungan antara investor dan aset yang dimilikinya.

## Struktur relasi :

Satu investor bisa punya banyak portfolio.
Satu asset juga bisa dimiliki banyak investor.
Karena itu, tabel portfolio jadi penghubung antara investor dan asset.

# Alur Kerja Website (Flow Code)

## Koneksi ke Database

Diatur lewat file config/db.php.
File ini berisi informasi koneksi ke database, yang nanti dipakai di semua class (Investor, Asset, Portfolio).

## Class OOP

Folder class/ berisi file PHP yang ngatur logika CRUD:
Investor.php -> tambah, ubah, hapus, dan tampilkan data investor.
Asset.php -> ngatur data aset.
Portfolio.php -> ngatur data investasi tiap investor.

## Tampilan (View)

Semua file tampilan ada di folder view/.
Misalnya:
investors.php -> menampilkan daftar investor.
investor_form.php -> form tambah atau edit investor.
assets.php dan asset_form.php -> untuk aset.
portfolios.php dan buy_form.php -> untuk portofolio investasi.

# Alur Penggunaan Website

1. Pengguna buka index.php -> halaman utama website.
2. Dari situ, bisa pilih menu Investor, Asset, atau Portfolio.
3. Saat membuka salah satu halaman, sistem akan:
4. Ambil data dari database (pakai fungsi read() dari class).
5. Tampilkan di tabel.
6. Kalau pengguna menambah, mengedit, atau menghapus data:
7. Data dikirim dari form ke file class terkait.
8. Class tersebut jalanin query SQL (insert, update, delete).
9. Setelah berhasil, balik lagi ke halaman daftar data.

# Dokumentasi

![Demo](dokumentasi/gifVersion.gif)
