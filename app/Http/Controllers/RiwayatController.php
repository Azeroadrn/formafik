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
            ->get();

        return view('riwayat.index', compact('riwayat'));
    }

    public function updateRevisi(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'file_berkas' => 'required|file|mimes:pdf,doc,docx,zip|max:5120',
            'divisi_pilihan' => 'nullable|string|max:100',
            'alasan_bergabung' => 'nullable|string',
        ]);

        if ($request->hasFile('file_berkas')) {
            if ($pendaftaran->file_berkas && Storage::disk('public')->exists($pendaftaran->file_berkas)) {
                Storage::disk('public')->delete($pendaftaran->file_berkas);
            }

            $pendaftaran->file_berkas = $request->file('file_berkas')->store('berkas_pendaftaran', 'public');
        }

        if ($request->filled('divisi_pilihan')) {
            $pendaftaran->divisi_pilihan = $request->divisi_pilihan;
        }

        if ($request->filled('alasan_bergabung')) {
            $pendaftaran->alasan_bergabung = $request->alasan_bergabung;
        }

        $pendaftaran->status_pendaftaran = 'Berkas Terkirim';
        $pendaftaran->save();

        return redirect()->route('riwayat.index')->with('success', 'Revisi berkas berhasil dikirim.');
    }
}