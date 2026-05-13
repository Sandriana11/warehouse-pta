<div class="top-navbar">

    <div>
        <h5 class="mb-0 fw-bold">
            @yield('title', 'Dashboard')
        </h5>
    </div>

    <div class="navbar-right d-flex align-items-center gap-3">

        {{-- Notification --}}
        <button class="btn btn-light position-relative shadow-sm">
            <i class="bi bi-bell-fill"></i>

            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                3
            </span>
        </button>

        {{-- Search --}}
        <button class="btn btn-light shadow-sm">
            <i class="bi bi-search"></i>
        </button>

        {{-- Profile --}}
        <div class="d-flex align-items-center gap-2">

            <div class="profile-circle d-flex align-items-center justify-content-center text-white fw-bold">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div>
                <div style="font-weight:600; font-size:14px; line-height:1.2;">
                    {{ Auth::user()->name }}
                </div>

                <div style="font-size:12px; color:gray;">
                    <span class="badge bg-primary">
                        {{ ucwords(str_replace('_', ' ', Auth::user()->role)) }}
                    </span>
                </div>
            </div>

        </div>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}" class="mb-0">
            @csrf

            <button type="submit"
                    class="btn btn-light shadow-sm"
                    title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>

    </div>

</div>