@extends('layout.app')
@section('judul', 'Laporan & Closing Kasir')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Laporan Penjualan & Closing Harian</h1>

    <!-- Filter Tanggal -->
    <form action="/laporan" method="GET" class="form-inline mb-4">
        <label class="mr-2">Pilih Tanggal:</label>
        <input type="date" name="tanggal" class="form-control mr-2" value="{{ $tanggal }}">
        <button type="submit" class="btn btn-primary">Tampilkan</button>

        @if(in_array(strtolower(Session::get('hak_akses')), ['admin', 'kasir']))
    <a href="/laporan/export-pdf?tanggal={{ $tanggal }}" id="btn_export_pdf" class="btn btn-danger ml-2">
        <i class="fas fa-file-pdf"></i> Export PDF
    </a>
@endif

        
    </form>

    

    <!-- Ringkasan Pendapatan -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-primary shadow py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase">Total Omset</div>
                    <div class="h5 mb-0 font-weight-bold">Rp {{ number_format($totalOmset) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-success shadow py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase">Pendapatan Tunai</div>
                    <div class="h5 mb-0 font-weight-bold">Rp {{ number_format($totalTunai) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-info shadow py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase">Pendapatan QRIS</div>
                    <div class="h5 mb-0 font-weight-bold">Rp {{ number_format($totalQris) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-left-warning shadow py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase">Keep Change (Lain-lain)</div>
                    <div class="h5 mb-0 font-weight-bold">Rp {{ number_format($totalKeepChange) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pencocokan Uang Fisik Laci Kasir (Closing Harian) -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pencocokan Closing Laci Kasir (Target Fisik Tunai + Keep Change: Rp {{ number_format($totalTunai + $totalKeepChange) }})</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label>Input Uang Fisik di Laci (Rp)</label>
                    <input type="number" id="uang_fisik" class="form-control" placeholder="Masukkan uang fisik laci...">
                </div>
                <div class="col-md-4">
                    <label>Selisih Kas</label>
                    <input type="text" id="selisih_kas" class="form-control font-weight-bold" readonly>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Transaksi -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Metode</th>
                        <th>Total Bayar</th>
                        <th>Keep Change</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksis as $t)
                    <tr>
                        <td>{{ $t->kode_pesanan }}</td>
                        <td>{{ $t->nama_pelanggan }}</td>
                        <td>{{ $t->metode_pembayaran }}</td>
                        <td>Rp {{ number_format($t->total_bayar) }}</td>
                        <td>Rp {{ number_format($t->keep_change) }}</td>
                        <td>
    <button type="button" class="btn btn-info btn-sm" onclick="bukaPopUpStruk({{ $t->id }})">
        Lihat Struk
    </button>
</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- POP-UP STRUK DIGITAL RIWAYAT TRANSAKSI -->
<style>
    .popup-overlay-laporan {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.55);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 15px;
    }
    .popup-box-laporan {
        background: #fff;
        border-radius: 10px;
        width: 100%;
        max-width: 400px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
    }
</style>

<div id="popup_laporan_overlay" class="popup-overlay-laporan" onclick="if(event.target === this) tutupPopUpStruk()">
    <div class="popup-box-laporan p-4" style="font-family: monospace;">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
            <div class="text-center w-100">
                <h5 class="font-weight-bold mb-0">TIBAL GARDEN CAFÉ</h5>
                <small>Struk Pembayaran Digital</small>
            </div>
            <button type="button" class="close ml-2" onclick="tutupPopUpStruk()">
                <span>&times;</span>
            </button>
        </div>

        <div class="small mb-2">
            <div>Kode      : <span id="pop_kode"></span></div>
            <div>Waktu     : <span id="pop_waktu"></span></div>
            <div>Kasir     : <span id="pop_kasir"></span></div>
            <div>Pelanggan : <span id="pop_pelanggan"></span></div>
            <div>Metode    : <span id="pop_metode"></span></div>
        </div>

        <hr class="my-2">

        <table class="table table-borderless table-sm small mb-2">
            <tbody id="pop_items"></tbody>
        </table>

        <hr class="my-2">

        <div class="small">
            <div class="d-flex justify-content-between font-weight-bold">
                <span>Total Bayar</span>
                <span id="pop_total"></span>
            </div>
            <div id="pop_baris_tunai">
                <div class="d-flex justify-content-between">
                    <span>Uang Diterima</span>
                    <span id="pop_diterima"></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Kembalian</span>
                    <span id="pop_kembalian"></span>
                </div>
            </div>
            <div id="pop_baris_keep" class="d-flex justify-content-between" style="display: none;">
                <span>Keep Change</span>
                <span id="pop_keep"></span>
            </div>
        </div>

        <div class="text-center border-top pt-3 mt-3">
            <small class="d-block mb-3">Terima kasih telah berkunjung!</small>
            <button type="button" class="btn btn-dark btn-sm btn-block" onclick="tutupPopUpStruk()">
                Tutup Struk
            </button>
        </div>
    </div>
</div>

<script>
    const daftarTransaksi = @json($transaksis->keyBy('id'));
    const daftarItemStruk = @json($detailItems);

    function formatAngka(num) {
        return Number(num || 0).toLocaleString('en-US');
    }

    function bukaPopUpStruk(id) {
        const trx = daftarTransaksi[id];
        const items = daftarItemStruk[id] || [];
        if (!trx) return;

        document.getElementById('pop_kode').innerText = trx.kode_pesanan;
        document.getElementById('pop_waktu').innerText = trx.created_at;
        document.getElementById('pop_kasir').innerText = trx.nama_kasir || '-';
        document.getElementById('pop_pelanggan').innerText = trx.nama_pelanggan;
        document.getElementById('pop_metode').innerText = trx.metode_pembayaran;

        let htmlItems = '';
        items.forEach(item => {
            const variasi = (item.variasi && item.variasi !== '-') ? ` (${item.variasi})` : '';
            htmlItems += `
                <tr>
                    <td class="p-0">${item.nama_produk}${variasi} x${item.qty}</td>
                    <td class="p-0 text-right">Rp ${formatAngka(item.subtotal)}</td>
                </tr>
            `;
        });
        document.getElementById('pop_items').innerHTML = htmlItems;

        document.getElementById('pop_total').innerText = 'Rp ' + formatAngka(trx.total_bayar);

        if (trx.metode_pembayaran === 'Tunai') {
            document.getElementById('pop_baris_tunai').style.display = 'block';
            document.getElementById('pop_diterima').innerText = 'Rp ' + formatAngka(trx.uang_diterima);
            document.getElementById('pop_kembalian').innerText = 'Rp ' + formatAngka(trx.kembalian);
        } else {
            document.getElementById('pop_baris_tunai').style.display = 'none';
        }

        if (Number(trx.keep_change) > 0) {
            document.getElementById('pop_baris_keep').style.display = 'flex';
            document.getElementById('pop_keep').innerText = 'Rp ' + formatAngka(trx.keep_change);
        } else {
            document.getElementById('pop_baris_keep').style.display = 'none';
        }

        document.getElementById('popup_laporan_overlay').style.display = 'flex';
    }

    function tutupPopUpStruk() {
        document.getElementById('popup_laporan_overlay').style.display = 'none';
    }
</script>
@endsection

@push('page-script')
<script>
$('#uang_fisik').on('keyup change', function() {
    let target = {{ $totalTunai + $totalKeepChange }};
    let fisik  = parseInt($(this).val()) || 0;
    let selisih = fisik - target;
    $('#selisih_kas').val('Rp ' + selisih.toLocaleString('id-ID') + (selisih === 0 ? ' (Sesuai)' : ' (Selisih)'));
});
</script>
@endpush