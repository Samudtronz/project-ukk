<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
public function loginpage()
    {
        return view('auth.login');
    }

    private function isHashed($password)
    {
        return str_starts_with($password, '$2y$') ||
            str_starts_with($password, '$2a$') ||
            str_starts_with($password, '$2b$');
    }

    public function loginAdmin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = \App\Models\AdminModel::where('username', $request->username)->first();

        if (!$admin) {
            return back()->withErrors([
                'username' => 'Username atau password salah'
            ]);
        }

        $inputPassword = $request->password;
        $dbPassword    = $admin->password;

        $loginSuccess = false;

        if ($this->isHashed($dbPassword)) {
            $loginSuccess = Hash::check($inputPassword, $dbPassword);
        } 
        else {
            $loginSuccess = ($inputPassword === $dbPassword);
        }

        if ($loginSuccess) {
            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();

            return redirect()->route('welcome');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah'
        ]);
    }

    public function loginSiswa(Request $request)
    {
        $request->validate([
            'nis' => 'required',
            'password' => 'required',
        ]);

        $siswa = \App\Models\SiswaModel::where('nis', $request->nis)->first();

        if (!$siswa) {
            return back()->withErrors([
                'nis' => 'NIS atau password salah'
            ]);
        }

        $inputPassword = $request->password;
        $dbPassword    = $siswa->password;

        $loginSuccess = false;

        if ($this->isHashed($dbPassword)) {
            $loginSuccess = Hash::check($inputPassword, $dbPassword);
        } else {
            $loginSuccess = ($inputPassword === $dbPassword);
        }

        if ($loginSuccess) {
            Auth::guard('siswa')->login($siswa);
            $request->session()->regenerate();

            return redirect()->route('welcome');
        }

        return back()->withErrors([
            'nis' => 'NIS atau password salah'
        ]);
    }

    public function logout(Request $request)
    {
        if (Auth::guard('siswa')->check()) {
            Auth::guard('siswa')->logout();
        }

        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

}