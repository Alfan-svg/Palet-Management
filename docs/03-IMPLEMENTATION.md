# IMPLEMENTATION LOG

## Pallet Management System

| Info | Detail |
|---|---|
| Versi | 1.0.0 |
| Framework | Laravel 13 |
| Database | MySQL 8 |
| Dibuat | 2026-12-17 |

---

## Status Fitur

| Modul | Status | Catatan |
|---|---|---|
| Authentication | ✅ Selesai | Login, logout, session, role check |
| Dashboard | ✅ Selesai | 7 stat cards, recent transactions |
| Customer Management | ✅ Selesai | CRUD + saldo per jenis palet di detail |
| Pallet Type Management | ✅ Selesai | CRUD |
| Outgoing Transaction | ✅ Selesai | CRUD + auto nomor + validasi |
| Return Transaction | ✅ Selesai | CRUD + BR-003/BR-005 + BR-008 |
| Monitoring Saldo | ✅ Selesai | Per customer per jenis palet + filter |
| Riwayat Transaksi | ✅ Selesai | Gabungan outgoing & return + filter |
| Laporan | ✅ Selesai | 6 jenis laporan + filter periode |
| User Management | ✅ Selesai | CRUD + role + password change |
| Audit Log Transaksi | ✅ Selesai | Trait HasAuditLog pada 4 model, viewer halaman |

---

## Database

### Tabel

| Tabel | Deskripsi |
|---|---|
| `users` | Akun pengguna sistem |
| `customers` | Master data customer |
| `pallet_types` | Master jenis palet |
| `outgoing_transactions` | Transaksi palet keluar |
| `return_transactions` | Transaksi palet kembali |
| `sessions` | Laravel session |
| `cache` | Laravel cache |
| `jobs` | Laravel queue |

### Kolom Penting

**users**
- `role`: enum (admin, staff, supervisor, manager)
- `is_active`: boolean — user non-aktif tidak bisa login

**outgoing_transactions**
- `transaction_number`: unik, format `OUT-YYYYMM-XXXX`
- `returned_quantity`: diperbarui otomatis setiap ada return
- `status`: open → partial → closed (dihitung otomatis)

**return_transactions**
- `return_number`: unik, format `RET-YYYYMM-XXXX`
- `condition`: good | damaged | lost
- `outgoing_transaction_id`: wajib ada (BR-003)

---

## Arsitektur

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── CustomerController.php
│   │   ├── PalletTypeController.php
│   │   ├── OutgoingTransactionController.php
│   │   ├── ReturnTransactionController.php
│   │   ├── BalanceController.php
│   │   ├── HistoryController.php
│   │   ├── ReportController.php
│   │   └── UserController.php
│   ├── Middleware/
│   │   └── RoleMiddleware.php
│   └── Requests/
│       ├── CustomerRequest.php
│       ├── PalletTypeRequest.php
│       ├── OutgoingTransactionRequest.php
│       ├── ReturnTransactionRequest.php
│       └── UserRequest.php
├── Models/
│   ├── User.php
│   ├── Customer.php
│   ├── PalletType.php
│   ├── OutgoingTransaction.php
│   └── ReturnTransaction.php
└── Services/
    ├── TransactionNumberService.php
    └── ReturnTransactionService.php
