# TECH STACK & DEVELOPMENT STANDARD

## 1. Technology Overview

Proyek Pallet Management System menggunakan teknologi berikut.

| Layer | Technology |
|---|---|
| Programming Language | PHP |
| Backend Framework | Laravel 13 |
| Architecture | MVC |
| Database | MySQL 8 |
| ORM | Eloquent |
| Template Engine | Blade |
| CSS Framework | Tailwind CSS |
| JavaScript | Vanilla JavaScript |
| Build Tool | Vite |
| Version Control | Git |
| Repository | GitHub |
| Testing | Pest / PHPUnit |

## 2. Backend Development

### PHP

PHP digunakan sebagai bahasa pemrograman utama.

Standar:
- Menggunakan PHP versi yang kompatibel dengan Laravel 13.
- Menggunakan type declaration.
- Menggunakan PSR-12 coding style.
- Menghindari duplikasi kode.
- Menggunakan dependency injection jika diperlukan.

### Laravel

Laravel menjadi framework utama untuk menangani:

- Routing.
- Controller.
- Model.
- Database.
- Authentication.
- Validation.
- Middleware.
- Session.
- Authorization.

Dokumentasi resmi:
https://laravel.com/docs/13.x

## 3. MVC Architecture

Aplikasi menggunakan Model-View-Controller.

### Model

Bertanggung jawab terhadap:

- Representasi data.
- Relasi database.
- Eloquent ORM.
- Query data.

Lokasi:

`app/Models/`

### View

Bertanggung jawab terhadap:

- Tampilan halaman.
- Form input.
- Tabel transaksi.
- Dashboard.
- Laporan.

Lokasi:

`resources/views/`

### Controller

Bertanggung jawab terhadap:

- Menerima HTTP Request.
- Memvalidasi input.
- Memanggil business logic.
- Mengirim data ke View.
- Mengembalikan Response.

Lokasi:

`app/Http/Controllers/`

## 4. Database

Database menggunakan MySQL.

Standar:

- Menggunakan foreign key.
- Menggunakan migration Laravel.
- Menggunakan Eloquent Relationship.
- Menggunakan database transaction untuk proses kritis.
- Menghindari penyimpanan data yang redundan.
- Menggunakan index pada kolom pencarian yang sering digunakan.

## 5. Frontend Development

### Blade Template

Blade digunakan sebagai template engine.

Struktur tampilan:

- Layout utama.
- Navbar.
- Sidebar.
- Dashboard.
- Form transaksi.
- Tabel data.
- Komponen notifikasi.

### Tailwind CSS

Digunakan untuk:
- Layout.
- Responsive design.
- Form styling.
- Table styling.
- Dashboard components.

### JavaScript

Vanilla JavaScript digunakan untuk:
- Interaksi form.
- Konfirmasi transaksi.
- Dynamic input.
- Filter sederhana.
- Modal.

Tidak menggunakan framework frontend terpisah pada tahap awal.

## 6. Authentication & Authorization

Sistem harus memiliki:

- Login.
- Logout.
- Session management.
- Role-based access control.
- Middleware authorization.

Implementasi autentikasi dapat menggunakan Laravel Starter Kit yang sesuai dengan kebutuhan Blade.

## 7. Testing

Pengujian menggunakan Pest atau PHPUnit.

Jenis pengujian:

### Unit Testing
Menguji business logic secara terpisah.

### Feature Testing
Menguji proses aplikasi dari HTTP request sampai response.

### Integration Testing
Menguji interaksi database dan proses transaksi.

Skenario penting:
- Transaksi palet keluar.
- Pengembalian sebagian.
- Pengembalian penuh.
- Pengembalian melebihi saldo.
- Pencatatan palet rusak.
- Perhitungan saldo customer.

## 8. Version Control

Menggunakan Git.

Standar branch:

- main: Kode stabil.
- develop: Pengembangan.
- feature/nama-fitur: Pengembangan fitur.
- fix/nama-perbaikan: Perbaikan bug.

Contoh commit:

- feat: add pallet outgoing transaction
- feat: add pallet return transaction
- fix: prevent excessive pallet return
- test: add pallet balance test
- docs: update business rules

## 9. Deployment

Target deployment:

- Linux Server.
- Nginx atau Apache.
- PHP-FPM.
- MySQL.
- Composer.
- Node.js untuk proses build aset.

Environment:

- Local Development.
- Staging.
- Production.

## 10. Development Principles

1. Menggunakan arsitektur MVC Laravel.
2. Mengutamakan kode yang mudah dibaca.
3. Menghindari overengineering.
4. Memisahkan business logic dari tampilan.
5. Menggunakan Laravel Eloquent.
6. Menggunakan Form Request untuk validasi kompleks.
7. Menggunakan database transaction untuk transaksi kritis.
8. Menggunakan migration untuk perubahan database.
9. Menulis automated test untuk business logic penting.
10. Mendokumentasikan perubahan sistem.