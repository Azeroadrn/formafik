<?php

namespace App\Http\Controllers;
use App\Models\Ormawa;
use Illuminate\Http\Request;
class PendaftaranController extends Controller
{
    public function create(Request $request)
    {
        $ormawa = Ormawa::findOrFail($request->ormawa_id);
        $divisi = explode(',', $ormawa->divisi_tersedia);
        return view('pendaftaran', compact('ormawa', 'divisi'));
    }
}
