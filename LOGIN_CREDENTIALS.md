# Kredensial Login - Sistem Iuran Gereja

## 🔑 Akun Testing

Gunakan kredensial berikut untuk login ke sistem:

### 👨‍💼 **Admin**
- **Email**: `admin@gereja.com`
- **Password**: `admin123`
- **Akses**: 
  - Dashboard Admin dengan statistik lengkap
  - Kelola data Umat (CRUD)
  - Kelola data Bendahara (CRUD)
  - Kelola Wilayah dan Lingkungan
  - Lihat semua riwayat pembayaran
  - Grafik revenue tahunan

---

### 💰 **Bendahara 1** (Lingkungan St. Petrus)
- **Email**: `bendahara1@gereja.com`
- **Password**: `bendahara123`
- **Wilayah**: Wilayah I
- **Lingkungan**: Lingkungan St. Petrus
- **Akses**:
  - Dashboard Bendahara filtered per lingkungan
  - Verifikasi pembayaran dari umat di lingkungan St. Petrus
  - Approve/Reject pembayaran dengan alasan penolakan
  - Export laporan Excel

### 💰 **Bendahara 2** (Lingkungan St. Paulus)
- **Email**: `bendahara2@gereja.com`
- **Password**: `bendahara123`
- **Wilayah**: Wilayah I
- **Lingkungan**: Lingkungan St. Paulus
- **Akses**:
  - Dashboard Bendahara filtered per lingkungan
  - Verifikasi pembayaran dari umat di lingkungan St. Paulus
  - Approve/Reject pembayaran
  - Export laporan Excel

---

### 👥 **Umat / Jemaat**

#### Umat 1 - Budi Santoso
- **Email**: `budi@gereja.com`
- **Password**: `umat123`
- **Wilayah**: Wilayah I
- **Lingkungan**: Lingkungan St. Petrus
- **Bendahara**: bendahara1@gereja.com

#### Umat 2 - Siti Nurhaliza
- **Email**: `siti@gereja.com`
- **Password**: `umat123`
- **Wilayah**: Wilayah I
- **Lingkungan**: Lingkungan St. Petrus
- **Bendahara**: bendahara1@gereja.com

#### Umat 3 - Ahmad Wijaya
- **Email**: `ahmad@gereja.com`
- **Password**: `umat123`
- **Wilayah**: Wilayah I
- **Lingkungan**: Lingkungan St. Paulus
- **Bendahara**: bendahara2@gereja.com

#### Umat 4 - Maria Magdalena
- **Email**: `maria@gereja.com`
- **Password**: `umat123`
- **Wilayah**: Wilayah I
- **Lingkungan**: Lingkungan St. Paulus
- **Bendahara**: bendahara2@gereja.com

#### Umat 5 - Yohanes Paulus
- **Email**: `yohanes@gereja.com`
- **Password**: `umat123`
- **Wilayah**: Wilayah II
- **Lingkungan**: Lingkungan St. Maria

**Akses Umat**:
- Dashboard dengan statistik pribadi (unpaid, pending, paid)
- Notifikasi pengingat pembayaran
- Notifikasi status verifikasi
- Form pembayaran dengan upload bukti transfer
- Riwayat pembayaran 1 tahun terakhir
- Download receipt pembayaran yang disetujui

---

## 📊 Data Master yang Terseed

### Wilayah (4 wilayah)
1. Wilayah I (W1)
2. Wilayah II (W2)
3. Wilayah III (W3)
4. Wilayah IV (W4)

### Lingkungan (10 lingkungan)
**Wilayah I:**
- Lingkungan St. Petrus (W1L1)
- Lingkungan St. Paulus (W1L2)
- Lingkungan St. Yohanes (W1L3)

**Wilayah II:**
- Lingkungan St. Maria (W2L1)
- Lingkungan St. Yusuf (W2L2)
- Lingkungan St. Theresia (W2L3)

