# SISWAQU — Sistem Informasi Akademik Sekolah (Laravel)

**SISWAQU** adalah aplikasi web pengelolaan data akademik sekolah berbasis arsitektur MVC **Laravel 12**, **Bootstrap 5**, dan **Dompdf** sesuai dokumen *Product Requirements Document (PRD) SISWAQU v1.0*.

---

## Fitur Utama & Pembagian Hak Akses

| Modul | Admin | Guru | Siswa |
| --- | --- | --- | --- |
| **Dashboard Akademik** | Ringkasan lengkap sekolah & nilai terbaru | Ringkasan sekolah & mapel yang diampu | Profil singkat & daftar nilai sendiri |
| **Data Pengguna (`users`)** | CRUD akun & role (Admin/Guru/Siswa) | - | - |
| **Data Kelas (`kelas`)** | CRUD kelas & jumlah siswa | Lihat daftar kelas & siswa | - |
| **Data Guru (`guru`)** | CRUD guru & relasi akun | Lihat data diri guru & mapel diampu | - |
| **Data Mata Pelajaran (`mapel`)** | CRUD mapel & penentuan guru pengampu | Lihat daftar mapel & detail mapel diampu | - |
| **Data Siswa (`siswa`)** | CRUD siswa & penempatan kelas | Lihat daftar siswa & kelas | Lihat data diri sendiri |
| **Manajemen Nilai (`nilai`)** | CRUD seluruh nilai (0–100) | Input/ubah/hapus nilai **khusus mapel yang diampu** | Lihat nilai milik sendiri |
| **Laporan PDF (`laporan`)** | Unduh 4 laporan PDF (FR-030 s.d. FR-033) | Unduh PDF rekap nilai mapel yang diampu | Unduh PDF rekap nilai sendiri |

---

## Rancangan Database (6 Tabel Utama Berelasi)

1. `users` — Akun autentikasi & role (`admin`, `guru`, `siswa`), `email` unik.
2. `kelas` — Data kelas (`nama_kelas`, `tahun_ajaran`).
3. `guru` — Data guru (`user_id` FK 1:1, `nip` unik, `nama`, `jenis_kelamin`, `telepon`).
4. `siswa` — Data siswa (`user_id` FK 1:1, `kelas_id` FK N:1, `nis` unik, `nama`, `jenis_kelamin`, `tanggal_lahir`, `alamat`).
5. `mapel` — Data mata pelajaran (`guru_id` FK N:1, `kode_mapel` unik, `nama_mapel`).
6. `nilai` — Nilai siswa per mata pelajaran (`siswa_id` FK, `mapel_id` FK, `nilai` 0–100, *composite unique* `(siswa_id, mapel_id)`).

Aturan integritas data:
- Kelas yang masih memiliki siswa **tidak dapat dihapus** sebelum siswanya dipindahkan.
- Guru yang masih mengampu mata pelajaran **tidak dapat dihapus** sebelum guru pengampunya diganti.
- Menghapus siswa atau mata pelajaran akan menghapus data nilai terkait (*cascade delete* dengan konfirmasi).

---

## Akun Demo (Seeder & `database.sql`)

Seluruh akun demo menggunakan password: **`password`**

| Role | Email | Keterangan |
| --- | --- | --- |
| **Admin** | `admin@siswaqu.sch.id` | Administrator Sistem |
| **Guru** | `budi.santoso@siswaqu.sch.id` | Mengampu Matematika Wajib (`MTK-10`) & Fisika Dasar (`FIS-10`) |
| **Guru** | `siti.aminah@siswaqu.sch.id` | Mengampu Bahasa Indonesia (`BIN-10`) & Bahasa Inggris (`BIG-10`) |
| **Guru** | `ahmad.fauzi@siswaqu.sch.id` | Mengampu Informatika & Pemrograman (`INF-10`) |
| **Siswa** | `andi.pratama@siswaqu.sch.id` | Siswa Kelas `X IPA 1` (`NIS: 20261001`) |
| **Siswa** | `dewi.lestari@siswaqu.sch.id` | Siswa Kelas `X IPA 1` (`NIS: 20261002`) |

---

## Petunjuk Instalasi & Menjalankan Aplikasi

### Opsi A: Menggunakan MySQL (XAMPP / MySQL Server — Rekomendasi PRD)

1. Masuk ke direktori proyek:
   ```bash
   cd siswaqu
   composer install
   ```
2. Buat database MySQL bernama `siswaqu` (atau impor langsung berkas [`database/database.sql`](database/database.sql) melalui phpMyAdmin / MySQL CLI).
3. Sesuaikan konfigurasi database pada berkas `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=siswaqu
   DB_USERNAME=root
   DB_PASSWORD=password_mysql_anda
   ```
4. Jalankan migrasi dan seeder (jika belum mengimpor `database.sql`):
   ```bash
   php artisan migrate:fresh --seed
   ```
5. Jalankan server lokal Laravel:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

### Opsi B: Mode Cepat Lokal (SQLite Terkonfigurasi Siap Pakai)

Database lokal `database/database.sqlite` sudah dimigrasi dan diisi data awal (*seeded*). Anda dapat langsung menjalankan:
```bash
cd siswaqu
php artisan serve
```

---

## Pengujian Otomatis (Unit, Feature, UAT & Security Testing)

Untuk menjalankan seluruh skenario pengujian sesuai Bab 12 PRD:
```bash
cd siswaqu
php artisan test
```
