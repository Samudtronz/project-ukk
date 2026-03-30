<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\InputModel;
use App\Models\KategoriModel;

class InputController extends Controller
{
    public function index()
    {
        $input = InputModel::all();
        $kategori = KategoriModel::all(); 
        $nis = Auth::guard('siswa')->user()->nis;
        return view('input.index', compact('input', 'kategori', 'nis'));
    }  

    public function store(Request $request)
    {
        $now = Carbon::now('Asia/Jakarta');

        InputModel::create([
            'nis' => Auth::guard('siswa')->user()->nis,
            'id_kategori' => $request->id_kategori,
            'judul' => $request->judul,
            'lokasi' => $request->lokasi,
            'ket' => $request->ket,
        ]);

        return redirect()->route('input.index')->with('success', 'Aspirasi berhasil dikirim.');
    }

    public function destroy($id)
    {
        $input = InputModel::findOrFail($id);
        $input->delete();

        return redirect()->route('input.index')->with('success', 'Aspirasi berhasil dihapus.');
    }

    public function histori()
    {
        $nis = Auth::guard('siswa')->user()->nis;
        $input = InputModel::where('nis', $nis)->get();
        return view('input.histori', compact('input'));
    }
}
