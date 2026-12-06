<?php
namespace App\Http\Controllers;
use App\Models\Ormawa;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function create(Request $request)
    {
        $ormawa = Ormawa::findOrFail($request->ormawa_id);
        $divisi = explode(',', $ormawa->divisi_tersedia);

        return view('pendaftaran', compact('ormawa', 'divisi'));
    }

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
}
