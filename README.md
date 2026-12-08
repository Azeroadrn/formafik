# FormaFIK

**FormaFIK** adalah portal informasi organisasi mahasiswa dan pendaftaran seleksi terbuka di Fakultas Ilmu Komputer UPN "Veteran" Jakarta (**BEM FIK**, **Senat Mahasiswa FIK**, **HMIF**, **HMS1 SI**, dan **HMD3 SI**).

**Mata Kuliah:** Pemrograman Web (`SDT124303`) — S1 Sains Data FIK UPNVJ  
**Dosen Pengampu:** Muhammad Panji Muslim, S.Pd., M.Kom

---

## Tampilan Landing Page

![Tampilan Landing Page FormaFIK](docs/images/landing-page.png)

---

## Ringkasan Proyek

- **Tech Stack:** Laravel (PHP 8.4), MySQL (`db_formafik`), Blade Template Engine, Custom CSS (`public/css/formafik.css`), dan Vanilla JavaScript (`public/js/formafik.js`).
- **Basis Data (5 Tabel Utama):** `users`, `ormawa`, `pendaftaran` (`1:N` terhadap `users` & `ormawa`), `keahlian`, dan `ormawa_keahlian` (`M:N`).
- **Fitur Utama:**
  - **Mahasiswa:** Katalog & detail ORMAWA, unduh template berkas PDF, formulir pendaftaran + unggah berkas (PDF/JPG/PNG maks. 2 MB), serta halaman `/riwayat` untuk pantau status (*Berkas Terkirim*, *Perlu Revisi*, *Diterima*, *Ditolak*), revisi, dan pembatalan lamaran.
  - **Admin:** Edit detail ORMAWA & toggle status rekrutmen secara langsung, kelola keahlian (`attach`/`detach`), verifikasi berkas & ubah status + catatan di `/admin/pendaftaran`, serta rekapitulasi agregat Eloquent (`count`, `avg`, `min`, `max`) di `/ringkasan`.

---

## Panduan Instalasi (Lokal)

1. **Clone Repositori**
   ```bash
   git clone https://github.com/Azeroadrn/formafik.git
   cd formafik
   ```

2. **Instal Dependensi Composer**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment (`.env`)**
   Salin berkas `.env.example` menjadi `.env` dan buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Pengguna Windows PowerShell dapat menggunakan `Copy-Item .env.example .env`).*

   Buat database kosong bernama `db_formafik` di MySQL/phpMyAdmin, lalu sesuaikan konfigurasi berikut di dalam `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_formafik
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   *(Opsional — hanya jika ingin menguji Login Google UPNVJ; login email & password standar tetap berjalan tanpa konfigurasi ini):*
   ```env
   GOOGLE_CLIENT_ID=your-google-client-id
   GOOGLE_CLIENT_SECRET=your-google-client-secret
   GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
   ADMIN_EMAILS=emailmu@mahasiswa.upnvj.ac.id
   ```

4. **Migrasi & Seeding Database**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Aktifkan Storage Link & Jalankan Server**
   ```bash
   php artisan storage:link
   php artisan serve
   ```
   Buka aplikasi melalui peramban di **`http://127.0.0.1:8000`**.

### Akun Uji Coba (Seeder)

- **Admin:** `admin@upnvj.ac.id` | Kata Sandi: `password`
- **Mahasiswa Demo** *(0 lamaran awal untuk uji daftar dari nol)*: `2510514033@mahasiswa.upnvj.ac.id` | Kata Sandi: `password`
