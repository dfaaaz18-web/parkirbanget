## Aplikasi Parkir Berbasis Web (Laravel)

Proyek ini adalah aplikasi parkir dengan tiga level user: **Admin**, **Petugas**, dan **Owner**, dibangun menggunakan **Laravel (PHP)**, **MySQL**, dan **Bootstrap**.

### Fitur Utama

- **Autentikasi & RBAC**
  - Login & logout dengan session.
  - Middleware `role` untuk membatasi akses berdasarkan role (`admin`, `petugas`, `owner`).
  - Form setup admin pertama kali (`/setup-admin`) jika belum ada user role `admin`.

- **Admin**
  - CRUD user (tb_user).
  - CRUD area parkir (tb_area_parkir).
  - Kelola tarif parkir motor & mobil (tb_tarif).
  - CRUD kendaraan (tb_kendaraan).
  - Melihat log aktivitas (tb_log_aktivitas).

- **Petugas**
  - Transaksi parkir:
    - Kendaraan masuk: mencatat waktu masuk, area parkir, dan data kendaraan.
    - Kendaraan keluar: menghitung durasi otomatis dan biaya berdasarkan tarif per jam sesuai jenis kendaraan.
  - Melihat daftar transaksi.
  - Cetak struk parkir (siap di-print browser).

- **Owner**
  - Melihat rekap transaksi dan total pendapatan parkir berdasarkan rentang tanggal.

### Desain Database (Ringkas)

- `tb_user`: id_user, nama_lengkap, username, password (bcrypt), role (admin/petugas/owner), status_aktif.
- `tb_kendaraan`: id_kendaraan, jenis_kendaraan (motor/mobil), plat_kendaraan, warna, pemilik_kendaraan, id_user (opsional).
- `tb_tarif`: id_tarif, jenis_kendaraan (motor/mobil), tarif_per_jam.
- `tb_area_parkir`: id_area, nama_area, kapasitas, status (aktif/nonaktif).
- `tb_transaksi`: id_transaksi, id_kendaraan, waktu_masuk, waktu_keluar, durasi (jam), biaya_total, status (masuk/keluar), id_user (petugas), id_area.
- `tb_log_aktivitas`: id_log, id_user, aktivitas, waktu_aktivitas.

File SQL lengkap ada di `database/sql/parking_app.sql`. Migrations Laravel untuk semua tabel `tb_*` ada di folder `database/migrations`.

### Struktur Folder Penting

- `app/Models`
  - `User.php` (mapping ke `tb_user`)
  - `Kendaraan.php`
  - `Tarif.php`
  - `AreaParkir.php`
  - `Transaksi.php`
  - `LogAktivitas.php`
- `app/Http/Controllers`
  - `AuthController.php`
  - `DashboardController.php`
  - `UserController.php`
  - `TarifController.php`
  - `AreaParkirController.php`
  - `KendaraanController.php`
  - `TransaksiController.php`
  - `LaporanOwnerController.php`
  - `LogAktivitasController.php`
- `app/Http/Middleware/RoleMiddleware.php`
- `routes/web.php` – routing web + proteksi role.
- `resources/views`
  - `layouts/app.blade.php` – layout utama Bootstrap.
  - `auth/*` – login, setup admin pertama.
  - `dashboard/*` – dashboard untuk admin, petugas, owner.
  - `users/*`, `tarif/*`, `area/*`, `kendaraan/*`
  - `transaksi/*` – form masuk/keluar, daftar, detail, struk cetak.
  - `laporan/owner.blade.php`
  - `log/index.blade.php`

### Instalasi & Menjalankan di Localhost

1. **Clone / salin project ke folder web server**
   - Pastikan sudah menginstall:
     - PHP 8.2+ (sesuai requirement Laravel)
     - Composer
     - MySQL

2. **Install dependency Laravel**

   ```bash
   composer install
   ```

3. **Konfigurasi `.env`**

   - Duplikasi file `.env.example` menjadi `.env` (jika belum ada).
   - Atur koneksi database, misalnya:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pap
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   - Generate app key (jika belum):

   ```bash
   php artisan key:generate
   ```

4. **Buat database di MySQL**

   - Buat database sesuai `.env`, contoh: `pap`.
   - Jalankan migration Laravel:

   ```bash
   php artisan migrate
   ```

   - Opsional: jika ingin menggunakan SQL siap pakai, jalankan isi file `database/sql/parking_app.sql` di phpMyAdmin / MySQL client (pastikan nama database sama).

5. **Jalankan server development**

   ```bash
   php artisan serve
   ```

   - Akses di browser: `http://127.0.0.1:8000` atau `http://localhost:8000`.

6. **Membuat Admin Pertama**

   - Jika belum ada user role `admin`, kunjungi:
     - `http://localhost:8000/setup-admin`
   - Isi form **Nama Lengkap**, **Username**, **Password**, lalu simpan.
   - Setelah itu, login di `http://localhost:8000/login`.

### Penggunaan Aplikasi (Alur Singkat)

- **Admin**
  - Login sebagai admin.
  - Atur **Tarif Parkir** (menu Tarif Parkir).
  - Tambah **Area Parkir** (menu Area Parkir).
  - Tambah **User** baru (Petugas, Owner).
  - Lihat **Log Aktivitas** untuk memantau tindakan penting.

- **Petugas**
  - Login sebagai petugas.
  - Buka menu **Transaksi Parkir**:
    - `Transaksi Masuk`: input data kendaraan & pilih area → sistem menyimpan waktu masuk otomatis.
    - `Transaksi Keluar`: input plat kendaraan → sistem mencari transaksi aktif, menghitung durasi (selisih waktu) dalam jam (dibulatkan ke atas minimal 1 jam), mengambil tarif dari `tb_tarif`, dan menghitung `biaya_total = durasi * tarif_per_jam`.
  - Cetak **struk parkir** (halaman struk memiliki tombol `Print` yang memanggil `window.print()`).

- **Owner**
  - Login sebagai owner.
  - Buka menu **Laporan Pendapatan**:
    - Pilih tanggal mulai & tanggal selesai.
    - Lihat daftar transaksi keluar beserta durasi & biaya.
    - Lihat rekap total pendapatan pada rentang tersebut.

### Catatan Teknis

- Password user di-hash menggunakan fitur `hashed` dari Laravel (`casts` pada model `User`).
-,Validasi input dilakukan di setiap controller menggunakan `$request->validate(...)`.
- Middleware `role` didaftarkan di `bootstrap/app.php` dan digunakan di route group.
- Perhitungan durasi menggunakan **Carbon**:
  - Durasi dalam menit → dibagi 60 → dibulatkan ke atas (`ceil`) → minimal 1 jam.
- RBAC:
  - **Admin**: akses penuh menu master & log.
  - **Petugas**: hanya modul transaksi parkir.
  - **Owner**: hanya modul laporan pendapatan.

Dengan struktur ini, aplikasi sudah siap digunakan sebagai tugas **“Pengembangan Aplikasi Parkir”** dan mudah dipahami oleh pemula karena menggunakan pola MVC Laravel yang jelas, view Blade berbasis Bootstrap, dan pemisahan tanggung jawab per controller.

