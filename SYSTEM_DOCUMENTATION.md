# Sistem Manajemen Iuran Gereja - Dokumentasi

## 🎯 Overview

Sistem Manajemen Iuran Gereja adalah aplikasi web berbasis Laravel untuk mengelola pembayaran iuran jemaat gereja dengan sistem yang transparan dan akuntabel.

## ✨ Fitur Utama

### 1. **Landing Page**
- Tampilan modern dan responsive
- Informasi lengkap tentang sistem
- Fitur unggulan dan cara kerja
- Link untuk login

### 2. **Role-Based Authentication**
Sistem memiliki 3 level akses:

#### **Admin**
- Dashboard dengan statistik lengkap
- Kelola data umat (Create, Read, Update, Delete)
- Kelola data bendahara (CRUD)
- Kelola wilayah dan lingkungan
- Lihat semua riwayat pembayaran
- Grafik pendapatan tahunan

#### **Bendahara**
- Dashboard filtered per lingkungan
- Verifikasi pembayaran dari umat
- Approve/Reject pembayaran dengan alasan:
  - "Bukti transfer tidak jelas"
  - "Bukti transfer tidak menunjukkan transaksi yang relevan"
  - "Dana belum masuk"
- Export laporan ke Excel
- Filter pembayaran per bulan/tahun/status

#### **Umat**
- Dashboard dengan statistik pribadi
- Notifikasi pengingat pembayaran
- Notifikasi status verifikasi
- Form pembayaran dengan upload bukti transfer
- Riwayat pembayaran 1 tahun terakhir
- Download receipt untuk pembayaran yang disetujui

## 🔐 Authentication Flow

1. **Landing Page** → Semua user
2. **Login** → Redirect berdasarkan role:
   - Admin → `/admin/dashboard`
   - Bendahara → `/bendahara/dashboard`
   - Umat → `/umat/dashboard`
3. **Logout** → 
   - Backend (Admin/Bendahara): Dropdown menu di kanan atas dengan info profile
   - Frontend (Umat): Button logout di navigation bar
   - Redirect ke landing page setelah logout
4. **Registration Disabled** → Hanya admin yang bisa membuat akun user

## 📂 Struktur File

### Controllers
```
app/Http/Controllers/
├── Auth/
│   └── LoginController.php (role-based redirect)
├── Admin/
│   └── AdminController.php (admin dashboard + CRUD umat/bendahara)
├── Bendahara/
│   └── BendaharaController.php (dashboard, verifikasi, export Excel)
├── Frontend/
│   └── UmatController.php (dashboard, notifikasi, pembayaran)
├── UserController.php (existing CRUD)
├── WilayahController.php
├── LingkunganController.php
└── PaymentsController.php
```

### Views
```
resources/views/
├── welcome.blade.php (Landing Page)
├── layouts/
│   ├── backend.blade.php (Admin & Bendahara layout dengan role-based menu)
│   └── frontend.blade.php (Umat layout)
├── admin/
│   ├── dashboard.blade.php (Admin dashboard dengan Chart.js)
│   ├── umat/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── edit.blade.php
│   └── bendahara/
│       ├── index.blade.php
│       ├── create.blade.php
│       └── edit.blade.php
├── bendahara/
│   ├── dashboard.blade.php
│   ├── verification-list.blade.php
│   └── verification-detail.blade.php (dengan modal reject)
└── frontend/
    ├── dashboard.blade.php
    ├── notifications.blade.php
    ├── payment-create.blade.php
    └── payment-history.blade.php
```

### Middleware
```
app/Http/Middleware/
└── CheckRole.php (role-based access control)
```

### Routes
```php
// Public
GET  /                          → Landing Page

// Auth (no registration)
POST /login                     → Login
POST /logout                    → Logout

// Admin Routes (middleware: auth, role:admin)
GET  /admin/dashboard
GET  /admin/umat                → List umat
GET  /admin/umat/create         → Form tambah umat
POST /admin/umat                → Store umat
GET  /admin/umat/{id}/edit      → Form edit umat
PUT  /admin/umat/{id}           → Update umat
DELETE /admin/umat/{id}         → Delete umat

GET  /admin/bendahara           → List bendahara
GET  /admin/bendahara/create    → Form tambah bendahara
POST /admin/bendahara           → Store bendahara
GET  /admin/bendahara/{id}/edit → Form edit bendahara
PUT  /admin/bendahara/{id}      → Update bendahara
DELETE /admin/bendahara/{id}    → Delete bendahara

// Bendahara Routes (middleware: auth, role:bendahara)
GET  /bendahara/dashboard
GET  /bendahara/verification             → List pembayaran
GET  /bendahara/verification/{id}        → Detail pembayaran
POST /bendahara/verification/{id}/approve → Approve pembayaran
POST /bendahara/verification/{id}/reject  → Reject pembayaran (with reason)
GET  /bendahara/export/excel             → Export Excel (filter by month/year)

// Umat Routes (middleware: auth, role:umat)
GET  /umat/dashboard
GET  /umat/notifications
GET  /umat/payment/create
POST /umat/payment/store
GET  /umat/payment/history
GET  /umat/payment/{id}/receipt
```

## 🗄️ Database Schema

### Users Table
- `role`: enum ('admin', 'bendahara', 'umat')
- `wilayah_id`: foreign key
- `lingkungan_id`: foreign key
- `is_active`: boolean

### Payments Table
- `status`: enum ('pending', 'approved', 'rejected')
- `note`: text (untuk alasan penolakan)
- `verified_by`: foreign key to users
- `verified_at`: timestamp
- `file_id`: string (path bukti transfer)

