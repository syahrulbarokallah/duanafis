# Integrasi Admin Dashboard ↔ Frontend

## 📋 Ringkasan Integrasi

Sistem ini mengintegrasikan admin dashboard dengan tampilan depan melalui database SQLite. Setiap produk yang ditambahkan di admin langsung tampil di halaman depan secara otomatis.

## 🏗️ Struktur Sistem

```
duanafis/
├── includes/
│   └── db.php              <-- Koneksi database & CRUD functions
├── data/
│   └── produk.db           <-- Database SQLite (auto-created)
├── admin/
│   ├── index.php           <-- Login page
│   ├── dashboard.php       <-- CRUD Produk
│   └── logout.php          <-- Logout
├── assets/
│   ├── css/
│   │   └── custom.css      <-- Styling frontend
│   ├── js/
│   │   └── script.js       <-- Interaktivitas frontend
│   └── images/             <-- Gambar produk
└── index.php               <-- Homepage (tampil produk dari DB)
```

## 🔐 Admin Credentials (Default)
- **Username**: `admin`
- **Password**: `admin123`

## 🚀 Cara Kerja

### 1. **Tambah Produk di Admin**
- Buka: `http://localhost/duanafis/admin/index.php`
- Login dengan credentials di atas
- Klik "+ Tambah Produk"
- Isi form: Nama, Deskripsi, Harga, Stok, Tipe Produk
- Klik "Simpan Produk"
- **Produk langsung muncul di homepage!**

### 2. **Edit/Hapus Produk**
- Lihat tabel daftar produk di dashboard
- Klik "Hapus" untuk menghapus produk (soft delete)
- Produk otomatis hilang dari homepage

### 3. **Frontend Otomatis Update**
- `index.php` membaca semua produk dari database
- Menggunakan loop PHP untuk generate kartu produk
- Gambar dipetakan otomatis berdasarkan tipe

## 📊 Database Schema

### Tabel: `produk`
```sql
CREATE TABLE produk (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    nama            TEXT NOT NULL,
    deskripsi       TEXT,
    harga           TEXT NOT NULL,
    stok            INTEGER DEFAULT 0,
    type            TEXT NOT NULL,
    gambar          TEXT,
    status          TEXT DEFAULT 'aktif',
    created_at      DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at      DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### Tipe Produk (type)
- `file-undangan` → File Undangan Fotocopy
- `undangan-digital` → Undangan Digital
- `desain-banner` → Desain Banner
- `web-hosting` → File Desain Web & Hostingan

## 🔄 CRUD Operations

### Add Product (Admin)
```php
addProduct($pdo, [
    'nama' => 'Nama Produk',
    'deskripsi' => 'Deskripsi',
    'harga' => 'Rp 50.000',
    'stok' => 25,
    'type' => 'file-undangan'
]);
```

### Get Products (Frontend)
```php
$products = getAllProducts($pdo, 'all');  // Semua produk
$products = getAllProducts($pdo, 'file-undangan');  // By type
```

### Get Product by ID
```php
$product = getProductById($pdo, $id);
```

### Update Product
```php
updateProduct($pdo, $id, [
    'nama' => 'Nama Baru',
    'harga' => 'Rp 75.000',
    'stok' => 30
]);
```

### Delete Product (Soft Delete)
```php
deleteProduct($pdo, $id);  // Ubah status menjadi 'deleted'
```

## ✨ Fitur Otomatis

1. **Auto-Initialize Database** - Database dibuat otomatis saat pertama kali akses
2. **Default Products** - 4 produk default ditambahkan saat database dibuat
3. **Dynamic Grid** - Produk di frontend otomatis terbungkus div 4 kolom
4. **Type Filtering** - Admin bisa filter produk berdasarkan tipe
5. **Image Mapping** - Gambar dipilih otomatis berdasarkan tipe produk

## 🖼️ Image Mapping

Sistem otomatis memilih gambar berdasarkan tipe produk:

| Tipe | Gambar |
|------|--------|
| `file-undangan` | `undangan-fc.png` |
| `undangan-digital` | `undangan_digital.png` |
| `desain-banner` | `desain_baner.png` |
| `web-hosting` | `web_hosting.png` |

Pastikan gambar ada di folder `assets/images/`

## 🔒 Security Notes

- Gunakan environment variables untuk kredensial di production
- Implementasikan proper input validation & sanitization
- Gunakan prepared statements (sudah diterapkan)
- Tambahkan CSRF tokens untuk forms
- Enkripsi password dengan bcrypt (diperlukan upgrade)

## 📝 Customization

### Ubah Default Credentials
Edit `admin/index.php` baris ~16:
```php
if ($username === 'admin' && $password === 'admin123') {
    // Ganti 'admin' dan 'admin123'
}
```

### Tambah Kolom Database
Edit `includes/db.php` fungsi `initializeDatabase()` dan tambahkan kolom di CREATE TABLE

### Ubah Image Default
Edit `index.php` array `$imageMap` untuk map tipe ke gambar

## 🐛 Troubleshooting

1. **Database tidak terbuat**: Pastikan folder `data/` sudah ada dan writable
2. **Produk tidak tampil**: Cek `includes/db.php` koneksi database
3. **Admin login error**: Gunakan default credentials `admin` / `admin123`
4. **Gambar tidak tampil**: Pastikan file ada di `assets/images/`

## 📚 File Penting

- `includes/db.php` - Pusat koneksi & CRUD
- `admin/dashboard.php` - Admin panel management
- `index.php` - Frontend product listing
- `data/produk.db` - Database (auto-created)

---

**Dibuat**: 2026-02-15  
**Version**: 1.0  
**Status**: Fully Integrated ✅
