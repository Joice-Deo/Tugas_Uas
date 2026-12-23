<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // Menampilkan halaman form login
    public function index()
    {
        if (Session::has('user_id')) {
            return redirect('/kasir');
        }
        return view('auth.login');
    }

    // Mengecek kecocokan username & password ke database
    public function prosesLogin(Request $request)
    {
        $user = DB::table('penggunas')
            ->where('username', $request->username)
            ->where('password', $request->password)
            ->first();

        if ($user) {
            // Simpan identitas user ke dalam Session
            Session::put('user_id', $user->id);
            Session::put('nama', $user->nama);
            Session::put('hak_akses', $user->hak_akses);

            // Arahkan halaman sesuai hak akses
            if ($user->hak_akses == 'admin') {
                return redirect('/produk');
            }
            return redirect('/kasir');
        }

        return redirect('/')->with('error', 'Username atau Password salah!');
    }

    // Menghapus session saat tombol Logout diklik
    public function logout()
    {
        Session::flush();
        return redirect('/');
    }
}