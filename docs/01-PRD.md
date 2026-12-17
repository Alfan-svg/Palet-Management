# PRODUCT REQUIREMENTS DOCUMENT (PRD)

## Sistem Pencatatan Palet Keluar dan Kembali dari Customer

| Informasi | Keterangan |
|---|---|
| Nama Proyek | Pallet Management System |
| Versi Dokumen | 1.0 |
| Status | Draft |
| Jenis Aplikasi | Web Application |
| Platform | Web Responsive |
| Framework | Laravel |
| Arsitektur | MVC |
| Database | MySQL |

---

# 1. Project Overview

## 1.1 Latar Belakang

Palet merupakan salah satu aset operasional perusahaan yang digunakan untuk mendukung aktivitas penyimpanan dan distribusi barang.

Dalam proses operasional, perusahaan mengeluarkan palet kepada customer dan menerima pengembalian palet dari customer setelah digunakan.

Proses tersebut membutuhkan pencatatan yang terstruktur agar perusahaan dapat mengetahui:

- Jumlah palet yang telah dikeluarkan.
- Jumlah palet yang telah dikembalikan.
- Jumlah palet yang masih berada di customer.
- Kondisi palet yang dikembalikan.
- Jumlah palet yang rusak atau hilang.
- Riwayat transaksi setiap customer.

Oleh karena itu, diperlukan aplikasi berbasis web untuk mengelola pencatatan pergerakan palet secara terpusat.

## 1.2 Tujuan Sistem

1. Digitalisasi pencatatan palet keluar dan kembali.
2. Mempermudah monitoring palet setiap customer.
3. Mengurangi kesalahan pencatatan transaksi.
4. Mempermudah identifikasi palet yang belum dikembalikan.
5. Menyediakan riwayat transaksi yang dapat ditelusuri.
6. Menyediakan laporan pergerakan palet.

## 1.3 Target Pengguna

| Pengguna | Tanggung Jawab |
|---|---|
| Administrator | Mengelola akun dan konfigurasi sistem |
| Staff Operasional | Mencatat transaksi palet keluar dan kembali |
| Supervisor | Memantau transaksi dan laporan |
| Manager | Melihat rekapitulasi dan laporan operasional |

Hak akses final perlu disesuaikan dengan struktur organisasi perusahaan.

---

# 2. Product Scope

## 2.1 Modul Sistem

Sistem terdiri dari beberapa modul utama.

### A. Dashboard

Menampilkan ringkasan informasi:

- Total palet yang dikelola.
- Total palet keluar.
- Total palet kembali.
- Total palet yang masih berada di customer.
- Total palet rusak.
- Total palet hilang.
- Aktivitas transaksi terbaru.

### B. Master Data Customer

Mengelola informasi customer.

Data:
- ID Customer.
- Nama Customer.
- Alamat.
- Nomor Telepon.
- Status Customer.

### C. Master Data Palet

Mengelola jenis dan identitas palet.

Data:
- ID Palet atau ID Jenis Palet.
- Kode Palet.
- Nama Jenis Palet.
- Deskripsi.
- Status.

Metode identifikasi palet masih menunggu konfirmasi perusahaan.

### D. Transaksi Palet Keluar

Mencatat pengeluaran palet kepada customer.

Data:
- Nomor Transaksi.
- Tanggal Keluar.
- Customer.
- Jenis Palet.
- Jumlah Palet.
- Petugas.
- Keterangan.

### E. Transaksi Palet Kembali

Mencatat pengembalian palet dari customer.

Data:
- Nomor Pengembalian.
- Tanggal Pengembalian.
- Customer.
- Referensi Transaksi Keluar.
- Jenis Palet.
- Jumlah Kembali.
- Kondisi Palet.
- Petugas.
- Keterangan.

### F. Monitoring Saldo Customer

Menampilkan jumlah palet yang masih menjadi tanggung jawab setiap customer.

Informasi:
- Customer.
- Jenis Palet.
- Total Keluar.
- Total Kembali.
- Total Belum Kembali.

### G. Riwayat Transaksi

Menampilkan seluruh transaksi berdasarkan:

- Periode.
- Customer.
- Jenis Palet.
- Jenis Transaksi.
- Status Pengembalian.

### H. Laporan

Jenis laporan:

1. Laporan Palet Keluar.
2. Laporan Palet Kembali.
3. Laporan Saldo Customer.
4. Laporan Palet Belum Kembali.
5. Laporan Palet Rusak.
6. Laporan Palet Hilang.

Format ekspor Excel dan PDF masih perlu dikonfirmasi.

---

# 3. Business Process

## 3.1 Proses Palet Keluar

1. Staff login ke aplikasi.
2. Staff membuka menu Palet Keluar.
3. Staff memilih customer.
4. Staff memilih jenis palet.
5. Staff memasukkan jumlah palet.
6. Staff memasukkan informasi tambahan.
7. Sistem melakukan validasi.
8. Sistem menyimpan transaksi.
9. Sistem memperbarui saldo palet customer.

## 3.2 Proses Palet Kembali

