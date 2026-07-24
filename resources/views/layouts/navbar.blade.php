<div class="top-navbar">

    <div class="navbar-heading d-flex align-items-center gap-3 min-w-0">
        <button type="button" id="sidebarToggle" class="sidebar-toggle-btn"
                aria-label="Toggle sidebar" aria-controls="warehouseSidebar"
                aria-expanded="true" title="Open/Close Sidebar">
            <i class="bi bi-list" aria-hidden="true"></i>
        </button>
        <div class="navbar-title-wrap">
            <h5 class="mb-0 fw-bold text-truncate">@yield('title', 'Dashboard')</h5>
            <small class="text-muted navbar-subtitle">Warehouse Management System</small>
        </div>
    </div>

    <div class="navbar-right d-flex align-items-center gap-3">

        {{-- Notification --}}
        <div class="dropdown">
            <button class="btn btn-light position-relative shadow-sm"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <i class="bi bi-bell-fill"></i>

                <span id="notificationBadge"
                      class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                      style="display:none;">
                    0
                </span>
            </button>

            <div class="dropdown-menu dropdown-menu-end shadow border-0 p-0"
                 style="width:360px; border-radius:16px; overflow:hidden;">

                <div class="px-3 py-3 border-bottom">
                    <h6 class="fw-bold mb-0">Notifications</h6>
                    <small class="text-muted">Warehouse activity summary</small>
                </div>

                <div id="notificationList">
                    <div class="px-3 py-3 text-muted small">
                        Loading notifications...
                    </div>
                </div>

                <div class="px-3 py-2 border-top bg-light text-end">
                    <a href="{{ route('borrowings.index') }}" class="small text-decoration-none">
                        View all borrowings
                    </a>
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
                               placeholder="Search item, borrowing..."
                               value="{{ request('search') }}">

                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Appearance --}}
        <button type="button" id="themeToggle" class="theme-toggle-btn"
                aria-label="Switch to Dark Logistics Mode" aria-pressed="false"
                title="Switch to Dark Logistics Mode">
            <i class="bi bi-moon-stars-fill" aria-hidden="true"></i>
        </button>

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
                        <i class="bi bi-person me-2"></i> My Profile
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

            const total = data.total ?? 0;
            badge.innerText = total;

            badge.style.display = total > 0 ? 'inline-block' : 'none';

            let html = '';

            if (data.latest_borrowings && data.latest_borrowings.length > 0) {
                html += `
                    <div class="px-3 py-2 bg-light border-bottom">
                        <small class="fw-bold text-muted text-uppercase">New Borrowing Requests</small>
                    </div>
                `;

                data.latest_borrowings.forEach(item => {
                    html += `
                        <a href="${item.url}" class="dropdown-item px-3 py-3 border-bottom">
                            <div class="d-flex justify-content-between gap-2">
                                <div class="fw-semibold text-truncate">
                                    ${item.borrowing_code}
                                </div>
                                <span class="badge ${item.status_badge}">
                                    ${item.status_label}
                                </span>
                            </div>

                            <div class="small text-dark text-truncate mt-1">
                                ${item.purpose}
                            </div>

                            <div class="small text-muted mt-1">
                                Requester: ${item.requester}
                            </div>

                            <div class="small text-muted">
                                Created: ${item.created_at}
                            </div>
                        </a>
                    `;
                });
            }

            html += `
                <a href="${data.borrowing_url ?? '{{ route('borrowings.index') }}'}" class="dropdown-item px-3 py-3 border-bottom">
                    <div class="fw-semibold">Borrowing Summary</div>
                    <small class="text-muted">${data.borrowing_pending ?? 0} pending request(s)</small>
                </a>

                <a href="${data.item_url ?? '{{ route('assets.index') }}'}" class="dropdown-item px-3 py-3 border-bottom">
                    <div class="fw-semibold">Item Stock</div>
                    <small class="text-muted">${data.low_stock ?? 0} item(s) require restock</small>
                </a>

                <a href="${data.stock_opname_url ?? '{{ route('stock-opnames.index') }}'}" class="dropdown-item px-3 py-3">
                    <div class="fw-semibold">Stock Opname</div>
                    <small class="text-muted">${data.stock_opname_issue ?? 0} stock opname issue(s)</small>
                </a>
            `;

            list.innerHTML = html;
        })
        .catch(() => {
            const list = document.getElementById('notificationList');
            list.innerHTML = `
                <div class="px-3 py-3 text-danger small">
                    Failed to load notifications.
                </div>
            `;
        });
});
</script>
