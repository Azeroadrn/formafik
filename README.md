# FormaFIK 

**FormaFIK** adalah aplikasi web berbasis Laravel untuk pusat informasi organisasi mahasiswa (**BEM FIK**, **Senat Mahasiswa FIK**, **HMIF**, **HMS1 SI**, dan **HMD3 SI**), pengelolaan keahlian organisasi, pengunduhan template berkas, serta pendaftaran mandiri mahasiswa Fakultas Ilmu Komputer UPN "Veteran" Jakarta.

**Mata Kuliah:** Pemrograman Web (`SDT124303` / 3 SKS) - S1 Sains Data FIK UPNVJ
**Dosen Pengampu:** Muhammad Panji Muslim, S.Pd., M.Kom

---

## 1. Fitur Utama & Teknologi yang Digunakan

- **Tech Stack:** Laravel (PHP 8.4), MySQL (`db_formafik`), Blade Template Engine, Custom CSS (`public/css/formafik.css`), dan Custom JavaScript (`public/js/formafik.js`).
- **Arsitektur Basis Data:**
  - `users` - Tabel pengguna mahasiswa FIK UPNVJ.
  - `ormawa` - Master data 5 organisasi mahasiswa FIK.
  - `pendaftaran`  Tabel utama transaksi pendaftaran (`1:N` terhadap `users` dan `ormawa`).
  - `keahlian` & `ormawa_keahlian` - Relasi *Many-to-Many* (`M:N`) untuk pengelolaan kompetensi yang dibutuhkan tiap ORMAWA (`attach` & `detach`).
- **Fungsionalitas Inti:** Autentikasi & proteksi *middleware* `auth`, katalog & detail dinamis ORMAWA, unduh template berkas, CRUD penuh pendaftaran dengan validasi *server-side* & unggah gambar (maks. 2 MB), optimasi kueri menggunakan `with()` dan `paginate()`, serta ringkasan statistik menggunakan agregat Eloquent (`count`, `avg`, `min`, `max`).

---

## 2. Instalasi ke Lokal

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

   Buat database kosong bernama `db_formafik` di MySQL/phpMyAdmin, lalu sesuaikan konfigurasi berikut di dalam berkas `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_formafik
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   *(Opsional — hanya jika ingin menguji fitur Login Google UPNVJ, tambahkan juga konfigurasi berikut di `.env`; login email & password standar tetap berjalan tanpa konfigurasi ini):*
   ```env
   GOOGLE_CLIENT_ID=your-google-client-id
   GOOGLE_CLIENT_SECRET=your-google-client-secret
   GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
   ADMIN_EMAILS=emailmu@mahasiswa.upnvj.ac.id
   ```

4. **Migrasi & Seeding Database (Idempoten - 67 Mahasiswa Pendaftar / 72 Baris Pendaftaran)**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Aktifkan Storage Link & Jalankan Server Lokal**
   ```bash
   php artisan storage:link
   php artisan serve
   ```
   Buka aplikasi melalui peramban di alamat **`http://127.0.0.1:8000`**.

   **Akun Uji Coba (Seeder):**
   - **Admin** *(kelola keahlian ORMAWA & `/ringkasan`)*: `admin@upnvj.ac.id` | Kata Sandi: `password`
   - **Mahasiswa Demo** *(mulai kosong/0 lamaran untuk demo daftar dari awal, `/riwayat`, revisi & pembatalan)*: `2510514033@mahasiswa.upnvj.ac.id` | Kata Sandi: `password`
   - *(67 akun mahasiswa lain pada seeder telah terisi data pendaftaran contoh — termasuk 5 rekan proyek dengan masing-masing 2 ORMAWA — dengan `password = null` untuk Login Google UPNVJ.)*

---

## 3. Pembagian Tugas & Branch Anggota Kelompok

| No | Nama Lengkap | NIM | Nama Branch | Bagian yang Dikerjakan |
| :--- | :--- | :--- | :--- | :--- |
| 1 *(Ketua)* | Daffa Nadhif Javier | `2510514030` | `fitur/daffa-riwayatrevisi` | Halaman Edit *Pre-filled*, `Rule::unique()->ignore()` & Ganti Berkas |
| 2 | Daffa Adriansyah | `2510514033` | `fitur/adrian-beranda` | Setup Repo, Migration, Model, Seeder, Master Layout Blade & Katalog |
| 3 | Anjaanie Mafaaza Sahilah | `2510514023` | `fitur/anjaanie-profilunduh` | Detail ORMAWA, Relasi M:N (`attach`/`detach`) & Download Template |
| 4 | Aina Wanda Rahmaliya | `2510514004` | `fitur/aina-pendaftaran` | Form Pendaftaran, Validasi *Server-Side* & Upload Gambar |
| 5 | Arkaan Syukur | `2510514026` | `fitur/arkaan-pembatalan` | Hapus Data (`DELETE` + `confirm()`) & Ringkasan Statistik Agregat |
| 6 | Joannes De Britto L | `2510514024` | `fitur/joan-login` | Login, Register, Logout, *Remember Me* & Proteksi *Middleware* `auth` |

