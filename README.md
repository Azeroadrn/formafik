# FormaFIK

**FormaFIK** adalah portal informasi organisasi mahasiswa dan pendaftaran seleksi terbuka di Fakultas Ilmu Komputer UPN "Veteran" Jakarta (**BEM FIK**, **Senat Mahasiswa FIK**, **HMIF**, **HMS1 SI**, dan **HMD3 SI**).

**Mata Kuliah:** Pemrograman Web (`SDT124303`) S1 Sains Data FIK UPNVJ  
**Dosen Pengampu:** Muhammad Panji Muslim, S.Pd., M.Kom

---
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

3. **Buat Database & Konfigurasi Environment (`.env`)**
   - Buat database kosong bernama **`db_formafik`** di MySQL / phpMyAdmin.
   - Salin `.env.example` menjadi `.env` lalu buat *application key*:
     ```bash
     cp .env.example .env
     php artisan key:generate
     ```
     
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=db_formafik
     DB_USERNAME=root
     DB_PASSWORD=
     ```
     
     ```env
     GOOGLE_CLIENT_ID=705434332372-itum2lgnbc18a67isguetfddb1m18j66.apps.googleusercontent.com
     GOOGLE_CLIENT_SECRET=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
     GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
     ADMIN_EMAILS=emailmu@mahasiswa.upnvj.ac.id
         ```

4. **Aktifkan Storage Link**
   ```bash
   php artisan storage:link
   ```
   *(Menghubungkan `public/storage` ke `storage/app/public` agar template PDF dan berkas pendaftar dapat diunduh serta ditampilkan).*

5. **Migrasi & Seeding Database**
   ```bash
   php artisan migrate:fresh --seed
   ```
   Perintah ini membuat 5 tabel utama (`users`, `ormawa`, `pendaftaran`, `keahlian`, `ormawa_keahlian`) beserta data awal **67 mahasiswa pendaftar** (**72 baris pendaftaran**).

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui peramban di **`http://127.0.0.1:8000`**.

### Akun Demonstrasi (Admin & Mahasiswa)

- **Admin** *(kelola detail ORMAWA, keahlian M:N, `/admin/pendaftaran`, & `/ringkasan`)*:
  - Email: `admin@upnvj.ac.id`
  - Kata Sandi: `password`
- **Mahasiswa Demo** *(0 lamaran awal untuk uji alur daftar dari nol, `/riwayat`, revisi, & pembatalan)*:
  - Email: `2510514033@mahasiswa.upnvj.ac.id`
  - Kata Sandi: `password`

  ## Kontribusi Anggota

| No | Nama Lengkap | NIM | Pembagian Fitur | Bagian yang Dikerjakan |
| :--- | :--- | :--- | :--- | :--- |
| 1 *(Ketua)* | Daffa Nadhif Javier | `2510514030` | `fitur/daffa-riwayatrevisi` | Halaman `/riwayat` (Tabel Lamaran Saya, Paginasi `paginate(10)`, Tampil Catatan Admin, & Form Revisi *Pre-filled* dengan Ganti Berkas PDF/JPG/PNG maks. 2 MB) |
| 2 | Daffa Adriansyah | `2510514033` | `fitur/adrian-beranda` | Setup Repo, Migrasi 5 Tabel + Status/Catatan Admin, Seeder 67 Pendaftar (72 Data), Layout UI & *Design System*, Katalog & Filter Kategori.
| 3 | Anjaanie Mafaaza Sahilah | `2510514023` | `fitur/anjaanie-profilunduh` | Detail ORMAWA, Relasi M:N (`attach`/`detach` Keahlian khusus Admin), & Unduh 5 Template Berkas PDF Resmi |
| 4 | Aina Wanda Rahmaliya | `2510514004` | `fitur/aina-pendaftaran` | Form Pendaftaran, Validasi *Server-Side* (`Rule::unique` anti-duplikat), Upload Berkas (PDF/JPG/PNG maks. 2 MB), serta Halaman Admin Data Pendaftar (`/admin/pendaftaran`, Filter/Cari NIM, Ubah 4 Status & Catatan Admin) |
| 5 | Arkaan Syukur | `2510514026` | `fitur/arkaan-pembatalan` | Pembatalan / Hapus Data (`DELETE` + `confirm()` & Hapus File Storage), serta Halaman `/ringkasan` Agregat Eloquent (`count`, `avg`, `min`, `max`, `withCount/Avg/Min/Max`) |
| 6 | Joannes De Britto L | `2510514024` | `fitur/joan-login` | Login Email/Password Lokal & Google OAuth, Logout, *Remember Me*, Helper Role `isAdmin()`, & Proteksi `middleware('auth')` |

  