```

---

## Business Rules yang Diimplementasi

| BR | Implementasi |
|---|---|
| BR-001 | Auto-generate nomor unik `OUT-YYYYMM-XXXX` dan `RET-YYYYMM-XXXX` via `TransactionNumberService` |
| BR-002 | `customer_id` wajib + hanya customer aktif di `OutgoingTransactionRequest` |
| BR-003 | `outgoing_transaction_id` wajib di `ReturnTransactionRequest` |
| BR-004 | Pengembalian bertahap didukung — `returned_quantity` di outgoing diakumulasi |
| BR-005 | Validasi `quantity <= outstanding` di `ReturnTransactionRequest::withValidator()` dan `ReturnTransactionService::store()` |
| BR-006 | `created_by` = `auth()->id()` pada setiap transaksi |
| BR-007 | Field `condition` wajib diisi pada return transaction |
| BR-008 | Kondisi `lost` ditandai sebagai non-fisik, namun saldo tetap terpenuhi |
| BR-009 | SoftDeletes pada semua tabel — data tidak dihapus permanen |
| BR-010 | `timestamps()` pada semua tabel, `updated_at` otomatis |

---

## Akun Default (Seeder)

| Email | Password | Role |
|---|---|---|
| admin@pallet.test | password | Administrator |
| staff@pallet.test | password | Staff Operasional |

**Ganti password sebelum production!**

---

## Routes

| Group | Route | Controller |
|---|---|---|
| Guest | GET /login | AuthController@showLogin |
| Guest | POST /login | AuthController@login |
| Auth | POST /logout | AuthController@logout |
| Auth | GET /dashboard | DashboardController@index |
| Auth | Resource /customers | CustomerController |
| Auth | Resource /pallet-types | PalletTypeController |
| Auth | Resource /outgoing | OutgoingTransactionController |
| Auth | Resource /returns | ReturnTransactionController |
| Auth | GET /api/open-outgoings | ReturnTransactionController@getOpenOutgoings |
| Auth | GET /balance | BalanceController@index |
| Auth | GET /history | HistoryController@index |
| Auth | GET /reports | ReportController@index |
| Auth+Admin | Resource /users | UserController |

---

## Services

### TransactionNumberService
- `generateOutgoingNumber()`: generate `OUT-YYYYMM-XXXX`
- `generateReturnNumber()`: generate `RET-YYYYMM-XXXX`
- Menggunakan `withTrashed()` agar nomor tidak terulang meski transaksi dihapus

### ReturnTransactionService
- `store(array $data)`: simpan return + update `returned_quantity` + update status outgoing — semua dalam `DB::transaction`
- `destroy(ReturnTransaction $return)`: hapus return + rollback `returned_quantity` — semua dalam `DB::transaction`

---

## Komponen Blade

| Komponen | Deskripsi |
|---|---|
| `x-badge` | Badge warna-warni untuk status/kondisi |
| `x-stat-card` | Card statistik untuk dashboard |
| `x-sidebar-link` | Link sidebar dengan active state otomatis |
| `icons/*` | 8 SVG icons inline |

---

## Panduan Instalasi

```bash
# 1. Clone dan install dependensi
composer install
npm install

# 2. Copy env
cp .env.example .env
php artisan key:generate

# 3. Setup database di .env
# DB_DATABASE=Palet_Management_DB
# DB_USERNAME=...
# DB_PASSWORD=...

# 4. Migrasi dan seeder
php artisan migrate
php artisan db:seed

# 5. Build assets
npm run build

# 6. Jalankan
php artisan serve
```

---

## Hal yang Belum Dikonfirmasi (Open Questions PRD)

| No | Pertanyaan | Status |
|---|---|---|
| Q1 | Apakah palet punya barcode/nomor identitas unik per unit? | Belum dikonfirmasi — saat ini berdasarkan jenis dan jumlah |
| Q3 | Apakah satu transaksi bisa berisi beberapa jenis palet? | Belum — saat ini 1 transaksi = 1 jenis palet |
| Q7 | Apakah perlu nomor surat jalan? | Belum — saat ini ada field keterangan |
| Q8 | Apakah perlu approval supervisor? | Belum — semua langsung tersimpan |
| Q9 | Apakah transaksi yang sudah disimpan dapat diedit? | Outgoing bisa edit jika belum ada return. Return tidak bisa diedit |
| Q10 | Apakah perlu export Excel/PDF? | Belum — perlu konfirmasi dan package tambahan |

---

## Audit Log (BR-010)

### Cara Kerja
Menggunakan trait `HasAuditLog` (`app/Traits/HasAuditLog.php`) yang dipasang pada 4 model:
- `OutgoingTransaction`
- `ReturnTransaction`
- `Customer`
- `PalletType`

Trait men-hook event Eloquent (`created`, `updated`, `deleted`, `restored`) dan menulis ke tabel `audit_logs`.

### Yang Dicatat
| Field | Keterangan |
|---|---|
| `auditable_type` | Nama class model |
| `auditable_id` | ID record yang berubah |
| `event` | created / updated / deleted / restored |
| `old_values` | Snapshot data sebelum perubahan (JSON) |
| `new_values` | Snapshot data setelah perubahan (JSON) |
| `user_id` | ID user yang melakukan aksi |
| `user_name` | Snapshot nama user saat event |
| `ip_address` | IP address request |
| `user_agent` | Browser/client |

### Yang Tidak Dicatat
- Field `password`, `remember_token` (sensitif)
- Perubahan `updated_at` saja (noise)
- Field di `$hidden` model

### Akses Halaman
- **Admin** dan **Supervisor** dapat melihat audit log
- Route: `GET /audit-logs` (list + filter) dan `GET /audit-logs/{id}` (detail diff)
- Link di sidebar Administrasi
