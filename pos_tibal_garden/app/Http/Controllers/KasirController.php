<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Models\Produk;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;

class KasirController extends Controller
{
    // Menampilkan halaman utama kasir
    public function index()
    {
        if (!Session::has('user_id')) return redirect('/');
        return view('kasir.index');
    }

    // Mencari menu secara otomatis saat kasir mengetik (AJAX Autocomplete) secara keseluruhan menu
    public function getDataProduk(Request $request)
    {
        $produks = Produk::where('stok_porsi', '>', 0)
            ->when($request->search, function ($query, $search) {
                $query->where('nama_produk', 'like', '%' . $search . '%');
            })
            ->orderBy('nama_produk', 'asc')
            //->limit(2) limit yang munculin
            ->get(); // ->limit(8) dihapus agar seluruh menu muncul

        $hasil = [];
        foreach ($produks as $p) {
            $hasil[] = [
                'value'    => $p->id,
                'label'    => $p->nama_produk . ' [' . $p->kategori . '] - Rp ' . number_format($p->harga),
                'nama'     => $p->nama_produk,
                'kategori' => $p->kategori,
                'harga'    => $p->harga,
                'stok'     => $p->stok_porsi,
            ];
        }

        return response()->json($hasil);
    }

    //beberapa menu saja

   /* public function getDataProduk(Request $request)
    {
        $produks = Produk::where('nama_produk', 'like', '%' . $request->search . '%')
            ->where('stok_porsi', '>', 0)
            ->orderBy('nama_produk', 'asc')
            ->limit(5)
            ->get();

        $hasil = [];
        foreach ($produks as $p) {
            $hasil[] = [
                'value'    => $p->id,
                'label'    => $p->nama_produk . ' [' . $p->kategori . '] - Rp ' . number_format($p->harga),
                'nama'     => $p->nama_produk,
                'kategori' => $p->kategori,
                'harga'    => $p->harga,
                'stok'     => $p->stok_porsi,
            ];
        }

        return response()->json($hasil);
    }*/

    // Menyimpan transaksi pembayaran, menghitung Keep Change, dan memotong stok
    public function store(Request $request)
    {
        $kodePesanan = 'TBG-' . date('YmdHis');
        $kembalian   = (int) $request->kembalian;
        $keepChange  = 0;

        // Jika tunai dan kembalian tidak diambil pelanggan -> masuk ke Keep Change
        if ($request->metode_pembayaran == 'Tunai' && $request->status_kembalian == 'keep_change') {
            $keepChange = $kembalian;
            $kembalian  = 0;
        }

        // 1. Simpan data utama ke tabel transaksis
        $transaksi = Transaksi::create([
            'kode_pesanan'      => $kodePesanan,
            'nama_pelanggan'    => $request->nama_pelanggan ?: 'Umum',
            'user_id'           => Session::get('user_id'),
            'metode_pembayaran' => $request->metode_pembayaran,
            'total_bayar'       => $request->total_bayar,
            'uang_diterima'     => $request->metode_pembayaran == 'QRIS' ? $request->total_bayar : $request->uang_diterima,
            'kembalian'         => $kembalian,
            'keep_change'       => $keepChange,
            'status'            => 'Lunas',
        ]);

        // 2. Simpan setiap item keranjang ke tabel detil_transaksis & kurangi stok
        $produk_id = $request->input('produk_id', []);
        $variasi   = $request->input('variasi', []);
        $qty       = $request->input('qty', []);
        $subtotal  = $request->input('subtotal', []);

        for ($i = 0; $i < count($produk_id); $i++) {
            if ($produk_id[$i] != '') {
                // Simpan ke tabel pivot lewat relasi detil()
                $transaksi->detil()->attach($produk_id[$i], [
                    'variasi'  => $variasi[$i],
                    'qty'      => $qty[$i],
                    'subtotal' => $subtotal[$i],
                ]);

                // Kurangi stok porsi menu di tabel produks
                $produk = Produk::find($produk_id[$i]);
                if ($produk) {
                    $produk->stok_porsi = max(0, $produk->stok_porsi - $qty[$i]);
                    $produk->save();
                }
            }
        }
        $itemsStruk = DB::table('detil_transaksis')
            ->join('produks', 'detil_transaksis.produk_id', '=', 'produks.id')
            ->where('detil_transaksis.transaksi_id', $transaksi->id)
            ->select(
                'produks.nama_produk',
                'detil_transaksis.variasi',
                'detil_transaksis.qty',
                'detil_transaksis.subtotal'
            )
            ->get();

        // Kembali ke halaman kasir sambil mengirim data struk sementara
        return redirect('/kasir')->with('struk_data', [
            'transaksi' => $transaksi,
            'items'     => $itemsStruk,
        ]);
    }



