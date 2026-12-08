<?php

namespace App\Http\Controllers;

use App\Models\Ormawa;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    // Menampilkan form pendaftaran
    public function create(Request $request)
    {
        $ormawa = Ormawa::findOrFail($request->ormawa_id);
        $divisi = explode(',', $ormawa->divisi_tersedia);

        return view('pendaftaran', compact('ormawa', 'divisi'));
    }

    // Menyimpan pendaftaran baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ormawa_id' => 'required|exists:ormawa,id',
            'divisi_pilihan' => 'required|string|max:100',
            'alasan_bergabung' => 'required|string',
            'ipk' => 'required|numeric|min:0|max:4',
            'file_berkas' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'file_berkas.required' => 'Berkas pendaftaran wajib diunggah.',
            'file_berkas.mimes' => 'Format file harus PDF, JPG, JPEG, atau PNG.',
            'file_berkas.max' => 'Ukuran file tidak boleh lebih dari 2 MB.',
        ]);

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

        $user = auth()->user();

        $ringkasanGlobal = [
            'total_pendaftaran' => Pendaftaran::count(),
            'berkas_terkirim' => Pendaftaran::where('status_pendaftaran', 'Berkas Terkirim')->count(),
            'perlu_revisi' => Pendaftaran::where('status_pendaftaran', 'Perlu Revisi')->count(),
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

        $pendaftaranSaya = $user->pendaftaran()
            ->with('ormawa')
            ->latest()
            ->paginate(10);

        return view('ringkasan', compact(
            'ringkasanGlobal',
            'rekapOrmawa',
            'pendaftaranSaya'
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
            Storage::disk('public')->exists($pendaftaran->file_berkas)
        ) {
            Storage::disk('public')->delete($pendaftaran->file_berkas);
        }

        $pendaftaran->delete();

        return back()
            ->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}
