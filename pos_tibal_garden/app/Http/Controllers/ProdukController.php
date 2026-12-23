<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ProdukController extends Controller
{
    // Menampilkan daftar seluruh menu café, fungsinya sama dengan read
    public function index()
    {
        if (!Session::has('user_id')) return redirect('/');

        $produks = DB::table('produks')->orderBy('kategori', 'asc')->get();
        return view('produk.index', ['produks' => $produks]);
    }

    // Menyimpan menu baru ke database
    public function store(Request $request)  //fungsinya sama dengan create
    {
        DB::table('produks')->insert([
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori,
            'harga'       => $request->harga,
            'stok_porsi'  => $request->stok_porsi,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect('/produk')->with('success', 'Menu baru berhasil ditambahkan!');
    }

    // Mengubah data harga atau stok menu
    public function update(Request $request, $id)
    {
        DB::table('produks')->where('id', $id)->update([
            'nama_produk' => $request->nama_produk,
            'kategori'    => $request->kategori,
            'harga'       => $request->harga,
            'stok_porsi'  => $request->stok_porsi,
            'updated_at'  => now(),
        ]);

        return redirect('/produk')->with('success', 'Data menu berhasil diubah!');
    }

    // Menghapus menu berdasarkan ID, fungsi destroy ini sama dengan delete
    public function destroy($id)
    {
        DB::table('produks')->where('id', $id)->delete();
        return redirect('/produk')->with('success', 'Menu berhasil dihapus!');
    }
}