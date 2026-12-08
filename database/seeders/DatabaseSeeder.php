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

        // 3. Seed 1 Akun Admin + 68 Data Mahasiswa FIK UPNVJ (1 Demo Kosong + 67 Pendaftar)
        User::updateOrCreate(
            ['email' => 'admin@upnvj.ac.id'],
            [
                'nim' => 'Admin',
                'name' => 'Admin',
                'role' => 'admin',
                'password' => $passwordHash,
            ]
        );

        $daftarMahasiswa = [
            ['nim' => '2510514030', 'name' => 'Daffa Nadhif Javier'],
            ['nim' => '2510514033', 'name' => 'Daffa Adriansyah'],
            ['nim' => '2510514023', 'name' => 'Anjaanie Mafaaza Sahilah'],
            ['nim' => '2510514004', 'name' => 'Aina Wanda Rahmaliya'],
            ['nim' => '2510514026', 'name' => 'Arkaan Syukur'],
            ['nim' => '2510514024', 'name' => 'Joannes De Britto Luther'],
            ['nim' => '2510514014', 'name' => 'Ivan Fransiscus'],
            ['nim' => '2510514006', 'name' => 'Nindira Adiarty'],
            ['nim' => '2510514008', 'name' => 'Bramantyo Danadyaksa Wibawanto'],
            ['nim' => '2510514015', 'name' => 'Christinna Bata'],
            ['nim' => '2510514017', 'name' => 'Muhammad Arkan Ryanto'],
            ['nim' => '2510514001', 'name' => 'Muhammad Attar Rahman'],
            ['nim' => '2510514002', 'name' => 'Nazla Aliza Pasya'],
            ['nim' => '2510514003', 'name' => 'Nayshila Nesvy Syahbana'],
            ['nim' => '2510514005', 'name' => 'Fitri Aulia'],
            ['nim' => '2510514007', 'name' => 'Benaya Alexander Manuel'],
            ['nim' => '2510514009', 'name' => 'Misya Adina'],
            ['nim' => '2510514010', 'name' => 'Jelli Wanti Eriska Pardosi'],
            ['nim' => '2510514011', 'name' => 'Raissa Ariya Antya'],
            ['nim' => '2510514012', 'name' => 'Ziohamdan Putra Yudhana'],
            ['nim' => '2510514013', 'name' => 'Annidya Nazwa Chiloschista'],
            ['nim' => '2510514016', 'name' => 'Sadewo Ahza Hasiqghani'],
            ['nim' => '2510514018', 'name' => 'Khayla Oksyasuni Al Asis'],
            ['nim' => '2510514019', 'name' => 'Khairista Akemi Suryana'],
            ['nim' => '2510514020', 'name' => 'Nabilah Nur Aisyah Nugroho'],
            ['nim' => '2510514021', 'name' => 'Satrio Radithya Prayata'],
            ['nim' => '2510514022', 'name' => 'Narendra Putra Bhaskoro'],
            ['nim' => '2510514025', 'name' => 'Muhammad Farand Danendra'],
            ['nim' => '2510514027', 'name' => 'Fairuz Assegaf'],
            ['nim' => '2510514028', 'name' => 'Ananda Darryl Putra Ardianti'],
            ['nim' => '2510514029', 'name' => 'Aulia Adzkia Rahmah'],
            ['nim' => '2510514031', 'name' => 'Muhammad Diyar Razaqa Aditya'],
            ['nim' => '2510514032', 'name' => 'Abimanyu Daffa Saputra'],
            ['nim' => '2510514034', 'name' => 'Irsyad Fadhil'],
            ['nim' => '2510511107', 'name' => 'Rehanaya Syahfitri'],
            ['nim' => '2510511108', 'name' => 'Daffa Naufal Zuhdi'],
            ['nim' => '2510511109', 'name' => 'Ahmad Daffa Mayasya'],
            ['nim' => '2510511110', 'name' => 'Rayhan Awal Athaillah'],
            ['nim' => '2510511111', 'name' => 'Theodore Roosevelt'],
            ['nim' => '2510511112', 'name' => 'Hafizh Maulana Al Ghifary'],
            ['nim' => '2510511113', 'name' => 'Muhammad Firmansyah'],
            ['nim' => '2510511114', 'name' => 'Muhammad Azzam Al Hannan'],
            ['nim' => '2510511115', 'name' => 'Adiva Chaerena'],
            ['nim' => '2510511116', 'name' => 'Muthia Aghnia Kurdi'],
            ['nim' => '2510511117', 'name' => 'Al Sayyid Ahmad Syaamil Sahat Ta'],
            ['nim' => '2510511118', 'name' => 'Bagas Satria Hutama'],
            ['nim' => '2510511119', 'name' => 'Arsy Maulana Sidiq'],
            ['nim' => '2510511120', 'name' => 'Muhammad Rifhi'],
            ['nim' => '2510511121', 'name' => 'Izhar Hilko'],
            ['nim' => '2510511122', 'name' => 'Nadia Alya Pratiwi'],
            ['nim' => '2510511123', 'name' => 'Ziaul Haq Basel Tolstoy'],
            ['nim' => '2510511124', 'name' => 'Muhammad Hanif Ataulhaqq'],
            ['nim' => '2510511125', 'name' => 'Ahmad Kafka Lutfian'],
            ['nim' => '2510511126', 'name' => 'Paulus Parlindungan Sihotang'],
            ['nim' => '2510511127', 'name' => 'Raka Pratama Nugraha'],
            ['nim' => '2510511128', 'name' => 'Farrel Gerardo Purba'],
            ['nim' => '2510511129', 'name' => 'Fatah Adnan Prasetianto'],
            ['nim' => '2510511130', 'name' => 'Bryan Poda Panjaitan'],
            ['nim' => '2510511131', 'name' => 'Haza Kumara Al Abrar'],
            ['nim' => '2510511132', 'name' => 'Fairuz Mumtaziyah Gornea'],
            ['nim' => '2510511133', 'name' => 'Thoriq Abdullah Shiddiq'],
            ['nim' => '2510511134', 'name' => 'Yosua Stevanio Mangasi Raja Sida'],
            ['nim' => '2510511135', 'name' => 'Bramandito Prakoso Tunggullarang'],
            ['nim' => '2510511136', 'name' => 'Muhammad Haryo Bimantoro Raharjo'],
            ['nim' => '2510511137', 'name' => 'Ilham Khalik'],
            ['nim' => '2510511138', 'name' => 'Muhammad Farizqy'],
            ['nim' => '2510511139', 'name' => 'Rafi Musyafa Daha'],
            ['nim' => '2510511140', 'name' => 'Bayu Aji Prakoso'],
        ];

        $usersByNim = [];
        foreach ($daftarMahasiswa as $mhs) {
            $prodi = str_starts_with($mhs['nim'], '2510514') ? 'S1 Sains Data' : 'S1 Informatika';
            $isDemoMahasiswa = $mhs['nim'] === '2510514033';

            $usersByNim[$mhs['nim']] = User::updateOrCreate(
                ['nim' => $mhs['nim']],
                [
                    'name' => $mhs['name'],
                    'email' => $mhs['nim'] . '@mahasiswa.upnvj.ac.id',
                    'password' => $isDemoMahasiswa ? $passwordHash : null,
                    'prodi' => $prodi,
                    'angkatan' => '2025',
                ]
            );
        }

        // 4. Seed Data Pendaftaran (Idempoten: 67 Mahasiswa Terdaftar / 72 Pendaftaran)
        // - Akun demo 2510514033 dikosongkan (0 pendaftaran) untuk demo daftar dari awal.
        // - 5 rekan seproject masing-masing mendaftar ke 2 ORMAWA (10 pendaftaran).
        // - 62 mahasiswa lainnya masing-masing mendaftar ke 1 ORMAWA (62 pendaftaran).
        $demoNim = '2510514033';
        $sampleBerkas = 'berkas-pendaftaran/contoh_berkas_pendaftaran.pdf';

        // Pastikan akun demo bersih tanpa pendaftaran saat seeding
        if (isset($usersByNim[$demoNim])) {
            Pendaftaran::where('user_id', $usersByNim[$demoNim]->id)->delete();
        }

        $divisiPerOrmawa = [];
        foreach ($ormawas as $oIdx => $ormawa) {
            $divisiPerOrmawa[$oIdx] = array_values(array_filter(array_map(
                'trim',
                explode(',', (string) $ormawa->divisi_tersedia)
            )));
        }

        // 4a. 5 Rekan Seproject -> masing-masing 2 ORMAWA
        $rekanSeproject = [
            '2510514030' => [
                ['ormawa_idx' => 0, 'divisi' => 'Kominfo', 'ipk' => 3.84, 'status' => 'Diterima', 'catatan' => 'Berkas lengkap dan memenuhi kualifikasi divisi Kominfo.', 'alasan' => 'Ingin berkontribusi mengembangkan media digital dan sistem informasi di BEM FIK UPNVJ.'],
                ['ormawa_idx' => 2, 'divisi' => 'Medkominfo', 'ipk' => 3.84, 'status' => 'Perlu Revisi', 'catatan' => 'Mohon lampirkan KRS semester berjalan terbaru pada berkas PDF.', 'alasan' => 'Tertarik mengelola publikasi kegiatan dan inovasi teknologi bersama HMIF UPNVJ.'],
            ],
            '2510514023' => [
                ['ormawa_idx' => 1, 'divisi' => 'Komisi I', 'ipk' => 3.79, 'status' => 'Diterima', 'catatan' => 'Esai legislasi sangat baik, lolos tahap administrasi.', 'alasan' => 'Ingin aktif dalam penyusunan aspirasi dan fungsi legislasi mahasiswa di Senat FIK.'],
                ['ormawa_idx' => 0, 'divisi' => 'PSDM', 'ipk' => 3.79, 'status' => 'Berkas Terkirim', 'catatan' => null, 'alasan' => 'Bersemangat membantu pengembangan potensi dan kaderisasi mahasiswa FIK UPNVJ.'],
            ],
            '2510514004' => [
                ['ormawa_idx' => 3, 'divisi' => 'Departemen MEDKOM', 'ipk' => 3.88, 'status' => 'Diterima', 'catatan' => 'Portofolio dan kelengkapan berkas sangat baik.', 'alasan' => 'Ingin mengasah komunikasi kreatif dan dokumentasi program kerja di HMS1 SI.'],
                ['ormawa_idx' => 0, 'divisi' => 'Ekraf', 'ipk' => 3.88, 'status' => 'Perlu Revisi', 'catatan' => 'Mohon perjelas rencana kontribusi pada surat komitmen.', 'alasan' => 'Tertarik mengembangkan program ekonomi kreatif dan kewirausahaan mahasiswa di BEM FIK.'],
            ],
            '2510514026' => [
                ['ormawa_idx' => 4, 'divisi' => 'Departemen PSDM', 'ipk' => 3.72, 'status' => 'Berkas Terkirim', 'catatan' => null, 'alasan' => 'Ingin berperan dalam pembinaan sumber daya mahasiswa di HMD3 SI UPNVJ.'],
                ['ormawa_idx' => 1, 'divisi' => 'Komisi II', 'ipk' => 3.72, 'status' => 'Diterima', 'catatan' => 'Memenuhi persyaratan administrasi Senat Mahasiswa FIK.', 'alasan' => 'Tertarik mendukung pengawasan program kerja kemahasiswaan secara transparan di Senat FIK.'],
            ],
            '2510514024' => [
                ['ormawa_idx' => 2, 'divisi' => 'PSDM', 'ipk' => 3.81, 'status' => 'Berkas Terkirim', 'catatan' => null, 'alasan' => 'Ingin memperkuat solidaritas dan pengembangan kompetensi anggota HMIF UPNVJ.'],
                ['ormawa_idx' => 3, 'divisi' => 'Departemen PSDM', 'ipk' => 3.81, 'status' => 'Ditolak', 'catatan' => 'Kuota divisi tujuan untuk prodi terkait sudah terpenuhi pada gelombang ini.', 'alasan' => 'Ingin belajar manajemen organisasi dan kaderisasi lintas program studi di HMS1 SI.'],
            ],
        ];

        foreach ($rekanSeproject as $nim => $registrations) {
            if (! isset($usersByNim[$nim])) {
                continue;
            }
            $user = $usersByNim[$nim];

            foreach ($registrations as $reg) {
                $ormawa = $ormawas[$reg['ormawa_idx']];
                Pendaftaran::updateOrCreate(
                    ['user_id' => $user->id, 'ormawa_id' => $ormawa->id],
                    [
                        'divisi_pilihan' => $reg['divisi'],
                        'alasan_bergabung' => $reg['alasan'],
                        'ipk' => $reg['ipk'],
                        'file_berkas' => $sampleBerkas,
                        'status_pendaftaran' => $reg['status'],
                        'catatan_admin' => $reg['catatan'],
                    ]
                );
            }
        }

        // 4b. 62 Mahasiswa Lainnya -> masing-masing 1 ORMAWA (total 67 mahasiswa terdaftar)
        $dummyIdx = 0;
        foreach ($usersByNim as $user) {
            $nim = (string) $user->nim;
            if ($nim === $demoNim || array_key_exists($nim, $rekanSeproject)) {
                continue;
            }

            $oIdx = $dummyIdx % count($ormawas);
            $ormawa = $ormawas[$oIdx];
            $divisiList = $divisiPerOrmawa[$oIdx];
            $divisiPilihan = $divisiList[$dummyIdx % count($divisiList)];
            $ipk = round(3.05 + (($dummyIdx * 7) % 88) / 100, 2);

            $mod = $dummyIdx % 10;
            if ($mod === 2 || $mod === 7) {
                $status = 'Diterima';
                $catatan = 'Selamat! Berkas administrasi telah lolos verifikasi.';
            } elseif ($mod === 5) {
                $status = 'Perlu Revisi';
                $catatan = 'Mohon lengkapi tanda tangan pada formulir pendaftaran.';
            } elseif ($mod === 9) {
                $status = 'Ditolak';
                $catatan = 'Belum memenuhi persyaratan minimal pada periode seleksi ini.';
            } else {
                $status = 'Berkas Terkirim';
                $catatan = null;
            }

            Pendaftaran::updateOrCreate(
                ['user_id' => $user->id, 'ormawa_id' => $ormawa->id],
                [
                    'divisi_pilihan' => $divisiPilihan,
                    'alasan_bergabung' => "Ingin berkontribusi aktif, memperluas relasi, dan mengembangkan kompetensi organisasi di {$ormawa->nama_ormawa} pada divisi {$divisiPilihan}.",
                    'ipk' => $ipk,
                    'file_berkas' => $sampleBerkas,
                    'status_pendaftaran' => $status,
                    'catatan_admin' => $catatan,
                ]
            );

            $dummyIdx++;
        }
    }
}
