<?php

namespace Database\Seeders;

use App\Models\Keahlian;
use App\Models\Ormawa;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $passwordHash = Hash::make('password');

        // 1. Seed 5 ORMAWA Asli FIK UPNVJ
        $ormawaData = [
            [
                'kategori' => 'BEM',
                'nama_ormawa' => 'BEM FIK UPNVJ',
                'deskripsi' => 'BEM FIK UPNVJ merupakan lembaga eksekutif mahasiswa tertinggi di lingkungan Fakultas Ilmu Komputer UPN Veteran Jakarta.',
                'visi_misi' => "Visi: Mewujudkan BEM FIK UPNVJ yang adaptif, inklusif, kolaboratif, dan progresif.\nMisi: Inklusif, Advokasi, Kolaborasi, Adaptif, Progresif.",
                'proker' => 'FIKFAIR, CSS, KARIKATUR, CGR, NEXUS, PKKMB-F',
                'persyaratan' => 'Mahasiswa aktif FIK UPNVJ angkatan 2024-2026, lulus PKKMB & MABIM/LOGIC, minimal IPK 3.00.',
                'divisi_tersedia' => 'Eselon, Kasvo, Kominfo, Sosmas, Ekraf, Pempresma, PSDM',
                'kuota' => 60,
                'tanggal_tutup' => '2026-12-20',
                'is_aktif' => true,
                'poster_ormawa' => 'posters/bem_fik.jpg',
                'file_template' => 'templates/template_berkas_oprec_bemfik.pdf',
                'narahubung' => '+62 895-6029-07647 (Darius)',
                'status_rekrutmen' => 'Buka',
            ],
            [
                'kategori' => 'SENAT',
                'nama_ormawa' => 'Senat Mahasiswa FIK UPNVJ',
                'deskripsi' => 'Senat Mahasiswa (SEMA) FIK UPNVJ adalah lembaga legislatif di tingkat fakultas yang merancang produk hukum kemahasiswaan dan mengawasi kinerja BEM FIK.',
                'visi_misi' => "Visi: Menjadikan Senat sebagai wadah legislatif mahasiswa yang bersatu, proaktif, dan berintegritas tinggi.\nMisi: Sentralisasi Aspirasi, Kapabilitas Legislatif, Sinergi Kolektif, Integritas dan Transparansi.",
                'proker' => 'Sidang Umum, Serap Aspirasi, Sekolah Legislatif, Audit Kinerja BEM',
                'persyaratan' => 'Mahasiswa aktif FIK UPNVJ angkatan 2024 atau 2025, melampirkan CV, KRS, dan Esai Legislasi.',
                'divisi_tersedia' => 'Eselon, Komisi I, Komisi II, Komisi III, BKPI, Kominfo',
                'kuota' => 35,
                'tanggal_tutup' => '2026-12-18',
                'is_aktif' => true,
                'poster_ormawa' => 'posters/sema_fik.jpg',
                'file_template' => 'templates/template_berkas_senat_fik.pdf',
                'narahubung' => '0813-9876-5432 (Kesekretariatan SEMA)',
                'status_rekrutmen' => 'Buka',
            ],
            [
                'kategori' => 'HIMA',
                'nama_ormawa' => 'HIMA Informatika (HMIF)',
                'deskripsi' => 'HIMA Informatika FIK UPNVJ menghimpun mahasiswa Program Studi S1 Informatika untuk mengembangkan kompetensi rekayasa perangkat lunak dan riset teknologi.',
                'visi_misi' => "Visi: Mewujudkan HIMA S1 Informatika sebagai wadah yang inovatif, aspiratif, dan sarana eskalasi diri.\nMisi: Keterlibatan aktif, pengembangan inovasi, penyaluran informasi efektif, lingkungan harmonis.",
                'proker' => 'NODE, CACHE, INTERNET, SPORTIFY, EPM, TAWA',
                'persyaratan' => 'Mahasiswa aktif S1 Informatika FIK UPNVJ maksimal semester 5, minimal IPK 3.00.',
                'divisi_tersedia' => 'Eselon, Medkominfo, Kesma, PSDM, Pengmas, Ekraf',
                'kuota' => 50,
                'tanggal_tutup' => '2026-12-22',
                'is_aktif' => true,
                'poster_ormawa' => 'posters/hmif.jpg',
                'file_template' => 'templates/template_berkas_hmif.pdf',
                'narahubung' => '0821-5784-1200 (Syifa)',
                'status_rekrutmen' => 'Buka',
            ],
            [
                'kategori' => 'HIMA',
                'nama_ormawa' => 'HIMA S1 Sistem Informasi (HMS1 SI)',
                'deskripsi' => 'HIMA Sistem Informasi menjadi wadah pengembangan potensi mahasiswa S1 Sistem Informasi di bidang analisis sistem, manajemen proyek TI, dan UI/UX.',
                'visi_misi' => "Visi: Mewujudkan HIMA S1 SI sebagai wadah yang inovatif, aspiratif, dan sarana eskalasi diri.\nMisi: Harmonisasi stakeholder, optimalisasi prestasi akademik/non-akademik, pelayanan responsif.",
                'proker' => 'IS Case Study Competition, UI/UX Design Bootcamp, Career Talk, Malam Keakraban SI',
                'persyaratan' => 'Mahasiswa aktif Program Studi S1 Sistem Informasi UPNVJ, melampirkan CV dan KRS aktif.',
                'divisi_tersedia' => 'ESELON, Departemen PSDM, Departemen MEDKOM, Departemen SOSMAS, Divisi MIKAT, Divisi MIKMAS, Divisi PENKAR, Divisi EKRAF',
                'kuota' => 45,
                'tanggal_tutup' => '2026-12-21',
                'is_aktif' => true,
                'poster_ormawa' => 'posters/hms1_si.jpg',
                'file_template' => 'templates/template_berkas_himasi.pdf',
                'narahubung' => '0821-5566-7788 (Humas HIMASI)',
                'status_rekrutmen' => 'Buka',
            ],
            [
                'kategori' => 'HIMA',
                'nama_ormawa' => 'HIMA D3 Sistem Informasi (HMD3 SI)',
                'deskripsi' => 'HIMA D3 Sistem Informasi mewadahi mahasiswa Program Studi D3 Sistem Informasi FIK UPNVJ dalam pengembangan kompetensi terapan dan keprofesian TI.',
                'visi_misi' => "Visi: Mewujudkan Himpunan Mahasiswa D3 Sistem Informasi UPNVJ yang aktif, kolaboratif, dan berkelanjutan.\nMisi: Fasilitasi kegiatan terapan, penghubung informasi fakultas-mahasiswa, pembinaan kepemimpinan.",
                'proker' => 'Workshop Aplikasi Terapan, Pelatihan Sertifikasi Kompetensi, Bina Keakraban D3 SI',
                'persyaratan' => 'Mahasiswa aktif Program Studi D3 Sistem Informasi UPNVJ, melampirkan CV ATS, KRS, dan Surat Komitmen.',
                'divisi_tersedia' => 'Departemen Pendidikan, Departemen EKRAF, Departemen PSDM, Departemen MedKom, Biro Sosial Politik, Biro Hubungan Mahasiswa',
                'kuota' => 30,
                'tanggal_tutup' => '2026-12-19',
                'is_aktif' => true,
                'poster_ormawa' => 'posters/hmd3_si.jpg',
                'file_template' => 'templates/template_berkas_hmd3si.pdf',
                'narahubung' => '0896-4433-2211 (Kaderisasi HMD3 SI)',
                'status_rekrutmen' => 'Buka',
            ],
        ];

        $ormawas = [];
        foreach ($ormawaData as $item) {
            $ormawas[] = Ormawa::updateOrCreate(['nama_ormawa' => $item['nama_ormawa']], $item);
        }

        // 2. Seed Keahlian & Relasi Many-to-Many (ormawa_keahlian)
        $keahlianNames = [
            'Web Development',
            'UI/UX Design',
            'Desain Grafis & Multimedia',
            'Public Speaking & MC',
            'Manajemen Acara (Event Organizer)',
            'Legislasi & Advokasi Mahasiswa',
            'Copywriting & Hubungan Masyarakat',
            'Kaderisasi & Pengembangan SDM',
        ];

        $keahlians = [];
        foreach ($keahlianNames as $nama) {
            $keahlians[] = Keahlian::updateOrCreate(['nama_keahlian' => $nama], ['nama_keahlian' => $nama]);
        }

        $ormawas[0]->keahlian()->syncWithoutDetaching([$keahlians[2]->id, $keahlians[3]->id, $keahlians[4]->id, $keahlians[6]->id]);
        $ormawas[1]->keahlian()->syncWithoutDetaching([$keahlians[3]->id, $keahlians[5]->id, $keahlians[6]->id]);
        $ormawas[2]->keahlian()->syncWithoutDetaching([$keahlians[0]->id, $keahlians[2]->id, $keahlians[4]->id]);
        $ormawas[3]->keahlian()->syncWithoutDetaching([$keahlians[1]->id, $keahlians[4]->id, $keahlians[6]->id]);
        $ormawas[4]->keahlian()->syncWithoutDetaching([$keahlians[0]->id, $keahlians[2]->id, $keahlians[7]->id]);

        // 3. Seed 6 Akun Anggota Tim (Angkatan 2025) + Mahasiswa Dummy (Total 25 User)
        $anggotaTim = [
            ['nim' => '2510514030', 'name' => 'Daffa Nadhif Javier', 'prodi' => 'S1 Sains Data', 'angkatan' => '2025'],
            ['nim' => '2510514033', 'name' => 'Daffa Adriansyah', 'prodi' => 'S1 Sains Data', 'angkatan' => '2025'],
            ['nim' => '2510514023', 'name' => 'Anjaanie Mafaaza Sahilah', 'prodi' => 'S1 Sains Data', 'angkatan' => '2025'],
            ['nim' => '2510514004', 'name' => 'Aina Wanda Rahmaliya', 'prodi' => 'S1 Sains Data', 'angkatan' => '2025'],
            ['nim' => '2510514026', 'name' => 'Arkaan Syukur', 'prodi' => 'S1 Sains Data', 'angkatan' => '2025'],
            ['nim' => '2510514024', 'name' => 'Joannes De Britto L', 'prodi' => 'S1 Sains Data', 'angkatan' => '2025'],
        ];

        $users = [];
        foreach ($anggotaTim as $mhs) {
            $users[] = User::updateOrCreate(
                ['nim' => $mhs['nim']],
                [
                    'name' => $mhs['name'],
                    'email' => $mhs['nim'] . '@mahasiswa.upnvj.ac.id',
                    'password' => $passwordHash,
                    'prodi' => $mhs['prodi'],
                    'angkatan' => $mhs['angkatan'],
                ]
            );
        }

        // Mahasiswa dummy tambahan (mulai dari 2510514050 agar tidak bentrok dengan NIM asli anggota)
        $prodiList = ['S1 Sains Data', 'S1 Informatika', 'S1 Sistem Informasi', 'D3 Sistem Informasi'];
        for ($i = 50; $i <= 68; $i++) {
            $nim = '2510514' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);
            $users[] = User::updateOrCreate(
                ['nim' => $nim],
                [
                    'name' => 'Mahasiswa FIK ' . ($i - 49),
                    'email' => $nim . '@mahasiswa.upnvj.ac.id',
                    'password' => $passwordHash,
                    'prodi' => $prodiList[$i % 4],
                    'angkatan' => '2025',
                ]
            );
        }

        $users = [];
        foreach ($anggotaTim as $mhs) {
            $users[] = User::updateOrCreate(
                ['nim' => $mhs['nim']],
                [
                    'name' => $mhs['name'],
                    'email' => $mhs['nim'] . '@mahasiswa.upnvj.ac.id',
                    'password' => $passwordHash,
                    'prodi' => $mhs['prodi'],
                    'angkatan' => $mhs['angkatan'],
                ]
            );
        }

        $prodiList = ['S1 Sains Data', 'S1 Informatika', 'S1 Sistem Informasi', 'D3 Sistem Informasi'];
        for ($i = 7; $i <= 25; $i++) {
            $nim = '2410514' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);
            $users[] = User::updateOrCreate(
                ['nim' => $nim],
                [
                    'name' => 'Mahasiswa FIK ' . $i,
                    'email' => $nim . '@mahasiswa.upnvj.ac.id',
                    'password' => $passwordHash,
                    'prodi' => $prodiList[$i % 4],
                    'angkatan' => $i % 2 === 0 ? '2024' : '2025',
                ]
            );
        }

        // 4. Seed 45 Baris Data Pendaftaran (Idempoten & Memenuhi Syarat >= 40 Baris)
        $divisiSample = ['Kominfo', 'PSDM', 'Ekraf', 'Komisi I', 'Medkominfo', 'Departemen MEDKOM', 'Departemen Pendidikan'];
        $count = 0;

        foreach ($users as $uIdx => $user) {
            foreach ($ormawas as $oIdx => $ormawa) {
                if ($count >= 45) {
                    break 2;
                }

                // Kombinasi unik (user_id, ormawa_id) agar menghasilkan tepat 45 pendaftaran unik
                if (($uIdx + $oIdx) % 3 !== 0) {
                    $count++;
                    Pendaftaran::updateOrCreate(
                        ['user_id' => $user->id, 'ormawa_id' => $ormawa->id],
                        [
                            'divisi_pilihan' => $divisiSample[($uIdx + $oIdx) % count($divisiSample)],
                            'alasan_bergabung' => "Ingin berkontribusi aktif dan mengembangkan kompetensi organisasi di {$ormawa->nama_ormawa} (Data #{$count}).",
                            'ipk' => round(3.15 + (($count % 80) / 100), 2),
                            'file_berkas' => "berkas_pendaftar/berkas_{$user->nim}_ormawa{$ormawa->id}.pdf",
                            'status_pendaftaran' => $count % 5 === 0 ? 'Perlu Revisi' : 'Berkas Terkirim',
                        ]
                    );
                }
            }
        }
    }
}
