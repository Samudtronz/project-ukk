<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriModel;
use App\Models\InputModel;
use App\Models\UmpanModel;

class HistoriController extends Controller
{

    public function index(Request $request)
    {
        $query = InputModel::with(['kategori', 'siswa', 'umpanbalik']);

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->filled('status')) {

            if ($request->status === 'Selesai') {
                $query->whereHas('umpanbalik', fn($q) =>
                    $q->where('status', 'Selesai')
                );
            }

            if ($request->status === 'Proses') {
                $query->whereHas('umpanbalik', fn($q) =>
                    $q->where('status', 'Proses')
                );
            }

            if ($request->status === 'Menunggu') {
                $query->doesntHave('umpanbalik');
            }
        }

        $histori = $query->latest()->get();
        $kategori = KategoriModel::all();

        return view('histori.index', compact('histori', 'kategori'));
    }

}