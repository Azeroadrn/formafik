<?php

namespace App\Http\Controllers;

use App\Models\Ormawa;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PendaftaranController extends Controller
{
    // Menampilkan form pendaftaran
    public function create(Request $request)
    {
        if (auth()->user()?->isAdmin()) {
            return redirect()
                ->route('admin.pendaftaran.index')
                ->with('error', 'Akun admin tidak dapat mendaftar sebagai anggota ORMAWA.');
        }

        if (! $request->filled('ormawa_id')) {
            return redirect()
                ->to(route('ormawa.index') . '#katalog')
                ->with('error', 'Silakan pilih ORMAWA terlebih dahulu sebelum mendaftar.');
        }

        $ormawa = Ormawa::findOrFail($request->ormawa_id);
        $divisi = explode(',', $ormawa->divisi_tersedia);
        $sudahTerdaftar = auth()->user()
            ->pendaftaran()
            ->where('ormawa_id', $ormawa->id)
            ->exists();

        return view('pendaftaran', compact('ormawa', 'divisi', 'sudahTerdaftar'));
    }

    // Menyimpan pendaftaran baru
    public function store(Request $request)
    {
        if (auth()->user()?->isAdmin()) {
            abort(403, 'Akun admin tidak dapat mengirim pendaftaran ORMAWA.');
        }

        $validated = $request->validate([
            'ormawa_id' => [
                'required',
                'exists:ormawa,id',
                Rule::unique('pendaftaran', 'ormawa_id')
                    ->where(fn ($query) => $query->where('user_id', auth()->id())),
            ],
            'divisi_pilihan' => 'required|string|max:100',
            'alasan_bergabung' => 'required|string',
            'ipk' => 'required|numeric|min:0|max:4',
            'file_berkas' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'ormawa_id.unique' => 'Kamu sudah terdaftar pada ORMAWA ini.',
            'divisi_pilihan.required' => 'Divisi pilihan wajib dipilih.',
            'alasan_bergabung.required' => 'Alasan bergabung wajib diisi.',
            'ipk.required' => 'Nilai IPK wajib diisi.',
            'ipk.numeric' => 'Nilai IPK harus berupa angka.',
            'ipk.min' => 'Nilai IPK minimal 0.00.',
            'ipk.max' => 'Nilai IPK maksimal 4.00.',
            'file_berkas.required' => 'Berkas pendaftaran wajib diunggah.',
            'file_berkas.mimes' => 'Format file harus PDF, JPG, JPEG, atau PNG.',
            'file_berkas.max' => 'Ukuran file tidak boleh lebih dari 2 MB.',
        ]);

        $ormawa = Ormawa::findOrFail($validated['ormawa_id']);
        if (strtolower((string) $ormawa->status_rekrutmen) !== 'buka') {
            return back()
                ->withInput()
                ->with('error', 'Rekrutmen untuk ORMAWA ini sedang ditutup.');
        }

        $path = $request->file('file_berkas')
            ->store('berkas-pendaftaran', 'public');

        Pendaftaran::create([
            'user_id' => auth()->id(),
            'ormawa_id' => $validated['ormawa_id'],
            'divisi_pilihan' => $validated['divisi_pilihan'],
            'alasan_bergabung' => $validated['alasan_bergabung'],
            'ipk' => $validated['ipk'],
            'file_berkas' => $path,
            'status_pendaftaran' => 'Berkas Terkirim',
        ]);

        return redirect()
            ->route('riwayat.index')
            ->with('success', 'Pendaftaran berhasil dikirim.');
    }

    // Menampilkan ringkasan agregat pendaftaran (khusus admin)
    public function ringkasan()
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Halaman ringkasan hanya dapat diakses oleh admin.');
        }

        $ringkasanGlobal = [
            'total_pendaftaran' => Pendaftaran::count(),
            'berkas_terkirim' => Pendaftaran::where('status_pendaftaran', Pendaftaran::STATUS_TERKIRIM)->count(),
            'perlu_revisi' => Pendaftaran::where('status_pendaftaran', Pendaftaran::STATUS_REVISI)->count(),
            'diterima' => Pendaftaran::where('status_pendaftaran', Pendaftaran::STATUS_DITERIMA)->count(),
            'ditolak' => Pendaftaran::where('status_pendaftaran', Pendaftaran::STATUS_DITOLAK)->count(),
            'total_ormawa' => Ormawa::count(),
            'total_mahasiswa' => Pendaftaran::distinct('user_id')->count('user_id'),
            'rata_rata_ipk' => Pendaftaran::avg('ipk'),
            'ipk_terendah' => Pendaftaran::min('ipk'),
            'ipk_tertinggi' => Pendaftaran::max('ipk'),
        ];

        $rekapOrmawa = Ormawa::query()
            ->withCount('pendaftaran')
            ->withAvg('pendaftaran', 'ipk')
            ->withMin('pendaftaran', 'ipk')
            ->withMax('pendaftaran', 'ipk')
            ->orderByDesc('pendaftaran_count')
            ->get();

        return view('ringkasan', compact(
            'ringkasanGlobal',
            'rekapOrmawa'
        ));
    }

    // Membatalkan pendaftaran milik mahasiswa yang login
    public function destroy($id)
    {
        $pendaftaran = auth()->user()
            ->pendaftaran()
            ->findOrFail($id);

        if ($pendaftaran->status_pendaftaran !== 'Berkas Terkirim') {
            return back()
                ->with('error', 'Pendaftaran dengan status tersebut tidak dapat dibatalkan.');
        }

        if (
            $pendaftaran->file_berkas &&
            Storage::disk('public')->exists($pendaftaran->file_berkas) &&
            ! Pendaftaran::where('id', '!=', $pendaftaran->id)
                ->where('file_berkas', $pendaftaran->file_berkas)
                ->exists()
        ) {
            Storage::disk('public')->delete($pendaftaran->file_berkas);
        }

        $pendaftaran->delete();

        return back()
            ->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}
