<div class="sidebar">

    <div class="sidebar-title">
        AssetDesk
    </div>

    <ul class="sidebar-menu">

        {{-- DASHBOARD --}}
        <li>
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-fill"></i>
                Dashboard
            </a>
        </li>

        {{-- ASSET MANAGEMENT --}}
        @if(in_array(Auth::user()->role, ['super_admin', 'admin', 'it_support']))
            <li>
                <a href="{{ route('assets.index') }}"
                   class="{{ request()->routeIs('assets.*') ? 'active' : '' }}">
                    <i class="bi bi-pc-display"></i>
                    Asset Management
                </a>
            </li>
        @endif

        {{-- ASSET BORROWING --}}
        <li>
            <a href="{{ route('borrowings.index') }}"
               class="{{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-up-right"></i>
                Asset Borrowing
            </a>
        </li>

        {{-- HELPDESK --}}
        <li>
            <a href="{{ route('tickets.index') }}"
               class="{{ request()->routeIs('tickets.*') ? 'active' : '' }}">
                <i class="bi bi-ticket-detailed-fill"></i>
                Helpdesk Ticketing
            </a>
        </li>

        {{-- OPERATIONAL ASSET --}}
        @if(in_array(Auth::user()->role, ['super_admin', 'admin', 'it_support']))

            <li>
                <a href="{{ route('maintenances.index') }}"
                   class="{{ request()->routeIs('maintenances.*') ? 'active' : '' }}">
                    <i class="bi bi-tools"></i>
                    Maintenance
                </a>
            </li>

            <li>
                <a href="{{ route('asset-transfers.index') }}"
                   class="{{ request()->routeIs('asset-transfers.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i>
                    Asset Transfer
                </a>
            </li>

            <li>
                <a href="{{ route('stock-opnames.index') }}"
                   class="{{ request()->routeIs('stock-opnames.*') ? 'active' : '' }}">
                    <i class="bi bi-qr-code-scan"></i>
                    Stock Opname
                </a>
            </li>

        @endif

        {{-- ADMINISTRATOR --}}
        @if(in_array(Auth::user()->role, ['super_admin', 'admin']))

            <li>
                <a href="{{ route('reports.index') }}"
                   class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-fill"></i>
                    Reports & Analytics
                </a>
            </li>

            <li>
                <a href="{{ route('audit-logs.index') }}"
                   class="{{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    Audit Logs
                </a>
            </li>

            <li class="mt-4 px-3">
                <small class="text-secondary fw-semibold">
                    MASTER DATA
                </small>
            </li>

            <li>
                <a href="{{ route('categories.index') }}"
                   class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags-fill"></i>
                    Categories
                </a>
            </li>

            <li>
                <a href="{{ route('brands.index') }}"
                   class="{{ request()->routeIs('brands.*') ? 'active' : '' }}">
                    <i class="bi bi-building-fill"></i>
                    Brands
                </a>
            </li>

            <li>
                <a href="{{ route('departments.index') }}"
                   class="{{ request()->routeIs('departments.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3-fill"></i>
                    Departments
                </a>
            </li>

            <li>
                <a href="{{ route('divisions.index') }}"
                   class="{{ request()->routeIs('divisions.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-2-fill"></i>
                    Divisions
                </a>
            </li>

            <li>
                <a href="{{ route('job-titles.index') }}"
                   class="{{ request()->routeIs('job-titles.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge-fill"></i>
                    Job Titles
                </a>
            </li>

            <li>
                <a href="{{ route('locations.index') }}"
                   class="{{ request()->routeIs('locations.*') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt-fill"></i>
                    Locations
                </a>
            </li>

            <li>
                <a href="{{ route('users.index') }}"
                   class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i>
                    User Management
                </a>
            </li>

            <li>
                <a href="{{ route('vendors.index') }}"
                   class="{{ request()->routeIs('vendors.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i>
                    Vendors
                </a>
            </li>

        @endif

    </ul>

</div>