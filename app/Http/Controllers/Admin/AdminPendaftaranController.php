<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ormawa;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminPendaftaranController extends Controller
{
    public function index(Request $request)
    {
        // Pastikan hanya admin yang bisa mengakses
        abort_unless(auth()->user()?->isAdmin(), 403);

        // Mengambil seluruh data pendaftaran dengan eager loading + paginasi
        $pendaftaran = Pendaftaran::with(['user', 'ormawa'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim((string) $request->search);

                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('ormawa'), function ($query) use ($request) {
                $query->where('ormawa_id', $request->ormawa);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status_pendaftaran', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Mengambil daftar ORMAWA untuk filter
        $daftarOrmawa = Ormawa::orderBy('nama_ormawa')->get();
        $daftarStatus = Pendaftaran::STATUSES;

        return view('admin.pendaftaran.index', compact(
            'pendaftaran',
            'daftarOrmawa',
            'daftarStatus'
        ));
    }

    // Mengubah status & catatan pendaftar secara realtime (AJAX atau form biasa)
    public function updateStatus(Request $request, $id)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $pendaftaran = Pendaftaran::with('user')->findOrFail($id);

        $validated = $request->validate([
            'status_pendaftaran' => ['required', Rule::in(Pendaftaran::STATUSES)],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ], [
            'status_pendaftaran.in' => 'Status pendaftaran tidak valid.',
            'catatan_admin.max' => 'Catatan admin maksimal 500 karakter.',
        ]);

        $pendaftaran->status_pendaftaran = $validated['status_pendaftaran'];
        if ($request->has('catatan_admin')) {
            $catatan = trim((string) $request->input('catatan_admin'));
            $pendaftaran->catatan_admin = $catatan !== '' ? $catatan : null;
        }
        $pendaftaran->save();

        $nama = $pendaftaran->user->name ?? 'Pendaftar';
        $message = "Status {$nama} diperbarui menjadi {$pendaftaran->status_pendaftaran}.";

        if ($request->expectsJson()) {
            return response()->json([
                'status_pendaftaran' => $pendaftaran->status_pendaftaran,
                'catatan_admin' => $pendaftaran->catatan_admin,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    // Melihat berkas pendaftaran
    public function lihatBerkas($id)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $pendaftaran = Pendaftaran::findOrFail($id);
        $path = $pendaftaran->file_berkas;

        abort_unless(
            $path && Storage::disk('public')->exists($path),
            404,
            'Berkas pendaftaran tidak ditemukan.'
        );

        return response()->file(
            Storage::disk('public')->path($path)
        );
    }

    // Menghapus pendaftaran
    public function destroy($id)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);

        $pendaftaran = Pendaftaran::findOrFail($id);

        // Hapus file dari storage jika tidak dipakai oleh baris lain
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

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('success', 'Data pendaftaran berhasil dihapus.');
    }
}
