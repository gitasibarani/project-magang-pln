# Fitur Notifikasi Aset Membutuhkan Perhatian Khusus

## Deskripsi Fitur
Fitur ini memberikan notifikasi otomatis ketika sebuah aset telah di-monitoring lebih dari **5 kali berturut-turut dengan kondisi yang sama**. Ini membantu admin untuk mengetahui aset mana yang memerlukan perhatian khusus atau tindakan perbaikan lebih lanjut.

## Cara Kerja

### 1. User Input Kondisi Aset
Ketika melakukan monitoring (membuat/mengupdate repair record), user akan memilih kondisi aset dari 3 opsi:
- **Baik** - Aset dalam kondisi baik
- **Rusak Ringan** - Aset mengalami kerusakan ringan
- **Rusak Berat** - Aset mengalami kerusakan berat

### 2. Sistem Otomatis Mendeteksi
Setiap kali ada record monitoring baru dibuat atau diupdate:
- Sistem akan memeriksa 5 record monitoring terbaru untuk aset tersebut
- Jika semua 5 monitoring memiliki kondisi yang sama, sistem akan membuat notifikasi
- Notifikasi hanya dibuat satu kali (tidak duplikasi)

### 3. Admin Menerima Notifikasi
Notifikasi akan ditampilkan di dashboard dengan informasi:
- Nama aset
- Berapa kali aset telah di-monitoring
- Kondisi aset yang konsisten
- Pesan rekomendasi untuk tindakan selanjutnya

## File yang Diubah/Dibuat

### 1. Migration
**File:** `database/migrations/2026_01_28_000000_add_condition_to_repairs_table.php`
- Menambahkan kolom `condition` untuk menyimpan kondisi aset
- Menambahkan kolom `same_condition_count` untuk tracking

### 2. Models
**File: `app/Models/Repair.php`**
- Menambahkan `condition` dan `same_condition_count` ke `$fillable`

**File: `app/Models/AppNotification.php`**
- Menambahkan `product_id` ke `$fillable` untuk link notifikasi ke aset

### 3. Observer
**File:** `app/Observers/RepairObserver.php` (BARU)
- Menangani logic deteksi 5 monitoring dengan kondisi sama
- Membuat notifikasi otomatis
- Method `checkSameConditionCount()` untuk memeriksa kondisi
- Method `translateCondition()` untuk menerjemahkan kondisi ke bahasa yang friendly

### 4. Service Provider
**File:** `app/Providers/AppServiceProvider.php`
- Mendaftarkan `RepairObserver` ke model `Repair`

### 5. Controller
**File:** `app/Http/Controllers/Admin/RepairController.php`
- Method `store()` - menambahkan parameter `condition`
- Method `update()` - menambahkan parameter `condition`
- Validasi untuk kondisi: `in:baik,rusak_ringan,rusak_berat`

### 6. Views
**File:** `resources/views/admin/repair/create.blade.php`
- Menambahkan select field untuk memilih kondisi aset

**File:** `resources/views/admin/repair/edit.blade.php`
- Menambahkan select field untuk memilih/mengubah kondisi aset

## Implementasi

### Langkah 1: Run Migration
```bash
php artisan migrate
```

### Langkah 2: Testing
1. Buat 5 record monitoring berturut-turut dengan kondisi yang sama untuk satu aset
2. Setelah record ke-5 disimpan, cek tabel `app_notifications` untuk melihat notifikasi otomatis
3. Notifikasi akan muncul di dashboard dengan status `is_read = false`

## Contoh Skenario

**Aset:** Printer Canon Model X

- Monitoring 1 (Jan 26): Kondisi = "Rusak Ringan"
- Monitoring 2 (Jan 27): Kondisi = "Rusak Ringan"
- Monitoring 3 (Jan 28): Kondisi = "Rusak Ringan"
- Monitoring 4 (Jan 28): Kondisi = "Rusak Ringan"
- Monitoring 5 (Jan 28): Kondisi = "Rusak Ringan"

**Hasil:** Notifikasi otomatis dibuat:
- **Judul:** "Aset Membutuhkan Perhatian Khusus"
- **Pesan:** "Aset Printer Canon Model X telah di-monitoring 5 kali berturut-turut dengan kondisi 'Rusak Ringan'. Aset ini membutuhkan perhatian khusus atau tindakan lebih lanjut."

## Catatan Penting

1. **Urutan Chronological**: Sistem memeriksa 5 record terbaru berdasarkan `repaired_date` dan `id`
2. **Sekali Notifikasi**: Notifikasi hanya dibuat sekali sampai di-mark sebagai read
3. **Update Support**: Jika kondisi di-update, sistem akan memeriksa ulang dan update notifikasi jika diperlukan
4. **Opsi Kondisi Dapat Dimodifikasi**: Jika ingin menambah opsi kondisi, update:
   - Form HTML (create/edit.blade.php)
   - Validasi di Controller
   - Method `translateCondition()` di Observer jika ingin terjemahan berbeda

## Enhancement Masa Depan

Beberapa ide enhancement yang bisa dilakukan:
1. Auto-create repair ticket atau task untuk aset yang perlu perhatian khusus
2. Email notification ke admin
3. Dashboard widget khusus untuk monitoring aset dengan perhatian khusus
4. Trend analysis - aset yang paling sering mengalami masalah
5. SMS notification untuk urgent cases
