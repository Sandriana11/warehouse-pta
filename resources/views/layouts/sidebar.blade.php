<aside class="sidebar" id="warehouseSidebar" aria-label="Main navigation">

    <div class="sidebar-title">
        Warehouse PTA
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

        {{-- WAREHOUSE OPERATIONS --}}
            <li class="mt-4 px-3">
                <small class="text-secondary fw-semibold">
                    WAREHOUSE OPERATIONS
                </small>
            </li>

            <li>
                <a href="{{ route('assets.index') }}"
                   class="{{ request()->routeIs('assets.*') ? 'active' : '' }}">

                    <i class="bi bi-box-seam"></i>
                    Items
                </a>
            </li>

            @if(Route::has('stock-ins.index'))
                <li>
                    <a href="{{ route('stock-ins.index') }}"
                       class="{{ request()->routeIs('stock-ins.*') ? 'active' : '' }}">

                        <i class="bi bi-box-arrow-in-down"></i>
                        Stock In
                    </a>
                </li>
            @endif

            <li><a href="{{ route('stock-outs.index') }}" class="{{ request()->routeIs('stock-outs.*') ? 'active' : '' }}"><i class="bi bi-box-arrow-up"></i> Stock Out</a></li>

            @if(in_array(auth()->user()->role, ['super_admin', 'admin']))
                <li><a href="{{ route('asset-transfers.index') }}" class="{{ request()->routeIs('asset-transfers.*') ? 'active' : '' }}"><i class="bi bi-arrow-left-right"></i> Stock Transfer</a></li>
            @endif

            <li>
                <a href="{{ route('stock-opnames.index') }}"
                   class="{{ request()->routeIs('stock-opnames.*') ? 'active' : '' }}">

                    <i class="bi bi-clipboard-check"></i>
                    Stock Opname
                </a>
            </li>

        {{-- BORROWING --}}
        <li>
            <a href="{{ route('borrowings.index') }}"
               class="{{ request()->routeIs('borrowings.*') ? 'active' : '' }}">

                <i class="bi bi-arrow-left-right"></i>
                Borrowing
            </a>
        </li>

        @if(in_array(auth()->user()->role, ['super_admin', 'admin']))

            {{-- REPORTING --}}
            <li class="mt-4 px-3">
                <small class="text-secondary fw-semibold">
                    REPORTING
                </small>
            </li>

            <li>
                <a href="{{ route('reports.index') }}"
                   class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">

                    <i class="bi bi-bar-chart-fill"></i>
                    Reports
                </a>
            </li>

            <li>
                <a href="{{ route('audit-logs.index') }}"
                   class="{{ request()->routeIs('audit-logs.*') ? 'active' : '' }}">

                    <i class="bi bi-clock-history"></i>
                    Audit Logs
                </a>
            </li>

            {{-- ITEM MASTER DATA --}}
            <li class="mt-4 px-3">
                <small class="text-secondary fw-semibold">
                    ITEM MASTER DATA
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

                    <i class="bi bi-award-fill"></i>
                    Brands
                </a>
            </li>

            <li>
                <a href="{{ route('vendors.index') }}"
                   class="{{ request()->routeIs('vendors.*') ? 'active' : '' }}">

                    <i class="bi bi-truck"></i>
                    Suppliers
                </a>
            </li>

            {{-- ORGANIZATION MASTER DATA --}}
            <li class="mt-4 px-3">
                <small class="text-secondary fw-semibold">
                    ORGANIZATION MASTER
                </small>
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

            {{-- STORAGE MASTER DATA --}}
            <li class="mt-4 px-3">
                <small class="text-secondary fw-semibold">
                    STORAGE MASTER
                </small>
            </li>

            <li>
                <a href="{{ route('locations.index') }}"
                   class="{{ request()->routeIs('locations.*') ? 'active' : '' }}">

                    <i class="bi bi-geo-alt-fill"></i>
                    Locations
                </a>
            </li>

            <li>
                <a href="{{ route('warehouses.index') }}"
                   class="{{ request()->routeIs('warehouses.*') ? 'active' : '' }}">

                    <i class="bi bi-building"></i>
                    Warehouses
                </a>
            </li>

            <li>
                <a href="{{ route('racks.index') }}"
                   class="{{ request()->routeIs('racks.*') ? 'active' : '' }}">

                    <i class="bi bi-layout-three-columns"></i>
                    Racks
                </a>
            </li>

            <li>
                <a href="{{ route('bins.index') }}"
                   class="{{ request()->routeIs('bins.*') ? 'active' : '' }}">

                    <i class="bi bi-box"></i>
                    Bins
                </a>
            </li>

            {{-- ADMINISTRATION --}}
            <li class="mt-4 px-3">
                <small class="text-secondary fw-semibold">
                    ADMINISTRATION
                </small>
            </li>

            <li>
                <a href="{{ route('users.index') }}"
                   class="{{ request()->routeIs('users.*') ? 'active' : '' }}">

                    <i class="bi bi-people-fill"></i>
                    User Management
                </a>
            </li>

        @endif

    </ul>

</aside>
