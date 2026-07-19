@extends('layouts.app')

@section('title', 'Bin Detail')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">
            {{ $bin->bin_name }}
        </h2>

        <p class="text-muted mb-0">
            Bin information and stored items
        </p>
    </div>

    <div>

        <a href="{{ route('bins.edit',$bin->id) }}"
           class="btn btn-warning text-white shadow-sm">

            <i class="bi bi-pencil"></i>

            Edit

        </a>

        <a href="{{ route('bins.index') }}"
           class="btn btn-light shadow-sm">

            <i class="bi bi-arrow-left"></i>

            Back

        </a>

    </div>

</div>


<div class="row">

    <div class="col-lg-4">

        <div class="dashboard-card">

            <h5 class="fw-bold mb-4">

                Bin Information

            </h5>

            <table class="table table-borderless">

                <tr>
                    <th width="40%">Bin Code</th>
                    <td>{{ $bin->bin_code }}</td>
                </tr>

                <tr>
                    <th>Bin Name</th>
                    <td>{{ $bin->bin_name }}</td>
                </tr>

                <tr>
                    <th>Rack</th>
                    <td>{{ $bin->rack->rack_name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Warehouse</th>
                    <td>{{ $bin->rack->warehouse->warehouse_name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Location</th>
                    <td>{{ $bin->rack->warehouse->location->name ?? '-' }}</td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>

                        @if($bin->is_active)

                            <span class="badge bg-success">
                                Active
                            </span>

                        @else

                            <span class="badge bg-danger">
                                Inactive
                            </span>

                        @endif

                    </td>
                </tr>

                <tr>
                    <th>Description</th>
                    <td>{{ $bin->description ?: '-' }}</td>
                </tr>

            </table>

        </div>

    </div>


    <div class="col-lg-8">

        <div class="dashboard-card">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fw-bold">

                    Stored Items

                </h5>

                <span class="badge bg-primary">

                    {{ $bin->assets->count() }}

                    Items

                </span>

            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                    <tr>

                        <th>Code</th>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Unit</th>
                        <th>Status</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($bin->assets as $asset)

                        <tr>

                            <td>

                                <a href="{{ route('assets.show',$asset->id) }}">

                                    {{ $asset->asset_code }}

                                </a>

                            </td>

                            <td>

                                {{ $asset->asset_name }}

                            </td>

                            <td>

                                {{ $asset->category->name ?? '-' }}

                            </td>

                            <td>

                                {{ $asset->current_stock }}

                            </td>

                            <td>

                                {{ $asset->unit->name ?? '-' }}

                            </td>

                            <td>

                                @if($asset->status=='active')

                                    <span class="badge bg-success">

                                        Active

                                    </span>

                                @else

                                    <span class="badge bg-secondary">

                                        {{ ucfirst($asset->status) }}

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center py-5">

                                No Item Stored

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection