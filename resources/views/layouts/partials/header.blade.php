<header class="header header-sticky p-0 mb-4">
    <div class="container-fluid border-bottom px-4">
        <button class="header-toggler" type="button" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()" style="margin-inline-start: -14px;">
            <svg class="icon icon-lg">
                <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-menu') }}"></use>
            </svg>
        </button>
        
        <ul class="header-nav d-none d-lg-flex">
            <li class="nav-item"><a class="nav-link" href="{{ url('/dashboard') }}">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('peminjaman.index') }}">Peminjam</a></li>
        </ul>

        <ul class="header-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="#"><svg class="icon icon-lg"><use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-bell') }}"></use></svg></a></li>
        </ul>

        <ul class="header-nav">
            <li class="nav-item dropdown">
                <a class="nav-link py-0 pe-0" data-coreui-toggle="dropdown" href="#" role="button">
                    <div class="avatar avatar-md">
                        <img class="avatar-img" src="{{ asset('assets/img/avatars/8.jpg') }}" alt="user">
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end pt-0">
    <div class="dropdown-header bg-body-tertiary fw-semibold rounded-top mb-2">Akun</div>
    
    <a class="dropdown-item" href="{{ route('logout') }}" 
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <svg class="icon me-2">
            <use xlink:href="{{ asset('vendors/@coreui/icons/svg/free.svg#cil-account-logout') }}"></use>
        </svg> 
        Logout
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</div>
            </li>
        </ul>
    </div>
    
    <div class="container-fluid px-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item active"><span>@yield('title')</span></li>
            </ol>
        </nav>
    </div>
</header>