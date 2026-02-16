# 📋 Product Modal - Testing & Verification Guide

## ✅ Cara Kerja

### Flow Lengkap:
1. **Admin Tambah Produk** → Data disimpan ke database SQLite (`data/produk.db`)
2. **Homepage Load** → PHP loop `getAllProducts()` dari database
3. **Button Click** → JSON encode produk dikirim ke JavaScript
4. **`openProductModal()`** → Extract data JSON dan isi semua field modal
5. **Modal Tampil** → Menampilkan detail produk lengkap

---

## 🔍 Testing Produk Detail

### Manual Test Step by Step:

#### 1. **Lihat JSON Data (Debug)**
```
Akses: http://localhost/duanafis/test-modal.php
```
- Halaman ini menampilkan semua produk dari database dalam format JSON
- Gunakan untuk verify data yang dikirim ke modal

#### 2. **Test di Homepage**
```
Akses: http://localhost/duanafis/
```
- Scroll ke bagian "Produk"
- Lihat 4 kartu produk (atau lebih jika ditambah di admin)
- **Click tombol panah (→)** pada setiap produk

#### 3. **Verify Modal Muncul**
Ketika click tombol, modal harus menampilkan:
- ✅ **Judul**: Nama produk (sesuai admin)
- ✅ **Gambar**: Otomatis map by type
- ✅ **Harga**: Dari database
- ✅ **Stok**: Dari database
- ✅ **Deskripsi**: Dari database
- ✅ **Tipe Produk**: Label lengkap
- ✅ **Button WhatsApp**: Dengan pesan otomatis

---

## 📊 Contoh Data Produk (Default)

| Nama | Tipe | Harga | Stok | Gambar |
|------|------|-------|------|--------|
| File Undangan Fotocopy | file-undangan | Rp 50.000 | 25 | undangan-fc.png |
| Undangan Digital | undangan-digital | Rp 75.000 | 18 | undangan_digital.png |
| Desain Banner | desain-banner | Rp 100.000 | 12 | desain_baner.png |
| File Desain Web & Hostingan | web-hosting | Rp 500.000 | 5 | web_hosting.png |

---

## 🛠️ Debug Console

Buka **Browser Console** (F12 atau Ctrl+Shift+I) untuk melihat:

```javascript
// Saat click produk, akan muncul log:
Opening modal for product: {id: 1, nama: "File Undangan Fotocopy", ...}
Modal opened successfully for: File Undangan Fotocopy
```

### Troubleshooting Console:
- **"Invalid product data"** → JSON encoding error di onclick
- **"Modal element not found"** → HTML modal tidak ada atau id salah
- **"Error opening modal"** → Field modal tidak match

---

## 📱 Data Fields yang Ditampilkan

Modal secara otomatis mengekstrak & menampilkan:

```javascript
// Data dari database
product.id              // Unique ID
product.nama            // Nama produk (judul modal)
product.deskripsi       // Isi deskripsi
product.harga           // Harga produk
product.stok            // Stok tersedia
product.type            // Tipe produk (untuk map gambar)
product.gambar          // Path gambar (optional)
product.status          // Status (aktif/deleted)
product.created_at      // Waktu dibuat
product.updated_at      // Waktu update terakhir
```

---

## ✨ Image Mapping (Otomatis)

Modal otomatis pilih gambar berdasarkan `product.type`:

```javascript
'file-undangan'      → 'undangan-fc.png'
'undangan-digital'   → 'undangan_digital.png'
'desain-banner'      → 'desain_baner.png'
'web-hosting'        → 'web_hosting.png'
```

**Pastikan file gambar ada di**: `assets/images/`

---

## 🔄 Sinkronisasi Admin ↔ Frontend

### Ketika Admin Update Produk:
1. Admin edit/tambah di `http://localhost/duanafis/admin/dashboard.php`
2. Data simpan ke database
3. **Refresh homepage** → Data otomatis updated
4. Click produk → Modal menampilkan data terbaru

**Sinkronisasi Real-time** (tidak perlu restart server)

---

## 📞 WhatsApp Message Template

Saat user click "Order via WhatsApp", pesan otomatis dikirim:

```
Saya tertarik dengan produk:

*File Undangan Fotocopy*
Harga: Rp 50.000
Stok: 25 unit

Berapa detail selengkapnya?
```

---

## 🐛 Possible Issues & Solutions

| Issue | Cause | Solution |
|-------|-------|----------|
| Modal tidak muncul | `productModal` element not found | Verify id="productModal" ada di index.php |
| Data tidak tampil | JSON encoding error | Check console (F12) untuk error message |
| Gambar error | File tidak ada di assets/images | Upload gambar yang sesuai tipe produk |
| WhatsApp link tidak work | Nomor HP belum di set | Update href di orderBtn dengan nomor |
| Stok menampilkan "undefined" | product.stok null | Pastikan stok diisi saat tambah produk |

---

## 🚀 Testing Checklist

- [ ] Buka `http://localhost/duanafis/test-modal.php` → Lihat JSON data
- [ ] Buka homepage, scroll ke Produk section
- [ ] Click tombol panah pada produk pertama
- [ ] Verify nama, harga, stok, deskripsi tampil dengan benar
- [ ] Click produk kedua → Modal update dengan data berbeda
- [ ] Click "Order via WhatsApp" → Buka WhatsApp chat
- [ ] Buka admin, tambah produk baru
- [ ] Refresh homepage → Produk baru muncul
- [ ] Click produk baru → Modal tampil dengan data yang benar
- [ ] Close modal (click X / outside) → Modal hilang

---

## 📝 File Terlibat

- `index.php` → Button dengan `json_encode($item)`
- `includes/db.php` → `getAllProducts()` dari database
- `assets/js/script.js` → `openProductModal()` function
- `assets/css/custom.css` → Modal styling
- `test-modal.php` → Debug page

---

**Created**: 2026-02-15  
**Status**: Full Integration ✅  
**Last Updated**: Real-time from Database
