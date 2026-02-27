## ERD Aplikasi Parkir

Entitas utama dan relasi (notasi sederhana):

- **tb_user**
  - `id_user` (PK)
  - `nama_lengkap`
  - `username`
  - `password`
  - `role` (enum: `admin`, `petugas`, `owner`)
  - `status_aktif` (TINYINT(1), 1 = aktif, 0 = nonaktif)

- **tb_kendaraan**
  - `id_kendaraan` (PK)
  - `jenis_kendaraan` (enum: `motor`, `mobil`)
  - `plat_kendaraan`
  - `warna`
  - `pemilik_kendaraan`
  - `id_user` (FK → tb_user.id_user, pemilik terdaftar)

- **tb_tarif**
  - `id_tarif` (PK)
  - `jenis_kendaraan` (enum: `motor`, `mobil`)
  - `tarif_per_jam` (DECIMAL)

- **tb_area_parkir**
  - `id_area` (PK)
  - `nama_area`
  - `kapasitas` (INT)
  - `status` (misal enum: `aktif`, `nonaktif`)

- **tb_transaksi**
  - `id_transaksi` (PK)
  - `id_kendaraan` (FK → tb_kendaraan.id_kendaraan)
  - `waktu_masuk` (DATETIME)
  - `waktu_keluar` (DATETIME, nullable saat kendaraan masih di dalam)
  - `durasi` (INT, jam)
  - `biaya_total` (DECIMAL)
  - `status` (enum: `masuk`, `keluar`)
  - `id_user` (FK → tb_user.id_user sebagai petugas)
  - `id_area` (FK → tb_area_parkir.id_area)

- **tb_log_aktivitas**
  - `id_log` (PK)
  - `id_user` (FK → tb_user.id_user)
  - `aktivitas`
  - `waktu_aktivitas` (DATETIME)

### Relasi Antar Tabel

- **tb_user ↔ tb_kendaraan**
  - Satu `user` dapat memiliki banyak `kendaraan`.
  - Relasi: `tb_user.id_user (1) ----< tb_kendaraan.id_user (N)`

- **tb_user ↔ tb_transaksi**
  - Satu `user` (role petugas) dapat membuat banyak `transaksi`.
  - Relasi: `tb_user.id_user (1) ----< tb_transaksi.id_user (N)`

- **tb_kendaraan ↔ tb_transaksi**
  - Satu `kendaraan` dapat mempunyai banyak riwayat `transaksi`.
  - Relasi: `tb_kendaraan.id_kendaraan (1) ----< tb_transaksi.id_kendaraan (N)`

- **tb_area_parkir ↔ tb_transaksi**
  - Satu `area_parkir` dapat memiliki banyak `transaksi`.
  - Relasi: `tb_area_parkir.id_area (1) ----< tb_transaksi.id_area (N)`

- **tb_user ↔ tb_log_aktivitas**
  - Satu `user` dapat memiliki banyak `log_aktivitas`.
  - Relasi: `tb_user.id_user (1) ----< tb_log_aktivitas.id_user (N)`

- **tb_tarif**
  - Tidak memiliki FK langsung, namun secara logis di-relasikan dengan `tb_kendaraan` dan `tb_transaksi` melalui `jenis_kendaraan`.
  - Saat menghitung biaya, aplikasi akan:
    - baca `tb_kendaraan.jenis_kendaraan`
    - ambil `tb_tarif.tarif_per_jam` untuk jenis tersebut
    - hitung durasi (jam dibulatkan ke atas)
    - `biaya_total = durasi_jam * tarif_per_jam`

### Ringkasan Normalisasi

- Setiap entitas utama (user, kendaraan, tarif, area, transaksi, log) disimpan pada tabel terpisah (3NF).
- Atribut berulang dipisahkan (contoh: tarif per jenis kendaraan ada di `tb_tarif`, bukan di `tb_transaksi`).
- Semua relasi antar entitas menggunakan **primary key** dan **foreign key** yang eksplisit.