---

## 4. Panduan Alur Kerja untuk Kontributor 

Seluruh anggota tim wajib mengikuti aturan kolaborasi berikut agar pengerjaan kode berjalan rapi, terhindar dari konflik besar, dan *branch* `main` selalu dalam keadaan stabil.

### A. Aturan Dasar Kolaborasi
- **Dilarang Push Langsung ke `main`:** Setelah menerima undangan kolaborator (*Accept Invitation*), seluruh perubahan wajib dikerjakan pada *branch* fitur masing-masing dan digabungkan ke `main` melalui **Pull Request (PR)** setelah ditinjau anggota lain.
- **Sinkronisasi Sebelum Bekerja:** Selalu jalankan `git pull origin main` sebelum membuat *branch* baru agar berangkat dari versi kode terbaru.
- **Dilarang Menggunakan `git push --force`:** Perintah `--force` berisiko menimpa riwayat pekerjaan anggota lain. Jika *push* ditolak karena *remote* lebih maju, lakukan `git pull`, selesaikan konflik bila ada, lalu *push* kembali.
- **Keamanan `.env`:** Jangan pernah melacak atau mengunggah berkas `.env` ke repositori. Pastikan hanya `.env.example` yang tersimpan di Git.

### B. Alur Git & GitHub

```text
                KOMPUTER LOKAL                                      GITHUB / REMOTE 
============================================            ======================================

[Working Directory]  (edit file di editor)
         |
         |  git add <file>
         v
[Staging Area]       (daftar perubahan dipilih)
         |
         |  git commit -m "..."
         v
[Repository Lokal]   (riwayat permanen di laptop)
         |
         |  1. git switch main && git pull origin main
         |  2. git switch -c fitur/nama-namafitur
         |  3-4. kerja & commit kecil-kecil
         |
         |  5. git push -u origin fitur/nama-namafitur
         +------------------------------------------->  [Remote Branch: fitur/nama-namafitur-]
                                                                        |
                                                                        |  6. Buka PR di web GitHub
                                                                        v
                                                           [Pull Request -> main]
                                                           (Review & diskusi kode)
                                                                        |
                                                                        |  Merge PR (Lead Repo/Contributor)
                                                                        v
                                                           [Remote Branch: main]
                                                                        |
                                                                        |  git pull origin main
                                                                        +-----------------------> [Repository Lokal]
```

### C. Langkah Untuk Berkontribusi (Step-by-Step)
1. **Perbarui Branch Utama Lokal:**
   ```bash
   git switch main && git pull origin main
   ```
2. **Masuk ke Branch Fitur Masing-Masing (Sesuai Tabel Pembagian Tugas):**
   ```bash
   git switch -c fitur/nama-namafitur
   ```
3. **Kerjakan Fitur & Lakukan Commit Bertahap:**
   ```bash
   git status
   git add <file-yang-diubah>
   git commit -m "feat(<modul>): deskripsi singkat perubahan"
   ```
4. **Kirim Branch ke GitHub:**
   ```bash
   git push -u origin fitur/nama-namafitur
   ```
5. **Buka Pull Request (PR) & Review Silang:**
   - Buka tab **Pull requests** di https://github.com/Azeroadrn/formafik, lalu buat Pull Request dari `fitur/nama-namafitur` menuju `main`.
   - Minta minimal **1 anggota lain** meninjau (*Review & Approve*) kode sebelum melakukan **Merge pull request**.
     
6. **Sinkronisasi Ulang Lokal Setelah Merge:**
   ```bash
   git switch main && git pull origin main
   ```

### D. Konvensi Pesan Commit
Gunakan awalan standar berikut agar riwayat `git shortlog` mudah dibaca:
- `feat(<modul>):` penambahan fitur atau halaman baru (contoh: `feat(auth): tambah validasi login`)
- `fix(<modul>):` perbaikan *bug* atau galat validasi (contoh: `fix(upload): perbaiki batas ukuran file 2MB`)
- `style(<modul>):` penyesuaian tampilan CSS/Blade tanpa mengubah logika
- `docs:` pembaruan dokumentasi pada `README.md`
