<header class="navbar-custom px-4 py-3 d-flex justify-content-between align-items-center">

    <h5 class="mb-0 fw-semibold text-dark">
        @yield('page-title', 'Dashboard')
    </h5>

    <div class="d-flex align-items-center gap-3">

        <span class="text-muted small">
            {{ Auth::guard('admin')->user()->username
                ?? Auth::guard('siswa')->user()->nama }}
        </span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-danger">
                Logout
            </button>
        </form>

    </div>

</header>