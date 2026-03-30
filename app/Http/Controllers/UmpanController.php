<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategoriModel;
use App\Models\InputModel;
use App\Models\UmpanModel;

class UmpanController extends Controller
{
    public function index()
    {
        $umpan = UmpanModel::with(['inputaspirasi', 'kategori'])
        ->latest('created_at')
        ->get();
        return view('umpan.index', compact('umpan'));
    }

    public function create()
    {
        $kategori = KategoriModel::all();
        $inputaspirasi = InputModel::all();

    return view('umpan.create', compact('kategori', 'inputaspirasi'));
    }

    public function store(Request $request)
    {

        $aspirasi = InputModel::findOrFail($request->id_pelaporan);

        UmpanModel::create([
            'id_pelaporan'   => $aspirasi->id_pelaporan,
            'id_kategori'    => $aspirasi->id_kategori,
            'status'         => $request->status,
            'feedback'       => $request->feedback,
            'umpan_balik'    => $request->umpan_balik,
        ]);

        return redirect()
            ->route('umpan.index')
            ->with('success', 'Tanggapan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $umpan = UmpanModel::with(['inputaspirasi', 'kategori'])->findOrFail($id);
        return view('umpan.show', compact('umpan'));
    }
    
    public function edit($id)
    {
        $umpan = UmpanModel::findOrFail($id);
        return view('umpan.edit', compact('umpan'));
    }

    public function update(Request $request, $id)
    {
        $umpan = UmpanModel::findOrFail($id);
        $umpan->rating = $request->rating;
        $umpan->status = $request->status;
        $umpan->feedback = $request->feedback;
        $umpan->umpan_balik = $request->umpan_balik;
        $umpan->save();

        return redirect()->route('umpan.index')->with('success', 'Tanggapan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $umpan = UmpanModel::findOrFail($id);
        $umpan->delete();

        return redirect()->route('umpan.index')->with('success', 'Tanggapan berhasil dihapus.');
    }
}
