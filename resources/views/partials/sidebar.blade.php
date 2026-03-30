<aside class="sidebar d-none d-md-block">

    <div class="sidebar-brand">
        LABSCHOOL
    </div>

    <div class="p-3">

        <a href="{{ route('welcome') }}"
           class="sidebar-link {{ request()->routeIs('welcome') ? 'active' : '' }}">
             Dashboard
        </a>

        @if(Auth::guard('admin')->check())

        <a href="{{ route('akun.index') }}"
           class="sidebar-link {{ request()->routeIs('akun.*') ? 'active' : '' }}">
             Daftar Akun
        </a>

        <a href="{{ route('kategori.index') }}"
           class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
             Setel Kategori
        </a>

        <a href="{{ route('umpan.index') }}"
           class="sidebar-link {{ request()->routeIs('umpan.*') ? 'active' : '' }}">
             Umpan Balik
        </a>

        @endif

        @if(Auth::guard('siswa')->check())

        <a href="{{ route('input.index') }}"
           class="sidebar-link {{ request()->routeIs('input.*') ? 'active' : '' }}">
             Forum Aspirasi
        </a>

        @endif

        <a href="{{ route('histori.index') }}"
           class="sidebar-link {{ request()->routeIs('histori.*') ? 'active' : '' }}">
             Histori Aspirasi
        </a>

    </div>

</aside>