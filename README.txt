SISTEM LOGISTIK DAN INVENTARIS GUDANG - CV SUMBER MAKMUR

PERSIAPAN
1. Pastikan XAMPP Apache dan MySQL berjalan.
2. Ekstrak folder logistik_gudang ke C:\xampp\htdocs\
3. Pastikan nama database di phpMyAdmin adalah logistik_gudang.
4. Pastikan 10 tabel sudah dibuat sesuai makalah: users, kategori, satuan, supplier, barang, barang_masuk, detail_barang_masuk, barang_keluar, detail_barang_keluar, pengiriman.
5. Periksa config/koneksi.php. Default XAMPP: host localhost, user root, password kosong.
6. Buka http://localhost/logistik_gudang/buat_akun_awal.php satu kali untuk membuat akun awal.
7. Setelah akun dibuat, HAPUS file buat_akun_awal.php demi keamanan.
8. Buka http://localhost/logistik_gudang

AKUN AWAL
Admin: username admin, password Admin123!
Staf Gudang: username gudang, password Gudang123!
Segera ubah password setelah login.

CATATAN PENTING
- Paket ini tidak membuat, menghapus, atau mengubah struktur database secara otomatis.
- Kode mengikuti struktur tabel dan kolom pada makalah. Pastikan tabel yang sudah ada memiliki kolom yang sama.
- Detail barang masuk/keluar pada formulir saat ini dicatat satu barang per transaksi. Ini mengikuti relasi header-detail yang dirancang di makalah.
- Stok dihitung dari total detail barang masuk dikurangi total detail barang keluar.
- Total stok dashboard merupakan penjumlahan kuantitas lintas satuan (kg, liter, dus), sehingga untuk analisis yang lebih tepat lihat stok per barang pada menu Stok Barang.
- Untuk hosting, ubah kredensial database di config/koneksi.php, aktifkan HTTPS, gunakan password database yang kuat, dan hapus file setup.
