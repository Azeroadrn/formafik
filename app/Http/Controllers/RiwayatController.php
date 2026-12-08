<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayat = Pendaftaran::with('ormawa')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('riwayat.index', compact('riwayat'));
    }

    public function updateRevisi(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'file_berkas' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'divisi_pilihan' => 'required|string|max:100',
            'alasan_bergabung' => 'required|string',
        ], [
            'divisi_pilihan.required' => 'Divisi pilihan tidak boleh kosong.',
            'alasan_bergabung.required' => 'Alasan bergabung tidak boleh kosong.',
            'file_berkas.mimes' => 'Format file harus PDF, JPG, JPEG, atau PNG.',
            'file_berkas.max' => 'Ukuran file tidak boleh lebih dari 2 MB.',
        ]);

        if ($request->hasFile('file_berkas')) {
            if (
                $pendaftaran->file_berkas &&
                Storage::disk('public')->exists($pendaftaran->file_berkas) &&
                ! Pendaftaran::where('id', '!=', $pendaftaran->id)
                    ->where('file_berkas', $pendaftaran->file_berkas)
                    ->exists()
            ) {
                Storage::disk('public')->delete($pendaftaran->file_berkas);
            }

            $pendaftaran->file_berkas = $request->file('file_berkas')
                ->store('berkas-pendaftaran', 'public');
        }

        $pendaftaran->divisi_pilihan = $validated['divisi_pilihan'];
        $pendaftaran->alasan_bergabung = $validated['alasan_bergabung'];
        $pendaftaran->status_pendaftaran = 'Berkas Terkirim';
        $pendaftaran->save();

        return redirect()
            ->route('riwayat.index')
            ->with('success', 'Revisi pendaftaran berhasil dikirim.');
    }
}