1. Staff login ke aplikasi.
2. Staff membuka menu Palet Kembali.
3. Staff memilih customer.
4. Sistem menampilkan transaksi keluar yang masih memiliki saldo pengembalian.
5. Staff memilih transaksi.
6. Staff memasukkan jumlah palet kembali.
7. Staff menentukan kondisi palet.
8. Sistem memvalidasi jumlah pengembalian.
9. Sistem menyimpan transaksi.
10. Sistem memperbarui saldo customer.

## 3.3 Proses Monitoring

1. Pengguna membuka dashboard.
2. Sistem mengambil data transaksi.
3. Sistem menghitung total palet keluar.
4. Sistem menghitung total palet kembali.
5. Sistem menghitung saldo palet setiap customer.
6. Sistem menampilkan hasil dalam bentuk tabel dan ringkasan.

---

# 4. Business Rules

Aturan bisnis awal:

| ID | Aturan |
|---|---|
| BR-001 | Setiap transaksi memiliki nomor unik. |
| BR-002 | Transaksi keluar harus memiliki customer. |
| BR-003 | Transaksi kembali harus mengacu pada transaksi keluar. |
| BR-004 | Pengembalian dapat dilakukan secara bertahap apabila diizinkan perusahaan. |
| BR-005 | Jumlah pengembalian tidak boleh melebihi jumlah yang belum dikembalikan. |
| BR-006 | Setiap transaksi harus mencatat petugas. |
| BR-007 | Palet rusak harus memiliki informasi kondisi. |
| BR-008 | Palet hilang harus tercatat sebagai kehilangan, bukan pengembalian fisik. |
| BR-009 | Riwayat transaksi harus dapat ditelusuri. |
| BR-010 | Perubahan transaksi harus tercatat dalam audit trail. |

---

# 5. Kebutuhan Fungsional

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-001 | Login dan logout pengguna | High |
| FR-002 | Mengelola data customer | High |
| FR-003 | Mengelola jenis palet | High |
| FR-004 | Mencatat palet keluar | High |
| FR-005 | Mencatat palet kembali | High |
| FR-006 | Melihat saldo customer | High |
| FR-007 | Melihat riwayat transaksi | High |
| FR-008 | Melihat laporan palet | High |
| FR-009 | Mengelola hak akses pengguna | Medium |
| FR-010 | Mengekspor laporan | Medium |
| FR-011 | Melihat aktivitas pengguna | Medium |

---

# 6. Kebutuhan Non-Fungsional

## 6.1 Security

- Sistem menggunakan autentikasi.
- Hak akses dibatasi berdasarkan role.
- Password disimpan menggunakan hashing.
- Validasi dilakukan di sisi server.
- Transaksi sensitif menggunakan database transaction.

## 6.2 Performance

- Data ditampilkan menggunakan pagination.
- Query database harus efisien.
- Dashboard tidak boleh menghitung ulang seluruh transaksi secara tidak perlu.

## 6.3 Usability

- Antarmuka sederhana.
- Responsif untuk desktop dan smartphone.
- Form transaksi mudah dipahami.
- Informasi saldo mudah ditemukan.

## 6.4 Data Integrity

- Mencegah transaksi pengembalian berlebih.
- Menjaga konsistensi saldo customer.
- Mencegah transaksi ganda akibat pengiriman form berulang.
- Menyimpan histori perubahan transaksi.

---

# 7. Success Metrics

Sistem dinyatakan berhasil apabila:

1. Transaksi keluar dapat dicatat.
2. Transaksi kembali dapat dicatat.
3. Saldo customer dapat dihitung secara konsisten.
4. Transaksi pengembalian berlebih dapat dicegah.
5. Riwayat transaksi dapat ditelusuri.
6. Laporan dapat dihasilkan sesuai periode.

---

# 8. Open Questions

Pertanyaan yang masih membutuhkan validasi:

1. Apakah palet memiliki barcode atau nomor identitas unik?
2. Apakah pencatatan berdasarkan jenis dan jumlah atau identitas setiap palet?
3. Apakah satu transaksi dapat berisi beberapa jenis palet?
4. Apakah pengembalian dapat dilakukan bertahap?
5. Apakah palet rusak tetap menjadi tanggung jawab customer?
6. Bagaimana mekanisme pencatatan palet hilang?
7. Apakah transaksi membutuhkan nomor surat jalan?
8. Apakah diperlukan persetujuan supervisor?
9. Apakah transaksi yang sudah disimpan dapat diedit?
10. Apakah diperlukan ekspor Excel dan PDF?

---

# 9. Development Approach

Pengembangan dilakukan secara bertahap:

1. Requirement Gathering.
2. Business Process Analysis.
3. System Design.
4. Database Design.
5. UI/UX Design.
6. Backend Development.
7. Frontend Development.
8. Integration Testing.
9. User Acceptance Testing.
10. Deployment.

**Catatan:** Dokumen ini merupakan baseline kebutuhan produk. Fitur dan aturan yang masih berstatus asumsi harus dikonfirmasi sebelum implementasi.