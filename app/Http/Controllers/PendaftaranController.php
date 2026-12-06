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

    // Menampilkan halaman Ringkasan Agregat (count, avg, min, max) & Pembatalan
    public function ringkasan()
    {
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

        return view('ringkasan', compact('ringkasanGlobal', 'rekapOrmawa', 'pendaftaranSaya'));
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

        if ($pendaftaran->file_berkas && Storage::disk('public')->exists($pendaftaran->file_berkas)) {
            Storage::disk('public')->delete($pendaftaran->file_berkas);
        }

        $pendaftaran->delete();

        return back()
            ->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}
