# Fitur Notifikasi Email - Aset Akan Expired

## 📋 Daftar Isi
- [Pengenalan](#pengenalan)
- [Fitur Utama](#fitur-utama)
- [Setup Awal](#setup-awal)
- [Konfigurasi Email](#konfigurasi-email)
- [Cara Kerja](#cara-kerja)
- [Testing](#testing)
- [Troubleshooting](#troubleshooting)

## 📌 Pengenalan

Fitur ini secara otomatis mengirimkan notifikasi email ke administrator ketika ada aset yang akan expired dalam waktu 30 hari ke depan. Sistem ini memastikan tidak ada aset yang terlewatkan dan dapat diambil tindakan tepat waktu.

## ✨ Fitur Utama

1. **Notifikasi Email Otomatis** - Email dikirim ke semua admin user
2. **In-App Notifications** - Notifikasi juga ditampilkan di dashboard
3. **Tracking Email** - Sistem mencatat kapan email dikirim
4. **Duplikasi Prevention** - Mencegah notifikasi duplikat per hari
5. **Template Email Professional** - Template HTML yang responsif dan informatif
6. **Scheduled Task** - Berjalan otomatis setiap hari

## 🚀 Setup Awal

### 1. Jalankan Migration

```bash
php artisan migrate
```

Migration ini akan menambahkan kolom-kolom berikut ke tabel `app_notifications`:
- `product_id`: Foreign key ke tabel products
- `email_sent`: Boolean untuk tracking email
- `email_sent_at`: Timestamp kapan email dikirim

### 2. Konfigurasi Environment (.env)

Tambahkan atau perbarui konfigurasi email Anda:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@inventaris.com
MAIL_FROM_NAME="Sistem Inventaris"
```

**Untuk Gmail:**
- Generate App Password di https://myaccount.google.com/apppasswords
- Gunakan password yang dihasilkan sebagai `MAIL_PASSWORD`

## 📧 Konfigurasi Email

### File Konfigurasi: `config/mail.php`

Sistem menggunakan default mailer yang sudah dikonfigurasi di Laravel. Untuk mengubah mailer:

```php
'default' => env('MAIL_MAILER', 'smtp'),
```

### Supported Mailers:
- `smtp` - SMTP Server (recommended)
- `mailgun` - Mailgun API
- `ses` - Amazon SES
- `postmark` - Postmark API
- `resend` - Resend API
- `log` - Log to file (untuk testing)

## 🔄 Cara Kerja

### Command Schedule

Command berjalan otomatis setiap hari pada waktu yang ditentukan di [app/Console/Kernel.php](app/Console/Kernel.php):

```php
protected function schedule(Schedule $schedule): void
{
    // Run expiration check daily at midnight
    $schedule->command('check:expirations')->daily();
}
```

### Proses Notifikasi

1. **Check Expiration** - Sistem mengecek semua product dengan status "active"
2. **Find Expiring** - Menemukan produk yang akan expired dalam 30 hari
3. **Create In-App Notification** - Membuat notifikasi di tabel `app_notifications`
4. **Send Emails** - Mengirim email ke semua admin users
5. **Mark as Sent** - Mencatat email telah dikirim dengan timestamp
6. **Update Status** - Update status product menjadi "expired" jika sudah melampaui tanggal

### Kriteria Pengecekan

- **Jenis Produk**: Product dengan status "active" dan tanggal expiration_date tidak null
- **Rentang Waktu**: Produk yang akan expired hari ini hingga 30 hari ke depan
- **Penerima**: Semua users dengan role "admin"

## 🧪 Testing

### Manual Testing

#### 1. Test Send Email Sekarang

```bash
php artisan check:expirations
```

Output akan menampilkan:
```
✓ Email sent to admin@example.com for product: Laptop Dell XPS
========================================
Expiration Check Summary
========================================
Products expiring within 30 days: 1
In-app notifications created: 1
Emails sent successfully: 1
Emails failed: 0
========================================
```

#### 2. Test dengan Log Driver (Development)

Untuk development tanpa mengirim email sebenarnya, ubah `.env`:

```env
MAIL_MAILER=log
MAIL_LOG_CHANNEL=single
```

Email akan disimpan di `storage/logs/laravel.log`:

```bash
tail -f storage/logs/laravel.log
```

#### 3. Create Test Product

```bash
php artisan tinker

# Di dalam tinker shell:
$product = Product::create([
    'product_code' => 'TEST-001',
    'name' => 'Test Expiring Product',
    'category_id' => 1,
    'user_id' => 1,
    'image' => 'test.jpg',
    'price' => '100000',
    'expiration_date' => now()->addDays(15), // Akan expired dalam 15 hari
    'status' => 'active'
]);

exit
```

Kemudian jalankan:
```bash
php artisan check:expirations
```

### Database Verification

Check notifikasi yang dibuat:

```bash
php artisan tinker

# Di dalam tinker shell:
AppNotification::with('product')->where('title', 'Barang akan segera expired')->latest()->first();
```

Output akan menampilkan detail notifikasi termasuk email_sent dan email_sent_at.

## 📱 Email Template

### File: `resources/views/emails/expiring-asset.blade.php`

Template ini menampilkan:
- Header dengan gradient purple
- Alert warning
- Detail produk (code, name, kategori, lokasi, tanggal)
- Sisa hari hingga expired
- Tindakan yang diperlukan
- Call-to-action button
- Professional footer

### Customization

Untuk mengubah template, edit file `resources/views/emails/expiring-asset.blade.php`:

```blade
{{-- Ganti warna header --}}
.header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

{{-- Ganti URL action button --}}
<a href="{{ config('app.url') }}/admin/repair" class="btn">Lihat Aset</a>
```

## 🐛 Troubleshooting

### Email Tidak Terkirim

**Masalah**: Email tidak terkirim meskipun command sudah dijalankan

**Solusi**:

1. Check konfigurasi MAIL di `.env`:
```bash
php artisan config:clear
php artisan config:cache
```

2. Test SMTP connection:
```bash
php artisan tinker
Mail::raw('Test', function ($message) {
    $message->to('test@example.com');
});
```

3. Check log file:
```bash
tail -f storage/logs/laravel.log
```

### Admin Users Tidak Menerima Email

**Masalah**: Email hanya dikirim ke beberapa admin

**Solusi**:

1. Verify admin users memiliki role 'admin':
```bash
php artisan tinker
User::role('admin')->get();
```

2. Jika tidak ada admin, ubah filter di command atau tambah role ke users:
```bash
php artisan tinker
$user = User::find(1);
$user->assignRole('admin');
```

### Notifikasi Duplikat

**Masalah**: Notifikasi yang sama muncul berulang kali

**Solusi**: Sistem sudah prevent duplikasi per hari. Jika masih ada:

1. Check timestamp:
```bash
php artisan tinker
AppNotification::where('product_id', 1)->latest()->get();
```

2. Clear notifikasi manual jika perlu (di database)

### Error "Too many emails per day"

**Masalah**: SMTP provider membatasi jumlah email

**Solusi**:

1. Gunakan email queue untuk batching:
   - Ubah `ExpiringAssetNotification` menjadi `ShouldQueue`
   - Setup queue worker: `php artisan queue:work`

2. Batasi admin yang menerima email dengan filtering

## 📊 Database Schema

### Tabel: app_notifications

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT | Primary key |
| title | VARCHAR | Judul notifikasi |
| message | TEXT | Isi notifikasi |
| is_read | BOOLEAN | Status dibaca |
| product_id | BIGINT FK | Reference ke products |
| email_sent | BOOLEAN | Status email terkirim |
| email_sent_at | TIMESTAMP | Waktu email terkirim |
| created_at | TIMESTAMP | Dibuat saat |
| updated_at | TIMESTAMP | Diperbarui saat |

## 📝 Files yang Dibuat/Dimodifikasi

### Files Baru:
- `app/Mail/ExpiringAssetNotification.php` - Mailable class
- `resources/views/emails/expiring-asset.blade.php` - Email template
- `database/migrations/2026_02_01_000000_add_email_tracking_to_app_notifications.php` - Migration

### Files yang Dimodifikasi:
- `app/Models/AppNotification.php` - Tambah fillable fields dan relationships
- `app/Console/Commands/CheckExpirations.php` - Tambah logic pengiriman email
- `app/Models/Product.php` - (Tidak perlu modifikasi, sudah support)

## 🔧 Maintenance

### Schedule Automation

Untuk production, pastikan scheduler berjalan:

```bash
* * * * * cd /path-to-app && php artisan schedule:run >> /dev/null 2>&1
```

Tambahkan ke crontab:
```bash
crontab -e

# Tambahkan baris:
* * * * * cd /path/to/inventaris && php artisan schedule:run >> /dev/null 2>&1
```

### Manual Trigger (Development)

```bash
php artisan check:expirations
```

### Clear Old Notifications

Untuk cleanup notifikasi lama (opsional):

```bash
php artisan tinker
AppNotification::where('created_at', '<', now()->subMonths(3))->delete();
```

## 📚 Additional Resources

- [Laravel Mail Documentation](https://laravel.com/docs/mail)
- [Laravel Scheduling Documentation](https://laravel.com/docs/scheduling)
- [Spatie Permissions (untuk roles)](https://github.com/spatie/laravel-permission)

## 📞 Support

Jika ada pertanyaan atau masalah, hubungi tim development atau lihat dokumentasi fitur di atas.

---

**Last Updated**: February 2026
**Version**: 1.0
