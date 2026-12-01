<?php

namespace App\Http\Controllers;

use App\Models\Ormawa;
use Illuminate\Http\Request;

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
}
