<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stock In Detail</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Stock In Detail</h3>

            <p class="text-secondary mb-0">
                {{ $stockIn->movement_number }}
            </p>
        </div>

        <a
            href="{{ route('stock-ins.index') }}"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                Transaction Information
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Movement Number
                    </small>

                    <span class="fw-bold">
                        {{ $stockIn->movement_number }}
                    </span>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Receipt Date
                    </small>

                    <span class="fw-semibold">
                        {{ $stockIn->movement_date
                            ? \Illuminate\Support\Carbon::parse($stockIn->movement_date)->format('d M Y')
                            : '-' }}
                    </span>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Reference Number
                    </small>

                    <span class="fw-semibold">
                        {{ $stockIn->reference_number ?? '-' }}
                    </span>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary d-block">
                        Item
                    </small>

                    <span class="fw-bold">
                        {{ $stockIn->asset?->asset_name ?? '-' }}
                    </span>

                    <div class="small text-secondary">
                        {{ $stockIn->asset?->asset_code ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3">
                    <small class="text-secondary d-block">
                        Category
                    </small>

                    <span class="fw-semibold">
                        {{ $stockIn->asset?->category?->name ?? '-' }}
                    </span>
                </div>

                <div class="col-md-3">
                    <small class="text-secondary d-block">
                        Brand
                    </small>

                    <span class="fw-semibold">
                        {{ $stockIn->asset?->brand?->name ?? '-' }}
                    </span>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Quantity Received
                    </small>

                    <span class="fs-5 fw-bold text-primary">
                        {{ number_format($stockIn->quantity) }}

                        {{ $stockIn->asset?->unit?->name
                            ?? $stockIn->asset?->unit?->unit_name
                            ?? '' }}
                    </span>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Stock Before
                    </small>

                    <span class="fs-5 fw-semibold">
                        {{ number_format($stockIn->stock_before) }}
                    </span>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Stock After
                    </small>

                    <span class="fs-5 fw-bold text-success">
                        {{ number_format($stockIn->stock_after) }}
                    </span>
                </div>

            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">
                Additional Information
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Supplier
                    </small>

                    <span class="fw-semibold">
                        {{ $stockIn->supplier?->name ?? '-' }}
                    </span>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Location
                    </small>

                    <span class="fw-semibold">
                        {{ $stockIn->location?->name ?? '-' }}
                    </span>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Warehouse
                    </small>

                    <span class="fw-semibold">
                        {{ $stockIn->warehouse?->name ?? '-' }}
                    </span>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary d-block">
                        Purpose
                    </small>

                    <span>
                        {{ $stockIn->purpose ?? '-' }}
                    </span>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary d-block">
                        Created By
                    </small>

                    <span>
                        {{ $stockIn->creator?->name ?? '-' }}
                    </span>
                </div>

                <div class="col-12">
                    <small class="text-secondary d-block">
                        Notes
                    </small>

                    <span>
                        {{ $stockIn->notes ?? '-' }}
                    </span>
                </div>

            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>