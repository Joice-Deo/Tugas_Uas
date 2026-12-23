<div class="sidebar-heading mt-3">Operasional</div>

<!-- Bagian Khusus Admin -->
@if(strtolower(Session::get('hak_akses')) == 'admin')


<li class="nav-item">
    <a class="nav-link" href="/produk">
        <i class="fas fa-fw fa-utensils"></i>
        <span>Master Menu & Stok</span>
    </a>
</li>

<hr class="sidebar-divider">
@endif


<li class="nav-item">
    <a class="nav-link" href="/kasir">
        <i class="fas fa-fw fa-cash-register"></i>
        <span>Transaksi Kasir</span>
    </a>
</li>

<li class="nav-item">
    <a class="nav-link" href="/laporan">
        <i class="fas fa-fw fa-file-invoice-dollar"></i>
        <span>Laporan & Closing</span>
    </a>
</li>

<hr class="sidebar-divider">

<li class="nav-item">
    <a class="nav-link" href="/logout">
        <i class="fas fa-fw fa-sign-out-alt"></i>
        <span>Logout</span>
    </a>
</li>