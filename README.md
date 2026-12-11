# SIMBA-MIPA

<p align="center">
  <img src="public/images/logo.png" alt="Logo SIMBA-MIPA" width="180">
</p>

<p align="center">
  <strong>Sistem Informasi Pengelolaan Beasiswa Terpadu FMIPA Universitas Lampung</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Vite-8-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite">
</p>

---

**SIMBA-MIPA** adalah aplikasi web untuk mengelola siklus beasiswa mahasiswa Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA) Universitas Lampung. Sistem ini menghubungkan mahasiswa, Dosen Pembimbing Akademik (PA), dan Subbag Kemahasiswaan & Alumni dalam satu alur kerja yang terintegrasi.

Selain pendaftaran beasiswa, SIMBA-MIPA juga mendukung pemantauan akademik awardee melalui **Early Warning System (EWS)**, pengelolaan KHS, pengumuman, serta pelacakan alumni melalui tracer study.

## Fitur Utama

| Modul | Deskripsi |
| --- | --- |
| **Katalog Beasiswa** | Menampilkan program beasiswa aktif, penyedia, kuota, batas waktu, dan persyaratan IPK minimum. |
| **Pendaftaran Berjenjang** | Mahasiswa mengunggah berkas, kemudian pengajuan diperiksa oleh Dosen PA dan diverifikasi akhir oleh Admin Fakultas. |
| **Verifikasi Dua Tingkat** | Dosen PA memeriksa rekomendasi; Admin memvalidasi surat rekomendasi serta bukti LoA/SK untuk penetapan awardee. |
| **Monitoring EWS** | Menilai IPS/IPK tiap semester dan memberi status `Aman`, `Warning`, atau `Kritis` kepada awardee. |
| **Pengelolaan KHS** | Mahasiswa mengunggah KHS, sedangkan Dosen PA dapat memverifikasi laporan dan memberi catatan evaluasi. |
| **Dashboard Per Peran** | Tampilan khusus untuk Admin, Dosen PA, dan Mahasiswa sesuai hak akses masing-masing. |
| **Tracer Study Alumni** | Mengumpulkan status pekerjaan atau studi lanjut alumni awardee serta menyediakan direktori publik yang dapat dibagikan. |
| **Pengumuman** | Admin dapat membuat pengumuman untuk publik, mahasiswa, dosen, atau seluruh pengguna. |
| **REST API Publik** | Menyediakan data katalog beasiswa dan statistik awardee untuk integrasi atau konsumsi pihak lain. |

## Alur Pengajuan Beasiswa

```text
Mahasiswa memilih beasiswa
        ↓
Mengunggah berkas persyaratan
        ↓
Dosen PA memeriksa & memberi rekomendasi
        ↓
Admin memvalidasi rekomendasi / bukti LoA-SK
        ↓
Status menjadi Awardee
        ↓
Monitoring KHS & EWS setiap semester
```

## Peran Pengguna

### Mahasiswa

- Melihat katalog dan detail beasiswa.
- Mengajukan beasiswa serta memperbarui berkas.
- Memantau status verifikasi dan hasil pengajuan.
- Mengunggah KHS semester.
- Mengisi tracer study setelah lulus.
- Mengelola profil dan akun.

### Dosen Pembimbing Akademik

- Memeriksa pengajuan mahasiswa bimbingan.
- Memberi persetujuan atau penolakan rekomendasi.
- Memverifikasi laporan KHS.
- Memantau status EWS dan memberi catatan akademik.
- Melihat daftar mahasiswa bimbingan beserta status beasiswa.

### Administrator FMIPA

- Mengelola data beasiswa dan pengguna.
- Melakukan verifikasi akhir serta penetapan awardee.
- Mengelola pengumuman.
- Memantau statistik penerima beasiswa dan EWS lintas jurusan.
- Mengekspor rekap tracer study.

## Teknologi

- **Backend:** Laravel 13, PHP 8.3+
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Build Tool:** Vite
- **Database:** SQLite / MySQL / PostgreSQL
- **Testing:** Pest & Laravel Testing
- **Autentikasi:** Laravel Breeze

## Persyaratan

- PHP `>= 8.3`
- Composer
- Node.js & npm
- Ekstensi PHP yang diperlukan Laravel
- Database SQLite, MySQL, atau PostgreSQL

## Instalasi Lokal

> Contoh berikut menggunakan PowerShell di Windows. Sesuaikan path dan koneksi database dengan lingkungan Anda.

1. Clone repository dan masuk ke folder proyek.

```powershell
git clone https://github.com/arifsuaminyazeta/simba-mipa.git
cd simba-mipa
```

2. Instal dependency backend dan frontend.

```powershell
composer install
npm install
```

3. Buat file `.env`.

```powershell
New-Item -ItemType File -Path .env -Force
```

Isi konfigurasi minimal pada `.env`:

```dotenv
APP_NAME="SIMBA-MIPA"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite
DB_DATABASE=D:\laragon\www\simba-mipa\database\database.sqlite
```

Generate application key setelah konfigurasi `.env` selesai:

```powershell
php artisan key:generate
```

Untuk SQLite, buat file database terlebih dahulu:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

4. Jalankan migrasi dan data contoh.

```powershell
php artisan migrate --seed
```

5. Build aset frontend dan jalankan server.

```powershell
npm run build
php artisan serve
```

Akses aplikasi melalui `http://127.0.0.1:8000`.

## Akun Demo

Data contoh tersedia melalui `DatabaseSeeder`. Gunakan akun berikut untuk mengeksplorasi tiap peran:

| Peran | Email | Password |
| --- | --- | --- |
| Administrator | `admin.simbamipa@gmail.com` | `Admin12345` |
| Dosen PA | `dosen1@simba.test` | `password` |
| Mahasiswa | `surya@simba.test` | `password` |

> Akun demo hanya untuk pengembangan dan pengujian. Jangan gunakan kredensial ini pada lingkungan produksi.

## REST API

Endpoint publik yang tersedia:

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| `GET` | `/api/scholarships` | Mengambil daftar beasiswa. |
| `GET` | `/api/awardees/statistics` | Mengambil statistik awardee aktif dan alumni per jurusan. |

Contoh:

```powershell
curl http://127.0.0.1:8000/api/scholarships
curl http://127.0.0.1:8000/api/awardees/statistics
```

## Struktur Direktori

```text
app/              Logika aplikasi, controller, model, dan middleware
database/         Migrasi dan seeder data contoh
public/           Aset publik dan logo aplikasi
resources/views/  Tampilan Blade untuk seluruh modul
routes/           Route web dan REST API
tests/            Pengujian aplikasi
```

## Pengujian

Jalankan seluruh pengujian dengan:

```powershell
php artisan test
```

Untuk memeriksa gaya kode PHP dengan Laravel Pint:

```powershell
vendor/bin/pint
```

## Kontribusi

1. Fork repository ini.
2. Buat branch fitur baru (`git checkout -b fitur/nama-fitur`).
3. Commit perubahan dengan pesan yang jelas.
4. Push branch dan buka Pull Request.

Pastikan perubahan telah diuji sebelum mengirimkan Pull Request.

---

<p align="center">
  Dikembangkan untuk mendukung pengelolaan beasiswa yang lebih transparan, terstruktur, dan terintegrasi di FMIPA Universitas Lampung.
</p>
