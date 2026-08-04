# Manajemen Pelanggan

Aplikasi web manajemen pelanggan, transaksi, dan produk berbasis PHP + MySQL.

## ✨ Fitur
- Login dengan sesi (session-based authentication)
- Manajemen data pelanggan (tier reguler/premium/VIP + sistem poin)
- Manajemen transaksi (multi-item, diskon, PPN, metode bayar)
- Manajemen produk & stok
- Laporan bulanan
- Dashboard dengan grafik omzet 7 hari terakhir

## 📱 Update Terbaru — Mobile Responsive
Versi terbaru (`manajemen_pelanggan_mobile`) menambahkan tampilan responsif penuh:
- Sidebar berubah jadi menu hamburger di layar HP
- Tabel otomatis berubah jadi tampilan kartu di mobile
- Grafik dashboard diperbaiki agar selalu menampilkan 7 hari penuh
- Copyright ditambahkan di halaman login

## 🛠️ Teknologi
- PHP (native, tanpa framework)
- MySQL
- Vanilla JavaScript + Fetch API

## 🚀 Instalasi
1. Import `database.sql` ke MySQL
2. Sesuaikan koneksi database di `includes/config.php`
3. Jalankan di server PHP (XAMPP/Laragon/dll)
4. Akses `login.php` — demo login: `admin` / `admin123`
