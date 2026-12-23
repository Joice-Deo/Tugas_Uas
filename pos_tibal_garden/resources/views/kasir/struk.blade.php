@extends('layout.app')
@section('judul', 'Struk Pembayaran')

@section('content')
<div class="container-fluid">
    <div class="alert alert-success">
        <strong>Transaksi Lunas!</strong> Simulasi Multi-Printer Routing: 2 Struk terkirim ke Printer Kasir/Bar & 1 Tiket Pesanan terkirim ke Printer Dapur.
    </div>

    <div class="card shadow mb-4 col-md-5 mx-auto">
        <div class="card-body">
            <h4 class="text-center font-weight-bold">TIBAL GARDEN CAFÉ</h4>
            <p class="text-center small mb-1">Kode Pesanan: <strong>{{ $transaksi->kode_pesanan }}</strong></p>
            <p class="text-center small">Pelanggan: {{ $transaksi->nama_pelanggan }} | {{ $transaksi->created_at }}</p>
            <hr>
            <table class="table table-sm table-borderless">
                @foreach($transaksi->detil as $item)
                <tr>
                    <td>{{ $item->nama_produk }} ({{ $item->pivot->variasi }}) x{{ $item->pivot->qty }}</td>
                    <td class="text-right">Rp {{ number_format($item->pivot->subtotal) }}</td>
                </tr>
                @endforeach
            </table>
            <hr>
            <p class="mb-1"><strong>Total Tagihan:</strong> Rp {{ number_format($transaksi->total_bayar) }}</p>
            <p class="mb-1"><strong>Metode Bayar:</strong> {{ $transaksi->metode_pembayaran }}</p>
            @if($transaksi->metode_pembayaran == 'Tunai')
                <p class="mb-1"><strong>Tunai Diterima:</strong> Rp {{ number_format($transaksi->uang_diterima) }}</p>
                <p class="mb-1"><strong>Kembalian:</strong> Rp {{ number_format($transaksi->kembalian) }}</p>
                @if($transaksi->keep_change > 0)
                    <p class="mb-1 text-info"><strong>Keep Change (Lain-lain):</strong> Rp {{ number_format($transaksi->keep_change) }}</p>
                @endif
            @endif
            <hr>
            <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="fas fa-print"></i> Cetak Struk</button>
            <a href="/kasir" class="btn btn-secondary btn-sm">Transaksi Baru</a>
        </div>
    </div>
</div>
@endsection