<?php 

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\SiswaModel;
use App\Models\AdminModel;

class AkunController extends Controller
{
    public function index()
    {
      $siswa = SiswaModel::all();
      return view('akun.index', compact('siswa'));
    }


    public function storeSiswa(Request $request)
    {
        SiswaModel::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('akun.index')->with('success', 'Akun Siswa berhasil dibuat.');
    }

    public function editSiswa($id)
    {
        $siswa = SiswaModel::findOrFail($id);
        return view('akun.edit', compact('siswa'));
    }   

    public function updateSiswa(Request $request, $id)
    {
        $siswa = SiswaModel::findOrFail($id);
        $siswa->nis = $request->nis;
        $siswa->nama = $request->nama;
        $siswa->kelas = $request->kelas;
        $siswa->password = Hash::make($request->password);
        $siswa->save();

        return redirect()->route('akun.index')->with('success', 'Akun Siswa berhasil diperbarui.');
    }

    public function destroySiswa($id)
    {
        $siswa = SiswaModel::findOrFail($id);
        $siswa->delete();

        return redirect()->route('akun.index')->with('success', 'Akun Siswa berhasil dihapus.');
    }

}   