<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    // Memproses login admin
    public function prosesLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withInput($request->only('username'))
            ->with('error', 'Username atau password salah!');
    }

    // Menampilkan dashboard admin
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    // Logout admin
   public function logout(Request $request)
{
    Auth::guard('admin')->logout();

    // Hapus sesi login
    $request->session()->flush();

    // Buat token CSRF baru
    $request->session()->regenerateToken();

    // Kembali ke halaman login
    return redirect('/admin/login');
}
}