### Dues Table (Jenis Iuran)
- `name`, `amount`, `description`, `active`

### Wilayah & Lingkungan Tables
- Hierarchical structure

## 🎨 UI/UX Features

### Landing Page
- Gradient hero section dengan pattern
- 6 feature cards dengan icon
- About section dengan 2 kolom
- CTA section
- Footer dengan kontak info
- Sticky navigation
- Responsive design

### Admin Dashboard
- 4 Stats cards (Total Umat, Bendahara, Pending, Approved)
- Revenue cards (Bulan & Tahun ini)
- Chart.js bar chart untuk revenue bulanan
- Table pembayaran terbaru

### Bendahara Dashboard
- 4 Stats cards (Pending, Approved, Rejected, Revenue)
- Quick actions (Lihat Verifikasi, Export Excel)
- Table pembayaran terbaru per lingkungan

### Umat Dashboard
- 3 Stats cards (Unpaid, Pending, Paid)
- Recent notifications preview
- Quick action buttons

### Verification Detail
- 2 kolom layout (Info kiri, Bukti transfer kanan)
- Image preview untuk JPG/PNG
- PDF viewer link untuk PDF
- Modal reject dengan dropdown alasan
- Inline approve button

## 🔒 Security Features

1. **Role-Based Access Control**
   - Middleware `CheckRole` untuk proteksi route
   - Automatic logout jika user tidak aktif
   - 403 forbidden jika akses tidak sesuai role

2. **Authentication**
   - Registration disabled (hanya admin bisa buat user)
   - Password hashing dengan bcrypt
   - Login redirect berdasarkan role

3. **Data Validation**
   - Form validation di controller
   - CSRF protection
   - File upload validation (type, size)

4. **Access Control**
   - Bendahara hanya bisa akses pembayaran di lingkungannya sendiri
   - Umat hanya bisa akses data pribadi
   - Admin full access

## 📊 Excel Export

Format CSV dengan UTF-8 BOM encoding:
- No, Nama, Wilayah, Lingkungan, Jenis Iuran, Jumlah, Tanggal Verifikasi
- Filter by month, year, lingkungan
- Automatic filename: `laporan_pembayaran_{year}_{month}.csv`

## 🚀 Installation

1. Clone repository
2. Install dependencies:
   ```bash
   composer install
   npm install
   ```
3. Setup environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Configure database di `.env`
5. Run migrations & seeders:
   ```bash
   php artisan migrate --seed
   ```
6. Create storage link:
   ```bash
   php artisan storage:link
   ```
7. Build assets:
   ```bash
   npm run build
   ```
8. Start server:
   ```bash
   php artisan serve
   ```

## 👤 Default Login

Setelah seeding, gunakan kredensial berikut untuk testing:

**Admin:**
- Email: admin@example.com
- Password: (sesuai seeder)

**Bendahara:**
- Email: bendahara@example.com
- Password: (sesuai seeder)

**Umat:**
- Email: umat@example.com
- Password: (sesuai seeder)

## 🔧 Configuration

### File Upload
- Path: `storage/app/public/payment_proofs/`
- Allowed types: image (jpg, jpeg, png), pdf
- Max size: 5MB

### Rejection Reasons
Defined in `BendaharaController::verificationDetail()`:
1. Bukti transfer tidak jelas
2. Bukti transfer tidak menunjukkan transaksi yang relevan
3. Dana belum masuk

## 📱 Responsive Design

- **Desktop**: Full sidebar, card grid layout
- **Tablet**: Collapsed sidebar, adjusted columns
- **Mobile**: Hidden sidebar with toggle, single column, card layout for tables

## 🎯 Key Features Implementation

### 1. Role-Based Login Redirect
File: `app/Http/Controllers/Auth/LoginController.php`
- Method: `authenticated()`
- Checks `is_active` status
- Redirects based on `role` field

### 2. Admin User Management
File: `app/Http/Controllers/Admin/AdminController.php`
- Separate methods for Umat and Bendahara
- Both use User model with role filter
- Wilayah/Lingkungan dropdown filtering dengan JavaScript

### 3. Bendahara Verification
File: `app/Http/Controllers/Bendahara/BendaharaController.php`
- Filtered by `auth()->user()->lingkungan_id`
- Approve: Sets status, verified_at, verified_by
- Reject: Includes rejection_reason in note field

### 4. Excel Export
Method: `BendaharaController::exportExcel()`
- Uses native PHP CSV functions
- UTF-8 BOM for proper Excel encoding
- Response with download headers

## 📋 TODO / Future Enhancements

- [ ] Email notifications untuk status pembayaran
- [ ] PDF receipt generation (currently plain text)
- [ ] Dashboard analytics lebih detail
- [ ] Bulk approve/reject untuk bendahara
- [ ] Payment reminder scheduler (Laravel Queue)
- [ ] Audit log untuk semua perubahan data
- [ ] Multi-language support (ID/EN)
- [ ] Dark mode toggle
- [ ] API endpoints untuk mobile app

## 🐛 Troubleshooting

### Error: "Table 'wilayahs' doesn't exist"
→ Model sudah menggunakan `protected $table = 'wilayah'` (singular)

### Error: "RelationNotFoundException for role"
→ User model sudah memiliki `role()` relation ke Roles model

### Error: "Storage link not found"
→ Run: `php artisan storage:link`

### Error: "403 Forbidden" setelah login
→ Check user role dan is_active status di database

## 📞 Support

Untuk pertanyaan atau issues, silakan hubungi admin sistem.

---

© 2024 Iuran Gereja. All rights reserved.
