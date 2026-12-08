<?php

namespace App\Http\Controllers;

use App\Models\Keahlian;
use App\Models\Ormawa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrmawaController extends Controller
{
    public function index(Request $request)
    {
        $kategoriValid = ['BEM', 'SENAT', 'HIMA'];
        $kategoriAktif = strtoupper((string) $request->query('kategori', ''));

        $query = Ormawa::with(['keahlian', 'pendaftaran'])
            ->withCount('pendaftaran')
            ->orderByRaw("CASE kategori WHEN 'BEM' THEN 1 WHEN 'SENAT' THEN 2 WHEN 'HIMA' THEN 3 ELSE 4 END")
            ->orderBy('id');

        if ($kategoriAktif !== '' && in_array($kategoriAktif, $kategoriValid, true)) {
            $query->where('kategori', $kategoriAktif);
        } else {
            $kategoriAktif = null;
        }

        $ormawas = $query->paginate(6)->withQueryString();

        $kategoriCounts = Ormawa::selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        $totalOrmawa = (int) $kategoriCounts->sum();

        return view('ormawa.index', compact(
            'ormawas',
            'kategoriAktif',
            'kategoriCounts',
            'totalOrmawa'
        ));
    }

    public function show($id)
    {
        $ormawa = Ormawa::with(['keahlian', 'pendaftaran'])
            ->withCount('pendaftaran')
            ->findOrFail($id);

        $semuaKeahlian = Keahlian::orderBy('nama_keahlian')->get();

        return view('ormawa.detail', compact('ormawa', 'semuaKeahlian'));
    }

    public function attachKeahlian(Request $request, $id)
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Akses khusus admin.');
        }

        $validated = $request->validate([
            'keahlian_id' => ['required', 'integer', 'exists:keahlian,id'],
        ]);

        $ormawa = Ormawa::findOrFail($id);
        $ormawa->keahlian()->syncWithoutDetaching([$validated['keahlian_id']]);

        return redirect()
            ->route('ormawa.show', $ormawa->id)
            ->with('success', 'Keahlian berhasil ditambahkan ke ORMAWA.');
    }

    public function detachKeahlian($id, $keahlianId)
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Akses khusus admin.');
        }

        $ormawa = Ormawa::findOrFail($id);
        $ormawa->keahlian()->detach($keahlianId);

        return redirect()
            ->route('ormawa.show', $ormawa->id)
            ->with('success', 'Keahlian berhasil dilepas dari ORMAWA.');
    }

    public function downloadTemplate($id)
    {
        $ormawa = Ormawa::findOrFail($id);

        if (empty($ormawa->file_template)) {
            return redirect()
                ->route('ormawa.show', $ormawa->id)
                ->with('error', 'Template PDF belum tersedia untuk ORMAWA ini.');
        }

        $path = ltrim($ormawa->file_template, '/');

        if (!Storage::disk('public')->exists($path)) {
            return redirect()
                ->route('ormawa.show', $ormawa->id)
                ->with('error', 'Berkas PDF (' . $path . ') belum ditemukan di storage/app/public/.');
        }

        return Storage::disk('public')->download($path, basename($path), [
            'Content-Type' => 'application/pdf',
        ]);
    }
}