<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Pokémon Store')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
</head>
<body>

<div class="admin-wrapper">

    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <h4>POKÉMON STORE</h4>
            <span>ADMIN PANEL</span>
        </div>

        <div class="sidebar-menu">
            <p class="menu-label">MENU UTAMA</p>

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
               class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span>▦</span> Dashboard
            </a>

            <p class="menu-label mt-4">MANAJEMEN DATA</p>

            {{-- Produk --}}
            <a href="{{ route('admin.projects.index') }}"
               class="menu-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                <span>▣</span> Produk
            </a>

            {{-- Artikel / Berita --}}
            <a href="{{ route('admin.articles.index') }}"
               class="menu-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <span>▤</span> Artikel / Berita
            </a>

            {{-- Galeri --}}
            <a href="{{ route('admin.galleries.index') }}"
               class="menu-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                <span>▧</span> Galeri
            </a>

            {{-- Profil Perusahaan --}}
            <a href="{{ route('admin.company-profile.index') }}"
               class="menu-link {{ request()->routeIs('admin.company-profile.*') ? 'active' : '' }}">
                <span>▤</span> Profil Perusahaan
            </a>
        </div>

        <div class="sidebar-bottom">
            <a href="{{ url('/') }}" class="menu-link">
                ← Lihat Website
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-link">
                    ↪ Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <h5>Administrator</h5>
                <small>Pokémon Store Management System</small>
            </div>

            <div class="admin-profile">
                Admin
            </div>
        </header>

        <section class="admin-content">
            @yield('content')
        </section>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

{{-- jQuery --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

{{-- DataTables JS --}}
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

{{-- Script dari masing-masing halaman --}}
@stack('scripts')
@yield('scripts')

<script>
(function () {
    function blockPrint(event) {
        if ((event.ctrlKey || event.metaKey) &&
            event.key.toLowerCase() === 'p') {
            event.preventDefault();
            event.stopPropagation();
            event.stopImmediatePropagation();
            alert('Maaf, fitur cetak tidak diizinkan pada website ini.');
            return false;
        }
    }

    window.addEventListener('keydown', blockPrint, true);
})();
</script>
</body>
</html>