    // Menampilkan laporan penjualan & rekapan closing harian
   public function laporan(Request $request)
    {
        if (!Session::has('user_id')) return redirect('/');

        $tanggal = $request->tanggal ?? date('Y-m-d');

        $transaksis = DB::table('transaksis')
            ->leftJoin('penggunas', 'transaksis.user_id', '=', 'penggunas.id')
            ->whereDate('transaksis.created_at', $tanggal)
            ->select('transaksis.*', 'penggunas.nama as nama_kasir')
            ->orderBy('transaksis.created_at', 'desc')
            ->get();

        // Ambil rincian menu tiap transaksi untuk ditampilkan di pop-up Lihat Struk
        $detailItems = DB::table('detil_transaksis')
            ->join('produks', 'detil_transaksis.produk_id', '=', 'produks.id')
            ->whereIn('detil_transaksis.transaksi_id', $transaksis->pluck('id'))
            ->select(
                'detil_transaksis.transaksi_id',
                'produks.nama_produk',
                'detil_transaksis.variasi',
                'detil_transaksis.qty',
                'detil_transaksis.subtotal'
            )
            ->get()
            ->groupBy('transaksi_id');

        $totalTunai = $transaksis->where('metode_pembayaran', 'Tunai')->sum('total_bayar');
        $totalQris = $transaksis->where('metode_pembayaran', 'QRIS')->sum('total_bayar');
        $totalKeepChange = $transaksis->sum('keep_change');
        $totalOmset = $transaksis->sum('total_bayar');
        $totalUangFisikLaci = $totalTunai + $totalKeepChange;

        return view('kasir.laporan', compact(
            'tanggal',
            'transaksis',
            'detailItems',
            'totalTunai',
            'totalQris',
            'totalKeepChange',
            'totalOmset',
            'totalUangFisikLaci'
        ));
    }
    //Menampilkan Export PDF Laporan Harian Format SRS (Khusus Admin)
    public function exportPdf(Request $request)
    {
        if (!Session::has('user_id') || !in_array(strtolower(Session::get('hak_akses')), ['admin', 'kasir'])) {
            return redirect('/laporan');
        }

        $tanggal = $request->tanggal ?? date('Y-m-d');

        $transaksis = DB::table('transaksis')
            ->whereDate('created_at', $tanggal)
            ->orderBy('created_at', 'asc')
            ->get();

        $totalTunai = $transaksis->where('metode_pembayaran', 'Tunai')->sum('total_bayar');
        $totalQris = $transaksis->where('metode_pembayaran', 'QRIS')->sum('total_bayar');
        $totalKeepChange = $transaksis->sum('keep_change');
        $totalOmset = $transaksis->sum('total_bayar');
        $totalUangFisikLaci = $totalTunai + $totalKeepChange;

        // Menangkap nominal uang fisik laci jika diisi Admin sebelum klik Export PDF
        $uangLaciAktual = $request->filled('uang_laci') ? (int) $request->uang_laci : null;
        $selisihLaci = $uangLaciAktual !== null ? ($uangLaciAktual - $totalUangFisikLaci) : null;

        $pdf = Pdf::loadView('kasir.laporan_pdf', compact(
            'tanggal',
            'transaksis',
            'totalTunai',
            'totalQris',
            'totalKeepChange',
            'totalOmset',
            'totalUangFisikLaci',
            'uangLaciAktual',
            'selisihLaci'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Penjualan-TibalGarden-' . $tanggal . '.pdf');
    }
}