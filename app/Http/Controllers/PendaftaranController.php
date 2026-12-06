<?php

namespace App\Http\Controllers;

use App\Models\Ormawa;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    // Menampilkan form pendaftaran (milik Aina)
    public function create(Request $request)
    {
        $ormawa = Ormawa::findOrFail($request->ormawa_id);
        $divisi = explode(',', $ormawa->divisi_tersedia);

        return view('pendaftaran', compact('ormawa', 'divisi'));
    }

    // Menampilkan riwayat pendaftaran mahasiswa
    public function index()
    {
        $user = auth()->user();

        // Mengambil riwayat pendaftaran
        $pendaftaran = $user->pendaftaran()
            ->with('ormawa')
            ->latest()
            ->paginate(10);

        // Menghitung statistik agregat
        $statistik = [
            'total' => $user->pendaftaran()->count(),

            'terkirim' => $user->pendaftaran()
                ->where('status_pendaftaran', 'Berkas Terkirim')
                ->count(),

            'revisi' => $user->pendaftaran()
                ->where('status_pendaftaran', 'Perlu Revisi')
                ->count(),

            'rata_rata_ipk' => $user->pendaftaran()
                ->avg('ipk'),

            'ipk_terendah' => $user->pendaftaran()
                ->min('ipk'),

            'ipk_tertinggi' => $user->pendaftaran()
                ->max('ipk'),
        ];

        return view('riwayat', compact('pendaftaran', 'statistik'));
    }

    // Membatalkan pendaftaran
    public function destroy($id)
    {
        // Mengambil data hanya milik mahasiswa yang login
        $pendaftaran = auth()->user()
            ->pendaftaran()
            ->findOrFail($id);

        // Memastikan hanya pendaftaran berstatus Berkas Terkirim yang bisa dibatalkan
        if ($pendaftaran->status_pendaftaran !== 'Berkas Terkirim') {
            return redirect()
                ->route('riwayat.index')
                ->with('error', 'Pendaftaran dengan status tersebut tidak dapat dibatalkan.');
        }

        // Menghapus berkas dari storage
        if ($pendaftaran->file_berkas) {
            Storage::disk('public')->delete(
                $pendaftaran->file_berkas
            );
        }

        // Menghapus data pendaftaran
        $pendaftaran->delete();

        return redirect()
            ->route('riwayat.index')
            ->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}