<div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
    <div class="sidebar-header border-bottom">
        <div class="sidebar-brand d-none d-md-flex">
            <svg class="sidebar-brand-full" width="30" height="30" style="fill: #3c4b64;">
                <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-leaf') }}"></use>
            </svg>
            <span class="sidebar-brand-full fw-bold ms-2" style="font-size: 1.2rem; letter-spacing: 1px;">E-BORROW</span>
            
            <svg class="sidebar-brand-narrow" width="30" height="30">
                <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-leaf') }}"></use>
            </svg>
        </div>
    </div>
    
    <ul class="sidebar-nav" data-coreui="navigation" data-simplebar="">
        <li class="nav-item">
            <a class="nav-link {{ Request::is('/') || Request::is('dashboard') ? 'active' : '' }}" href="/dashboard">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-speedometer') }}"></use>
                </svg> Dashboard
            </a>
        </li>
        
        <li class="nav-title">Manajemen Inventory</li>
        
        <li class="nav-item">
            <a class="nav-link {{ Request::is('barang*') ? 'active' : '' }}" href="/barang">
                <svg class="nav-icon">
                    <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-storage') }}"></use>
                </svg> Data Barang
            </a>
        </li>

        <li class="nav-title">Transaksi</li>
        
        <li class="nav-item">
            <a class="nav-link" href="{{ route('peminjaman.create') }}">
                <svg class="nav-icon"><use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-cart') }}"></use></svg>
                Peminjaman Baru
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('peminjaman.index') }}">
                <svg class="nav-icon"><use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-history') }}"></use></svg>
                Riwayat
            </a>
        </li>
    </ul>
</div>