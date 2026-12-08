<?php

namespace Tests\Feature;

use App\Models\Ormawa;
use App\Models\Pendaftaran;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('BEM FIK UPNVJ')
            ->assertSee('Senat Mahasiswa FIK UPNVJ')
            ->assertSee('HIMA Informatika (HMIF)');
    }

    public function test_katalog_can_be_filtered_by_kategori(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/?kategori=BEM')
            ->assertStatus(200)
            ->assertViewHas('ormawas', fn ($ormawas) => $ormawas->count() === 1 && $ormawas->first()->kategori === 'BEM');
    }

    public function test_seeder_generates_67_registered_students_and_empty_demo_account(): void
    {
        $this->seed(DatabaseSeeder::class);

        $demo = User::where('nim', '2510514033')->firstOrFail();
        $this->assertSame(0, $demo->pendaftaran()->count());

        $this->assertSame(67, Pendaftaran::distinct('user_id')->count('user_id'));
        $this->assertSame(72, Pendaftaran::count());

        foreach (['2510514030', '2510514023', '2510514004', '2510514026', '2510514024'] as $nim) {
            $rekan = User::where('nim', $nim)->firstOrFail();
            $this->assertGreaterThanOrEqual(2, $rekan->pendaftaran()->count());
        }
    }

    public function test_duplicate_registration_is_rejected_by_validation(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $demo = User::where('nim', '2510514033')->firstOrFail();
        $ormawa = Ormawa::firstOrFail();

        $payload = [
            'ormawa_id' => $ormawa->id,
            'divisi_pilihan' => 'Kominfo',
            'alasan_bergabung' => 'Ingin berkontribusi aktif di organisasi mahasiswa.',
            'ipk' => 3.75,
            'file_berkas' => UploadedFile::fake()->create('berkas.pdf', 120, 'application/pdf'),
        ];

        $this->actingAs($demo)->post(route('pendaftaran.store'), $payload)
            ->assertRedirect(route('riwayat.index'));

        $this->actingAs($demo)->post(route('pendaftaran.store'), [
            ...$payload,
            'file_berkas' => UploadedFile::fake()->create('berkas2.pdf', 120, 'application/pdf'),
        ])->assertSessionHasErrors('ormawa_id');
    }

    public function test_daftar_without_ormawa_id_redirects_gracefully(): void
    {
        $this->seed(DatabaseSeeder::class);
        $demo = User::where('nim', '2510514033')->firstOrFail();

        $this->actingAs($demo)
            ->get(route('pendaftaran.create'))
            ->assertRedirect(route('ormawa.index') . '#katalog');
    }

    public function test_all_five_ormawa_templates_can_be_downloaded(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (Ormawa::all() as $ormawa) {
            $this->get(route('ormawa.template.download', $ormawa->id))
                ->assertStatus(200);
        }
    }

    public function test_revisi_accepts_jpg_and_text_only_and_rejects_invalid_files(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $demo = User::where('nim', '2510514033')->firstOrFail();
        $ormawa = Ormawa::firstOrFail();

        $this->actingAs($demo)->post(route('pendaftaran.store'), [
            'ormawa_id' => $ormawa->id,
            'divisi_pilihan' => 'Kominfo',
            'alasan_bergabung' => 'Alasan awal bergabung.',
            'ipk' => 3.70,
            'file_berkas' => UploadedFile::fake()->create('awal.pdf', 150, 'application/pdf'),
        ])->assertRedirect(route('riwayat.index'));

        $pendaftaran = $demo->pendaftaran()->firstOrFail();
        $oldFile = $pendaftaran->file_berkas;

        // Revisi hanya ubah teks tanpa unggah ulang berkas
        $this->actingAs($demo)->post(route('riwayat.revisi', $pendaftaran->id), [
            'divisi_pilihan' => 'PSDM',
            'alasan_bergabung' => 'Alasan revisi tanpa ganti file.',
        ])->assertRedirect(route('riwayat.index'));

        $pendaftaran->refresh();
        $this->assertSame('PSDM', $pendaftaran->divisi_pilihan);
        $this->assertSame($oldFile, $pendaftaran->file_berkas);

        // Revisi dengan file JPG valid (< 2 MB) -> mengganti & menghapus file lama
        $this->actingAs($demo)->post(route('riwayat.revisi', $pendaftaran->id), [
            'divisi_pilihan' => 'Ekraf',
            'alasan_bergabung' => 'Alasan revisi dengan JPG.',
            'file_berkas' => UploadedFile::fake()->create('revisi.jpg', 200, 'image/jpeg'),
        ])->assertRedirect(route('riwayat.index'));

        $pendaftaran->refresh();
        $this->assertSame('Ekraf', $pendaftaran->divisi_pilihan);
        $this->assertNotSame($oldFile, $pendaftaran->file_berkas);
        Storage::disk('public')->assertMissing($oldFile);
        Storage::disk('public')->assertExists($pendaftaran->file_berkas);

        // Revisi dengan file > 2 MB ditolak
        $this->actingAs($demo)->post(route('riwayat.revisi', $pendaftaran->id), [
            'divisi_pilihan' => 'Ekraf',
            'alasan_bergabung' => 'File terlalu besar.',
            'file_berkas' => UploadedFile::fake()->create('besar.pdf', 3000, 'application/pdf'),
        ])->assertSessionHasErrors('file_berkas');
    }

    public function test_admin_can_search_by_nim_and_view_seeded_berkas(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@upnvj.ac.id')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.pendaftaran.index', ['search' => '2510514030']))
            ->assertStatus(200)
            ->assertSee('Daffa Nadhif Javier')
            ->assertSee('2510514030');

        $seeded = Pendaftaran::firstOrFail();
        $this->actingAs($admin)
            ->get(route('admin.pendaftaran.berkas', $seeded->id))
            ->assertStatus(200);
    }

    public function test_admin_can_edit_ormawa_details_and_toggle_status_and_hides_student_cta(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');

        $admin = User::where('email', 'admin@upnvj.ac.id')->firstOrFail();
        $demo = User::where('nim', '2510514033')->firstOrFail();
        $ormawa = Ormawa::firstOrFail();

        // Admin tidak melihat tombol Daftar Sekarang / Unduh Template di halaman detail
        $this->actingAs($admin)
            ->get(route('ormawa.show', $ormawa->id))
            ->assertStatus(200)
            ->assertSee('Edit Detail ORMAWA')
            ->assertDontSee('Daftar Sekarang')
            ->assertDontSee('Unduh Template');

        // Mahasiswa tetap melihat tombol Daftar Sekarang & Unduh Template
        $this->actingAs($demo)
            ->get(route('ormawa.show', $ormawa->id))
            ->assertStatus(200)
            ->assertSee('Daftar Sekarang')
            ->assertSee('Unduh Template')
            ->assertDontSee('Edit Detail ORMAWA');

        // Admin tidak bisa mengakses /daftar
        $this->actingAs($admin)
            ->get(route('pendaftaran.create', ['ormawa_id' => $ormawa->id]))
            ->assertRedirect(route('admin.pendaftaran.index'));

        // Toggle status realtime via AJAX JSON
        $this->actingAs($admin)
            ->patchJson(route('ormawa.status.toggle', $ormawa->id))
            ->assertStatus(200)
            ->assertJson(['status_rekrutmen' => 'Tutup']);

        $this->assertSame('Tutup', $ormawa->fresh()->status_rekrutmen);

        // Mahasiswa dilarang toggle atau edit ORMAWA
        $this->actingAs($demo)
            ->patchJson(route('ormawa.status.toggle', $ormawa->id))
            ->assertStatus(403);

        // Admin edit seluruh detail ORMAWA termasuk tambah divisi & template baru
        $this->actingAs($admin)
            ->put(route('ormawa.update', $ormawa->id), [
                'nama_ormawa' => $ormawa->nama_ormawa,
                'kategori' => $ormawa->kategori,
                'status_rekrutmen' => 'Buka',
                'kuota' => 75,
                'tanggal_tutup' => '2026-12-30',
                'narahubung' => '+62 812-0000-1111 (Admin Test)',
                'deskripsi' => 'Deskripsi baru hasil edit admin.',
                'visi_misi' => 'Visi dan misi terbaru.',
                'proker' => 'Proker Alpha, Proker Beta',
                'persyaratan' => 'Syarat terbaru mahasiswa aktif.',
                'divisi_tersedia' => 'Kominfo, PSDM, Riset AI',
                'file_template' => UploadedFile::fake()->create('template_baru.pdf', 120, 'application/pdf'),
            ])
            ->assertRedirect(route('ormawa.show', $ormawa->id));

        $ormawa->refresh();
        $this->assertSame('Buka', $ormawa->status_rekrutmen);
        $this->assertSame(75, $ormawa->kuota);
        $this->assertSame('Kominfo, PSDM, Riset AI', $ormawa->divisi_tersedia);
        Storage::disk('public')->assertExists($ormawa->file_template);
    }

    public function test_admin_can_update_pendaftaran_status_with_catatan_and_ringkasan_works(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@upnvj.ac.id')->firstOrFail();
        $demo = User::where('nim', '2510514033')->firstOrFail();
        $target = Pendaftaran::firstOrFail();

        // Mahasiswa ditolak mengubah status
        $this->actingAs($demo)
            ->patchJson(route('admin.pendaftaran.status', $target->id), [
                'status_pendaftaran' => 'Diterima',
            ])
            ->assertStatus(403);

        // Admin ubah status ke Ditolak beserta catatan
        $this->actingAs($admin)
            ->patchJson(route('admin.pendaftaran.status', $target->id), [
                'status_pendaftaran' => 'Ditolak',
                'catatan_admin' => 'Berkas tidak sesuai syarat.',
            ])
            ->assertStatus(200)
            ->assertJson([
                'status_pendaftaran' => 'Ditolak',
                'catatan_admin' => 'Berkas tidak sesuai syarat.',
            ]);

        $target->refresh();
        $this->assertSame('Ditolak', $target->status_pendaftaran);
        $this->assertSame('Berkas tidak sesuai syarat.', $target->catatan_admin);

        // Halaman /ringkasan berjalan bersih dengan 4 status
        $this->actingAs($admin)
            ->get(route('ringkasan'))
            ->assertStatus(200)
            ->assertSee('Diterima')
            ->assertSee('Ditolak')
            ->assertSee('Perlu Revisi');
    }
}
