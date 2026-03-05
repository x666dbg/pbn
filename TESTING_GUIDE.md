# 🌐 Laravel Multi-Tenant News Themes - Testing Guide

## 📋 Daftar Isi
- [Cara Testing dengan Localhost](#cara-testing-dengan-localhost)
- [Nama Website & Port](#nama-website--port)
- [Cara Jalankan Server](#cara-jalankan-server)
- [Cara Ganti Tema](#cara-ganti-tema)

---

## 🚀 Cara Testing dengan Localhost

Sekarang kamu bisa test semua tema dengan **localhost + port berbeda** tanpa setting hosts file!

### 📱 Nama Website & Port

| Nama Website | Port | URL Testing | Tema |
|--------------|------|-------------|------|
| **Portal Utama** | 8001 | `localhost:8001` | Professional News (CNN style) |
| **Sport Mania** | 8002 | `localhost:8002` | Sports News (Dark + Neon) |
| **Tech Daily** | 8003 | `localhost:8003` | Tech News (Futuristic) |
| **Lifestyle Buzz** | 8004 | `localhost:8004` | Lifestyle (Pinterest style) |
| **Politics Paper** | 8005 | `localhost:8005` | Political News (Newspaper style) |

---

## 🔧 Cara Jalankan Server

### **Opsi 1: Jalankan Semua Port Sekaligus (Recommended)**

Buka 5 terminal terpisah dan jalankan perintah ini di masing-masing terminal:

```bash
# Terminal 1 - Portal Utama
php artisan serve --port=8001

# Terminal 2 - Sport Mania  
php artisan serve --port=8002

# Terminal 3 - Tech Daily
php artisan serve --port=8003

# Terminal 4 - Lifestyle Buzz
php artisan serve --port=8004

# Terminal 5 - Politics Paper
php artisan serve --port=8005
```

### **Opsi 2: Jalankan Satu-satu**

Kalau ingin test satu tema dulu:
```bash
# Contoh: test Portal Utama
php artisan serve --port=8001
```

---

## 🎨 Cara Ganti Tema

Tema otomatis berubah sesuai port yang kamu akses:

- **Buka `localhost:8001`** → Portal Utama (Professional)
- **Buka `localhost:8002`** → Sport Mania (Dark + Neon)
- **Buka `localhost:8003`** → Tech Daily (Futuristic)
- **Buka `localhost:8004`** → Lifestyle Buzz (Pinterest)
- **Buka `localhost:8005`** → Politics Paper (Newspaper)

---

## 📖 Preview Tema

### Portal Utama (localhost:8001)
- ✨ Warna: Biru & Putih
- 📰 Layout: Featured post + 3 kolom grid
- 🎯 Vibe: Professional & Trustworthy

### Sport Mania (localhost:8002)  
- ⚫ Warna: Background hitam + aksen neon hijau/merah
- 🏃 Layout: Card besar dengan gambar prominent
- 🔥 Vibe: High energy & Dynamic

### Tech Daily (localhost:8003)
- 🌌 Warna: Abu-abu gelap + gradien ungu/cyan
- 💻 Layout: Single column feed (HackerNews style)
- 🤖 Vibe: Futuristic & Minimalist

### Lifestyle Buzz (localhost:8004)
- 💗 Warna: Pink pastel background
- 📌 Layout: Pinterest-style masonry grid
- ✨ Vibe: Trendy & Pop magazine

### Politics Paper (localhost:8005)
- ⚪ Warna: Hitam putih (monokrom)
- 📰 Layout: Newspaper style dengan border tegas
- 🏛️ Vibe: Classic & Serious

---

## 🔑 Admin Panel

Semua tema bisa diakses admin panelnya:
- **URL**: `localhost:8001/admin` (atau port berapapun + /admin)
- **Login**: admin@example.com / password

---

## 💡 Tips Testing

1. **Test satu per satu** dulu kalau masih bingung
2. **Buka beberapa browser tab** untuk bandingkan tema
3. **Admin panel** bisa diakses dari port mana pun
4. **Database sudah terisi** 10 artikel per tema

---

## 🆘 Troubleshooting

### "Service Unavailable"
- Pastikan server sudah jalan: `php artisan serve --port=8001`
- Cek port tidak dipakai aplikasi lain

### "404 Not Found"
- Pastikan akses port yang benar
- Database sudah di-seed: `php artisan migrate:fresh --seed`

### Port Conflict
- Ganti port: `php artisan serve --port=8006`
- Update di config/testing.php juga

---

**Happy Testing!** 🎉

Silakan buka `localhost:8001` untuk mulai test Portal Utama!