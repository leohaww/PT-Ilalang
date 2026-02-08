# Website Properti PT Ilalang Arsitek

Website properti perumahan profesional untuk PT Ilalang Arsitek dengan fitur lengkap dan desain modern yang responsive.

## 🌟 Fitur Utama

### Halaman Website
- ✅ **Beranda** - Hero section, properti unggulan, testimoni
- ✅ **Daftar Properti** - Filter pencarian, grid properti
- ✅ **Detail Properti** - Galeri foto, spesifikasi lengkap, lokasi maps
- ✅ **Tentang Kami** - Profil perusahaan, visi-misi, layanan
- ✅ **Lokasi** - Peta lokasi kantor, fasilitas sekitar
- ✅ **Progress Pembangunan** - Update progres proyek
- ✅ **Artikel/Blog** - Tips dan panduan properti
- ✅ **Kontak** - Form kontak, informasi lengkap

### Fitur Teknis
- 🎨 **Desain Modern & Elegan** - UI/UX yang menarik
- 📱 **Fully Responsive** - Tampil sempurna di semua device
- 🔍 **Filter & Search** - Pencarian properti yang mudah
- 💬 **WhatsApp Integration** - Tombol chat langsung
- 📧 **Contact Form** - Form booking dan pertanyaan
- 🗺️ **Google Maps Integration** - Lokasi properti
- ⭐ **Sistem Testimoni** - Review dari pelanggan
- 📊 **Database Management** - Pengelolaan data dengan MySQL

## 📋 Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web Server (Apache/Nginx)
- Browser modern (Chrome, Firefox, Safari, Edge)

## 🚀 Cara Instalasi

### 1. Persiapan Server Lokal

Pastikan Anda sudah install salah satu:
- XAMPP (Windows/Mac/Linux)
- WAMP (Windows)
- MAMP (Mac)
- Laragon (Windows)

### 2. Extract File

Extract file `ilalang-property.zip` ke folder:
- **XAMPP**: `C:\xampp\htdocs\ilalang-property`
- **WAMP**: `C:\wamp64\www\ilalang-property`
- **MAMP**: `/Applications/MAMP/htdocs/ilalang-property`
- **Laragon**: `C:\laragon\www\ilalang-property`

### 3. Import Database

1. Buka **phpMyAdmin** di browser:
   - XAMPP/WAMP: `http://localhost/phpmyadmin`
   
2. Klik tab **"Database"**

3. Buat database baru dengan nama: `ilalang_property`

4. Klik database yang baru dibuat

5. Klik tab **"Import"**

6. Klik **"Choose File"** dan pilih file `database.sql`

7. Klik **"Go"** untuk import

### 4. Konfigurasi Database

Edit file `includes/config.php` jika diperlukan:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Username MySQL Anda
define('DB_PASS', '');              // Password MySQL Anda (kosong di XAMPP)
define('DB_NAME', 'ilalang_property');
```

### 5. Jalankan Website

Buka browser dan akses:
```
http://localhost/ilalang-property
```

## 📁 Struktur Folder

```
ilalang-property/
├── admin/              # Panel admin (opsional)
├── assets/             # Asset tambahan
├── css/                # File CSS
│   └── style.css       # CSS utama
├── images/             # Folder gambar
├── includes/           # File include PHP
│   ├── config.php      # Konfigurasi database
│   ├── header.php      # Header website
│   └── footer.php      # Footer website
├── js/                 # File JavaScript
│   └── main.js         # JS utama
├── artikel.php         # Halaman artikel
├── database.sql        # File SQL database
├── detail.php          # Detail properti
├── index.php           # Halaman beranda
├── kontak.php          # Halaman kontak
├── lokasi.php          # Halaman lokasi
├── progres.php         # Halaman progress
├── properti.php        # Daftar properti
├── tentang.php         # Halaman tentang
└── README.md           # File ini
```

## 🎨 Kustomisasi

### Mengubah Informasi Perusahaan

Edit file `includes/config.php`:

```php
define('COMPANY_NAME', 'PT Ilalang Arsitek');
define('COMPANY_TAGLINE', 'Better Design, Better Value');
define('COMPANY_ADDRESS', 'Jl. Sulfat Agung IV No.11, Malang');
define('COMPANY_PHONE', '0811 319 8800');
define('COMPANY_EMAIL', 'ilalang.corp@gmail.com');
define('COMPANY_WHATSAPP', '6281131988800');
```

### Mengubah Warna Tema

Edit file `css/style.css` bagian `:root`:

```css
:root {
    --primary-color: #2c5f2d;      /* Warna utama */
    --secondary-color: #97bc62;     /* Warna sekunder */
    --accent-color: #ffa500;        /* Warna aksen */
}
```

### Menambah Properti Baru

1. Login ke phpMyAdmin
2. Pilih database `ilalang_property`
3. Pilih tabel `properties`
4. Klik "Insert" untuk menambah data baru
5. Isi semua field yang diperlukan
6. Klik "Go" untuk menyimpan

## 📱 Fitur Responsive

Website ini sudah responsive dan akan menyesuaikan tampilan di:
- 📱 Mobile (320px - 768px)
- 📱 Tablet (768px - 992px)
- 💻 Desktop (992px ke atas)

## 🔧 Troubleshooting

### Error "Connection Failed"
- Pastikan MySQL sudah running
- Cek konfigurasi database di `includes/config.php`
- Pastikan database sudah diimport

### Gambar Tidak Muncul
- Pastikan folder `images/` ada
- Upload gambar ke folder `images/`
- Pastikan path gambar benar di database

### Form Tidak Berfungsi
- Pastikan tabel `bookings` sudah ada di database
- Cek error di browser console (F12)

## 📞 Kontak Support

Jika ada pertanyaan atau butuh bantuan:
- **Email**: ilalang.corp@gmail.com
- **WhatsApp**: 0811 319 8800
- **Instagram**: @ilalang.architect

## 📝 Catatan Penting

1. **Keamanan**: Ganti password database untuk production
2. **Backup**: Selalu backup database secara berkala
3. **Images**: Upload gambar berkualitas tinggi untuk properti
4. **SEO**: Update meta description di setiap halaman
5. **SSL**: Gunakan HTTPS untuk website production

## 🎯 Fitur yang Dapat Dikembangkan

- [ ] Panel Admin untuk CRUD properti
- [ ] Sistem login user
- [ ] Wishlist properti favorit
- [ ] Simulasi KPR otomatis
- [ ] Virtual tour 360°
- [ ] Multi-language support
- [ ] Payment gateway integration
- [ ] Email notification otomatis

## 📄 Lisensi

Copyright © 2025 PT Ilalang Arsitek. All rights reserved.

---

**Terima kasih telah menggunakan Website Properti PT Ilalang Arsitek!** 🏡✨

Jika website ini membantu, jangan lupa untuk memberikan rating dan testimoni.
