<?php

namespace App\Http\Controllers;

use App\Models\Keahlian;
use App\Models\Ormawa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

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

    public function update(Request $request, $id)
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Akses khusus admin.');
        }

        $ormawa = Ormawa::findOrFail($id);

        $validated = $request->validate([
            'nama_ormawa' => [
                'required',
                'string',
                'max:120',
                Rule::unique('ormawa', 'nama_ormawa')->ignore($ormawa->id),
            ],
            'kategori' => ['required', 'in:BEM,SENAT,HIMA'],
            'status_rekrutmen' => ['required', 'in:Buka,Tutup'],
            'kuota' => ['required', 'integer', 'min:1', 'max:500'],
            'tanggal_tutup' => ['required', 'date'],
            'narahubung' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string'],
            'visi_misi' => ['required', 'string'],
            'proker' => ['required', 'string'],
            'persyaratan' => ['required', 'string'],
            'divisi_tersedia' => ['required', 'string'],
            'file_template' => ['nullable', 'file', 'mimes:pdf', 'max:4096'],
        ], [
            'nama_ormawa.unique' => 'Nama ORMAWA sudah digunakan.',
            'kuota.min' => 'Kuota minimal 1 mahasiswa.',
            'file_template.mimes' => 'Template berkas harus berformat PDF.',
            'file_template.max' => 'Ukuran file template maksimal 4 MB.',
        ]);

        // Rapikan daftar comma-separated untuk proker & divisi
        $normalizeList = static function (string $value): string {
            $items = array_values(array_unique(array_filter(array_map('trim', explode(',', $value)))));

            return implode(', ', $items);
        };

        $validated['proker'] = $normalizeList($validated['proker']);
        $validated['divisi_tersedia'] = $normalizeList($validated['divisi_tersedia']);

        if ($request->hasFile('file_template')) {
            if (
                $ormawa->file_template &&
                Storage::disk('public')->exists($ormawa->file_template) &&
                ! Ormawa::where('id', '!=', $ormawa->id)
                    ->where('file_template', $ormawa->file_template)
                    ->exists()
            ) {
                Storage::disk('public')->delete($ormawa->file_template);
            }

            $validated['file_template'] = $request->file('file_template')
                ->store('templates', 'public');
        } else {
            unset($validated['file_template']);
        }

        $ormawa->update($validated);

        return redirect()
            ->route('ormawa.show', $ormawa->id)
            ->with('success', 'Detail ORMAWA berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, $id)
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Akses khusus admin.');
        }

        $ormawa = Ormawa::findOrFail($id);

        $nextStatus = $request->filled('status_rekrutmen') && in_array($request->status_rekrutmen, ['Buka', 'Tutup'], true)
            ? $request->status_rekrutmen
            : ($ormawa->status_rekrutmen === 'Buka' ? 'Tutup' : 'Buka');

        $ormawa->status_rekrutmen = $nextStatus;
        $ormawa->save();

        $message = $nextStatus === 'Buka'
            ? "Rekrutmen {$ormawa->nama_ormawa} sekarang DIBUKA."
            : "Rekrutmen {$ormawa->nama_ormawa} sekarang DITUTUP.";

        if ($request->expectsJson()) {
            return response()->json([
                'status_rekrutmen' => $ormawa->status_rekrutmen,
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('ormawa.show', $ormawa->id)
            ->with('success', $message);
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

        if (! Storage::disk('public')->exists($path)) {
            return redirect()
                ->route('ormawa.show', $ormawa->id)
                ->with('error', 'Berkas PDF (' . $path . ') belum ditemukan di storage/app/public/.');
        }

        return Storage::disk('public')->download($path, basename($path), [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
