<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
public function index()
    {
        $riwayat = Pendaftaran::with('ormawa')->latest()->get();
        return view('riwayat.index', compact('riwayat'));
    }

    public function updateRevisi(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);

        return redirect()->route('riwayat.index')->with('success', 'Revisi berhasil dikirim.');
    }
}
