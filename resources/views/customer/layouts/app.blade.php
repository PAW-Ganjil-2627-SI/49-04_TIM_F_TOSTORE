
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ToStore') | ToStore</title>

    <link rel="stylesheet" href="{{ asset('css/customer.css') }}">
    @stack('styles')
</head>
<body>

    <header class="customer-navbar">
        <div class="navbar-container">

            <a href="{{ route('customer.dashboard') }}" class="customer-logo">
                ToStore
            </a>

            <div class="navbar-search" style="display: flex; align-items: center; gap: 8px;">
                <input
                    type="text"
                    placeholder="Cari produk di ToStore..."
                    style="flex: 1; min-width: 0;"
                >
                <button
                    type="button"
                    style="padding: 11px 18px; border: none; border-radius: 9px; background: #2879b8; color: white; font-size: 14px; font-weight: 700; cursor: pointer;"
                >
                    Cari
                </button>
            </div>

            <nav class="customer-nav">
                <a href="{{ route('customer.dashboard') }}">Beranda</a>
                <a href="{{ url('/produk') }}">Produk</a>
                <a href="{{ route('customer.cart.index') }}">Keranjang</a>
                @auth
                    <a href="{{ route('profil.index') }}">Profil</a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="navbar-logout">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}" class="navbar-register">
                        Daftar
                    </a>
                @endauth
            </nav>

        </div>
    </header>

    <main class="customer-main">
        @if(session('success'))
            <div class="customer-alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="customer-alert error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="customer-footer">
        <p>&copy; {{ date('Y') }} ToStore. All Rights Reserved.</p>
    </footer>

</body>
</html>
