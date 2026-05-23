<div class="top-navbar">

    <div>
        <h5 class="mb-0 fw-bold">
            @yield('title', 'Dashboard')
        </h5>
    </div>

    <div class="navbar-right d-flex align-items-center gap-3">

        {{-- Notification --}}
        <div class="dropdown">
            <button class="btn btn-light position-relative shadow-sm"
                    type="button"
                    data-bs-toggle="dropdown">
                <i class="bi bi-bell-fill"></i>

                <span id="notificationBadge"
                      class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    0
                </span>
            </button>

            <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="width:320px; border-radius:16px; overflow:hidden;">
                <div class="px-3 py-3 border-bottom">
                    <h6 class="fw-bold mb-0">Notifications</h6>
                    <small class="text-muted">System activity summary</small>
                </div>

                <div id="notificationList">
                    <div class="px-3 py-3 text-muted small">
                        Loading notifications...
                    </div>
                </div>
            </div>
        </div>

        {{-- Search --}}
        <div class="dropdown">
            <button class="btn btn-light shadow-sm"
                    type="button"
                    data-bs-toggle="dropdown">
                <i class="bi bi-search"></i>
            </button>

            <div class="dropdown-menu dropdown-menu-end shadow border-0 p-3" style="width:360px; border-radius:16px;">
                <form action="{{ route('dashboard') }}" method="GET">
                    <label class="form-label small text-muted">Search</label>

                    <div class="input-group">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search asset, ticket..."
                               value="{{ request('search') }}">

                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Profile --}}
        <div class="dropdown">
            <button class="btn d-flex align-items-center gap-2 border-0 bg-transparent"
                    type="button"
                    data-bs-toggle="dropdown">

                <div class="profile-circle d-flex align-items-center justify-content-center text-white fw-bold">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>

                <div class="text-start">
                    <div style="font-weight:600; font-size:14px; line-height:1.2;">
                        {{ Auth::user()->name ?? 'User' }}
                    </div>

                    <div style="font-size:12px; color:gray;">
                        <span class="badge bg-primary">
                            {{ ucwords(str_replace('_', ' ', Auth::user()->role ?? 'User')) }}
                        </span>
                    </div>
                </div>
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="width:260px; border-radius:16px; overflow:hidden;">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-bold">{{ Auth::user()->name ?? 'User' }}</div>
                    <small class="text-muted">{{ Auth::user()->email ?? '-' }}</small>
                </li>

                <li>
                    <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person me-2"></i> Profile
                    </a>
                </li>

                <li>
                    <a class="dropdown-item py-2" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form method="POST" action="{{ route('logout') }}" class="mb-0">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        fetch("{{ route('dashboard.notifications') }}")
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('notificationBadge');
                const list = document.getElementById('notificationList');

                badge.innerText = data.total ?? 0;

                if ((data.total ?? 0) <= 0) {
                    badge.style.display = 'none';
                }

                list.innerHTML = `
                    <div class="px-3 py-3 border-bottom">
                        <div class="fw-semibold">Ticket Baru</div>
                        <small class="text-muted">${data.ticket_baru ?? 0} ticket dibuat hari ini</small>
                    </div>

                    <div class="px-3 py-3 border-bottom">
                        <div class="fw-semibold">Asset Rusak</div>
                        <small class="text-muted">${data.asset_rusak ?? 0} asset butuh perhatian</small>
                    </div>

                    <div class="px-3 py-3 border-bottom">
                        <div class="fw-semibold">Maintenance Due</div>
                        <small class="text-muted">${data.maintenance_due ?? 0} maintenance jatuh tempo</small>
                    </div>

                    <div class="px-3 py-3">
                        <div class="fw-semibold">Warranty Expiring</div>
                        <small class="text-muted">${data.warranty_expiring ?? 0} warranty akan habis</small>
                    </div>
                `;
            });
    });
</script>