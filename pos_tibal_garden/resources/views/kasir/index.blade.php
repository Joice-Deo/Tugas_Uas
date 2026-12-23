@extends('layout.app')
@section('judul', 'Kasir POS - Tibal Garden')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Transaksi Kasir & Pembayaran</h1>

    <!-- POP-UP KONFIRMASI & STRUK DIGITAL -->
    @if(session('struk_data'))
        @php
            $trx = (object) session('struk_data')['transaksi'];
            $items = session('struk_data')['items'];
        @endphp

        <style>
            @keyframes popIn {
                from { transform: scale(0.9); opacity: 0; }
                to { transform: scale(1); opacity: 1; }
            }
            .popup-overlay-struk {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.55);
                z-index: 9999;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 15px;
            }
            .popup-box-struk {
                background: #fff;
                border-radius: 10px;
                width: 100%;
                max-width: 400px;
                max-height: 90vh;
                overflow-y: auto;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
                animation: popIn 0.2s ease-out;
            }
        </style>

        <div id="popup_struk_overlay" class="popup-overlay-struk" onclick="if(event.target === this) tutupPopupStruk()">
            <div class="popup-box-struk">

                <!-- Tahap 1: Pop-up Tanya Iya / Tidak -->
                <div id="step_konfirmasi" class="p-4 text-center">
                    <div class="text-success mb-2" style="font-size: 46px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h5 class="font-weight-bold text-gray-800 mb-1">Transaksi Berhasil Disimpan!</h5>
                    <p class="text-muted mb-4">Apakah ingin menampilkan struk transaksi?</p>
                    <div class="d-flex justify-content-center">
                        <button type="button" class="btn btn-success px-4 mr-2" onclick="tampilkanStruk()">
                            Iya
                        </button>
                        <button type="button" class="btn btn-secondary px-4" onclick="tutupPopupStruk()">
                            Tidak
                        </button>
                    </div>
                </div>

                <!-- Tahap 2: Pop-up Struk Digital (Muncul jika klik "Iya", tanpa cetak/PDF) -->
                <div id="step_struk" class="p-4" style="display: none; font-family: monospace;">
                    <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
                        <div class="text-center w-100">
                            <h5 class="font-weight-bold mb-0">TIBAL GARDEN CAFÉ</h5>
                            <small>Struk Pembayaran Digital</small>
                        </div>
                        <button type="button" class="close ml-2" aria-label="Close" onclick="tutupPopupStruk()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="small mb-2">
                        <div>Kode      : {{ $trx->kode_pesanan }}</div>
                        <div>Waktu     : {{ date('d-m-Y H:i', strtotime($trx->created_at)) }} WIB</div>
                        <div>Kasir     : {{ Session::get('nama') }}</div>
                        <div>Pelanggan : {{ $trx->nama_pelanggan }}</div>
                        <div>Metode    : {{ $trx->metode_pembayaran }}</div>
                    </div>

                    <hr class="my-2">

                    <table class="table table-borderless table-sm small mb-2">
                        <tbody>
                            @foreach($items as $row)
                            @php $item = (object) $row; @endphp
                            <tr>
                                <td class="p-0">
                                    {{ $item->nama_produk }}
                                    @if(!empty($item->variasi) && $item->variasi != '-')
                                        ({{ $item->variasi }})
                                    @endif
                                    x{{ $item->qty ?? $item->jumlah ?? 1 }}
                                </td>
                                <td class="p-0 text-right">Rp {{ number_format($item->subtotal) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <hr class="my-2">

                    <div class="small">
                        <div class="d-flex justify-content-between font-weight-bold">
                            <span>Total Bayar</span>
                            <span>Rp {{ number_format($trx->total_bayar) }}</span>
                        </div>
                        @if($trx->metode_pembayaran == 'Tunai')
                            <div class="d-flex justify-content-between">
                                <span>Uang Diterima</span>
                                <span>Rp {{ number_format($trx->uang_diterima) }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Kembalian</span>
                                <span>Rp {{ number_format($trx->kembalian) }}</span>
                            </div>
                        @endif
                        @if(($trx->keep_change ?? 0) > 0)
                            <div class="d-flex justify-content-between">
                                <span>Keep Change</span>
                                <span>Rp {{ number_format($trx->keep_change) }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="text-center border-top pt-3 mt-3">
                        <small class="d-block mb-3">Terima kasih telah berkunjung!</small>
                        <button type="button" class="btn btn-dark btn-sm btn-block" onclick="tutupPopupStruk()">
                            Tutup Struk
                        </button>
                    </div>
                </div>

            </div>
        </div>
    @endif
    <!-- AKHIR POP-UP STRUK -->

    <form action="{{ route('kasir.bayar') }}" method="POST" id="formTransaksi">
        @csrf
        <input type="hidden" id="csrf" value="{{ csrf_token() }}">

        <!-- Identitas Pelanggan -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label>Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" class="form-control" placeholder="Contoh: Budi " required>
                    </div>
                    <div class="col-md-6">
                        <label>Tanggal Transaksi</label>
                        <input type="text" class="form-control" value="{{ date('d-m-Y') }}" readonly>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cari Menu & Kustomisasi Variasi -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Pilih Menu & Kustomisasi Variasi</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Cari Menu (Ketik Nama)</label>
                        <input type="text" id="cariproduk" class="form-control" placeholder="Ketik: Kopi / Nasi / Matcha...">
                        <input type="hidden" id="produk_id">
                        <input type="hidden" id="nama_produk">
                        <input type="hidden" id="harga_produk">
                        <input type="hidden" id="stok_produk">
                    </div>
                    <div class="col-md-3 form-group">
                        <label>Variasi Menu </span></label>
                        <select id="variasi_produk" class="form-control">
                            <option value="-">- Tanpa Variasi -</option>
                            <option value="Ice">Ice (Minuman)</option>
                            <option value="Hot">Hot (Minuman)</option>
                            <option value="Tidak Pedas">Tidak Pedas (Makanan)</option>
                            <option value="Sedang">Sedang (Makanan)</option>
                            <option value="Pedas">Pedas (Makanan)</option>
                        </select>
                    </div>
                    <div class="col-md-2 form-group">
                        <label>Jumlah (Qty)</label>
                        <input type="number" id="qty_produk" class="form-control" value="1" min="1">
                    </div>
                    <div class="col-md-3 form-group d-flex align-items-end">
                        <button type="button" id="tambah_keranjang" class="btn btn-info btn-block">
                            <i class="fas fa-cart-plus"></i> Tambah Keranjang
                        </button>
                    </div>
                </div>

                <!-- Tabel Keranjang Dinamis -->
                <table class="table table-bordered mt-3">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama Menu</th>
                            <th>Variasi</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="keranjang"></tbody>
                </table>
            </div>
        </div>

        <!-- Proses Pembayaran Tunai / QRIS & Keep Change -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Proses Pembayaran</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 form-group">
                        <label>Total Tagihan (Rp)</label>
                        <input type="number" name="total_bayar" id="total_bayar" class="form-control font-weight-bold text-primary" value="0" readonly>
                    </div>
                    <div class="col-md-4 form-group">
                        <label>Metode Pembayaran</label>
                        <select name="metode_pembayaran" id="metode_pembayaran" class="form-control">
                            <option value="Tunai">Tunai (Cash)</option>
                            
                        </select>
                    </div>
                    <div class="col-md-4 form-group" id="box_tunai">
                        <label>Uang Tunai Diterima (Rp)</label>
                        <input type="number" name="uang_diterima" id="uang_diterima" class="form-control" value="0">
                    </div>
                </div>

                <!-- Input Kembalian & Keep Change (Muncul saat Tunai) -->
                <div class="row" id="box_kembalian">
                    <div class="col-md-4 form-group">
                        <label>Kembalian Otomatis (Rp)</label>
                        <input type="number" name="kembalian" id="kembalian" class="form-control font-weight-bold text-success" value="0" readonly>
                    </div>
                    <div class="col-md-5 form-group">
                        <label>Status Uang Kembalian (Keep Change)</label>
                        <select name="status_kembalian" class="form-control">
                            <option value="diambil">Diambil Pelanggan</option>
                            <option value="keep_change">Tidak Diambil (Masuk Pendapatan Lain-lain)</option>
                        </select>
                    </div>
                </div>

                <!-- Info QRIS (Muncul saat pilih QRIS) -->
                <div class="alert alert-info" id="box_qris" style="display:none;">
                    <strong>Pembayaran QRIS:</strong> Tampilkan QR Code Tibal Garden ke pelanggan, lalu klik tombol konfirmasi lunas setelah saldo masuk.
                </div>

                <button type="submit" class="btn btn-success btn-lg mt-2">
                    <i class="fas fa-check-circle"></i> Konfirmasi Lunas & Simpan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('page-script')
<script>
function tampilkanStruk() {
    document.getElementById('step_konfirmasi').style.display = 'none';
    document.getElementById('step_struk').style.display = 'block';
}

function tutupPopupStruk() {
    const overlay = document.getElementById('popup_struk_overlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
}

$(document).ready(function() {
    let grandTotal = 0;

    // 1. Autocomplete Pencarian Produk
    
    $("#cariproduk").autocomplete({
        minLength: 0,
        source: function(request, response) {
            $.ajax({
                url: "{{ route('kasir.produk') }}",
                type: 'post',
                dataType: "json",
                data: { _token: $("#csrf").val(), search: request.term },
                success: function(data) { response(data); }
            });
        },
        select: function(event, ui) {
            $('#cariproduk').val(ui.item.label);
            $('#produk_id').val(ui.item.value);
            $('#nama_produk').val(ui.item.nama);
            $('#harga_produk').val(ui.item.harga);
            $('#stok_produk').val(ui.item.stok);
            return false;
        }
    });

    /*}).focus(function() {
        $(this).autocomplete("search", "");
    });*/arguments

    // 2. Tambah Item ke Keranjang
    $('#tambah_keranjang').click(function() {
        let id      = $('#produk_id').val();
        let nama    = $('#nama_produk').val();
        let variasi = $('#variasi_produk').val();
        let harga   = parseInt($('#harga_produk').val());
        let stok    = parseInt($('#stok_produk').val());
        let qty     = parseInt($('#qty_produk').val());

        if (!id || qty <= 0) {
            alert('Silakan pilih menu terlebih dahulu!');
            return;
        }
        if (qty > stok) {
            alert('Stok tidak mencukupi! Sisa stok: ' + stok);
            return;
        }

        let subtotal = harga * qty;
        grandTotal += subtotal;
        $('#total_bayar').val(grandTotal);

        let baris = `
            <tr>
                <td><input type="hidden" name="produk_id[]" value="${id}">${nama}</td>
                <td><input type="text" name="variasi[]" class="form-control form-control-sm" value="${variasi}" readonly></td>
                <td>${harga}</td>
                <td><input type="number" name="qty[]" class="form-control form-control-sm" value="${qty}" readonly></td>
                <td><input type="number" name="subtotal[]" class="form-control form-control-sm" value="${subtotal}" readonly></td>
                <td><button type="button" class="btn btn-danger btn-sm hapus-baris" data-sub="${subtotal}">Hapus</button></td>
            </tr>
        `;
        $('#keranjang').append(baris);

        $('#cariproduk, #produk_id, #nama_produk, #harga_produk').val('');
        $('#qty_produk').val(1);
        hitungKembalian();
    });

    // Hapus baris dari keranjang
    $(document).on('click', '.hapus-baris', function() {
        grandTotal -= parseInt($(this).data('sub'));
        $('#total_bayar').val(grandTotal);
        $(this).closest('tr').remove();
        hitungKembalian();
    });

    // 3. Ganti Tampilan Tunai vs QRIS
    $('#metode_pembayaran').change(function() {
        if ($(this).val() == 'QRIS') {
            $('#box_tunai, #box_kembalian').hide();
            $('#box_qris').show();
        } else {
            $('#box_tunai, #box_kembalian').show();
            $('#box_qris').hide();
        }
    });

    // 4. Hitung Kembalian Otomatis
    $('#uang_diterima').on('keyup change', hitungKembalian);

    function hitungKembalian() {
        let total = parseInt($('#total_bayar').val()) || 0;
        let bayar = parseInt($('#uang_diterima').val()) || 0;
        let kembali = bayar - total;
        $('#kembalian').val(kembali >= 0 ? kembali : 0);
    }

    // Validasi sebelum kirim pembayaran
    $('#formTransaksi').submit(function(e) {
        let total  = parseInt($('#total_bayar').val()) || 0;
        let metode = $('#metode_pembayaran').val();
        let bayar  = parseInt($('#uang_diterima').val()) || 0;

        if (total <= 0) {
            alert('Keranjang pesanan masih kosong!');
            e.preventDefault();
        } else if (metode == 'Tunai' && bayar < total) {
            alert('Nominal uang tunai kurang dari total tagihan!');
            e.preventDefault();
        }
    });
});
</script>
@endpush