<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan & Closing - Tibal Garden Café</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #222; }
        .kop { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 15px; }
        .kop h2 { margin: 0; font-size: 18px; letter-spacing: 1px; }
        .kop p { margin: 3px 0; font-size: 11px; color: #555; }
        .info-table { width: 100%; margin-bottom: 15px; font-size: 11px; }
        .section-title { font-weight: bold; background-color: #f0f0f0; padding: 6px 8px; border-left: 4px solid #4e73df; margin-bottom: 8px; font-size: 12px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        table.data th, table.data td { border: 1px solid #999; padding: 6px 8px; }
        table.data th { background-color: #e9ecef; text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 35px; text-align: center; }
        .ttd-space { height: 60px; }
    </style>
</head>
<body>

    <div class="kop">
        <h2>TIBAL GARDEN CAFÉ</h2>
        <p>Sistem Informasi Point of Sale (POS) — Laporan Penjualan & Closing Harian</p>
    </div>

    <table class="info-table">
        <tr>
            <td width="20%"><strong>Periode Tanggal</strong></td>
            <td width="35%">: {{ date('d F Y', strtotime($tanggal)) }}</td>
            <td width="20%"><strong>Dicetak Oleh</strong></td>
            <td width="25%">: {{ Session::get('nama_user') ?? 'Admin Tibal' }}</td>
        </tr>
        <tr>
            <td><strong>Jumlah Transaksi</strong></td>
            <td>: {{ $transaksis->count() }} Struk</td>
            <td><strong>Waktu Cetak</strong></td>
            <td>: {{ date('d-m-Y H:i') }} WIB</td>
        </tr>
    </table>

    <div class="section-title">A. RINGKASAN REKAPITULASI PENDAPATAN & CLOSING LACI</div>
    <table class="data">
        <tr>
            <td width="65%">Pendapatan Penjualan Tunai (Cash)</td>
            <td width="35%" class="text-right">Rp {{ number_format($totalTunai) }}</td>
        </tr>
        <tr>
            <td>Pendapatan Penjualan Non-Tunai (QRIS)</td>
            <td class="text-right">Rp {{ number_format($totalQris) }}</td>
        </tr>
        <tr>
            <td>Pendapatan Lain-Lain (Keep Change Pelanggan)</td>
            <td class="text-right">Rp {{ number_format($totalKeepChange) }}</td>
        </tr>
        <tr style="background-color: #f8f9fc;">
            <td class="bold">Total Omset Penjualan Bersih</td>
            <td class="text-right bold">Rp {{ number_format($totalOmset) }}</td>
        </tr>
        <tr style="background-color: #eaecf4;">
            <td class="bold">Target Uang Fisik di Laci Kasir (Tunai + Keep Change)</td>
            <td class="text-right bold">Rp {{ number_format($totalUangFisikLaci) }}</td>
        </tr>
        @if($uangLaciAktual !== null)
        <tr>
            <td>Uang Fisik Aktual di Laci (Input Kasir/Admin)</td>
            <td class="text-right">Rp {{ number_format($uangLaciAktual) }}</td>
        </tr>
        <tr>
            <td class="bold">Selisih Kas ({{ $selisihLaci == 0 ? 'KLOP / SESUAI' : ($selisihLaci < 0 ? 'KURANG' : 'LEBIH') }})</td>
            <td class="text-right bold">Rp {{ number_format($selisihLaci) }}</td>
        </tr>
        @endif
    </table>

    <div class="section-title">B. RINCIAN TRANSAKSI PENJUALAN</div>
    <table class="data">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="12%">Waktu</th>
                <th width="20%">Kode Pesanan</th>
                <th width="23%">Pelanggan</th>
                <th width="12%" class="text-center">Metode</th>
                <th width="14%" class="text-right">Keep Change</th>
                <th width="14%" class="text-right">Total Bayar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $index => $trx)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ date('H:i', strtotime($trx->created_at)) }}</td>
                <td>{{ $trx->kode_pesanan }}</td>
                <td>{{ $trx->nama_pelanggan }}</td>
                <td class="text-center">{{ $trx->metode_pembayaran }}</td>
                <td class="text-right">Rp {{ number_format($trx->keep_change) }}</td>
                <td class="text-right">Rp {{ number_format($trx->total_bayar) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data transaksi pada tanggal ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd-table">
        <tr>
            <td width="50%">
                Disiapkan Oleh,<br><strong>Kasir Bertugas</strong>
                <div class="ttd-space"></div>
                ( ________________________ )
            </td>
            <td width="50%">
                Diperiksa & Disetujui Oleh,<br><strong>Admin / Owner Tibal Garden Café</strong>
                <div class="ttd-space"></div>
                ( <strong>{{ Session::get('nama_user') ?? 'Admin Tibal' }}</strong> )
            </td>
        </tr>
    </table>

</body>
</html>