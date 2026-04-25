<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Sistem Peminjaman - @yield('title')</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @include('layouts.partials.sidebar')

    <div class="wrapper d-flex flex-column min-vh-100">
        @include('layouts.partials.header')

        <div class="body flex-grow-1">
            <div class="container-lg px-4">
                                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button class="btn-close" type="button" data-coreui-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button class="btn-close" type="button" data-coreui-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                @yield('content')
            </div>
        </div>

        @include('layouts.partials.footer')
    </div>

    <script src="{{ asset('vendors/@coreui/coreui/js/coreui.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>