**Wilayah III:**
- Lingkungan St. Fransiskus (W3L1)
- Lingkungan St. Antonius (W3L2)

**Wilayah IV:**
- Lingkungan St. Mikael (W4L1)
- Lingkungan St. Gabriel (W4L2)

### Jenis Iuran (4 jenis)
1. **Iuran Bulanan** - Rp 50.000
   - Iuran wajib bulanan untuk pemeliharaan gereja
   
2. **Iuran Pembangunan** - Rp 100.000
   - Iuran khusus untuk dana pembangunan gereja
   
3. **Iuran Tahunan** - Rp 500.000
   - Iuran tahunan untuk operasional gereja
   
4. **Iuran Sosial** - Rp 25.000
   - Iuran untuk kegiatan sosial dan kemasyarakatan

---

## 🧪 Skenario Testing

### Skenario 1: Admin Mengelola Umat
1. Login sebagai admin (`admin@gereja.com`)
2. Masuk ke menu "Kelola Umat"
3. Tambah umat baru dengan form lengkap
4. Edit data umat existing
5. Lihat statistik di dashboard admin

### Skenario 2: Umat Melakukan Pembayaran
1. Login sebagai umat (`budi@gereja.com`)
2. Lihat notifikasi pengingat pembayaran
3. Klik "Bayar Iuran"
4. Pilih jenis iuran dan periode
5. Upload bukti transfer (JPG/PNG/PDF max 5MB)
6. Submit pembayaran (status: pending)

### Skenario 3: Bendahara Verifikasi Pembayaran
1. Login sebagai bendahara (`bendahara1@gereja.com`)
2. Lihat daftar pembayaran pending di lingkungannya
3. Klik "Verifikasi" pada pembayaran
4. Lihat bukti transfer
5. Pilih Approve atau Reject:
   - **Approve**: Pembayaran disetujui, umat dapat download receipt
   - **Reject**: Pilih alasan dari dropdown, umat menerima notifikasi penolakan

### Skenario 4: Bendahara Export Laporan
1. Login sebagai bendahara
2. Klik menu "Export Excel"
3. Pilih bulan dan tahun
4. Download file CSV laporan pembayaran

### Skenario 5: Testing Role-Based Access
1. Login sebagai umat, coba akses `/admin/dashboard` → **403 Forbidden**
2. Login sebagai bendahara, coba akses `/admin/umat` → **403 Forbidden**
3. Login sebagai bendahara1, coba verifikasi pembayaran umat di lingkungan St. Paulus → **Tidak muncul di list** (filtered)

---

## 🔄 Re-seeding Database

Jika ingin reset database dan seed ulang:

```bash
# Drop semua table, migrate ulang, dan seed
php artisan migrate:fresh --seed

# Atau jika hanya ingin seed ulang (tanpa drop table)
php artisan db:seed --force
```

---

## 📝 Catatan Penting

1. **Password Default**:
   - Admin: `admin123`
   - Bendahara: `bendahara123`
   - Umat: `umat123`

2. **User Status**: Semua user sudah di-set `is_active = true`

3. **Bendahara Filtering**: 
   - Bendahara1 hanya bisa akses pembayaran umat di Lingkungan St. Petrus
   - Bendahara2 hanya bisa akses pembayaran umat di Lingkungan St. Paulus

4. **Registration**: Disabled - hanya admin yang bisa membuat akun user baru

5. **File Upload**: Bukti transfer disimpan di `storage/app/public/payment_proofs/`

---

## 🚀 Quick Start

1. Pastikan sudah migrate database:
   ```bash
   php artisan migrate
   ```

2. Seed database:
   ```bash
   php artisan db:seed
   ```

3. Create storage link:
   ```bash
   php artisan storage:link
   ```

4. Start server:
   ```bash
   php artisan serve
   ```

5. Buka browser: `http://localhost:8000`

6. Login dengan kredensial di atas

---

Selamat mencoba! 🎉
