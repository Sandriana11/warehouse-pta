<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stock In</title>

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

<div class="container-fluid py-4 px-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Stock In</h3>

            <p class="text-secondary mb-0">
                Riwayat penerimaan dan penambahan stok barang.
            </p>
        </div>

        <a
            href="{{ route('stock-ins.create') }}"
            class="btn btn-primary"
        >
            <i class="bi bi-plus-circle me-1"></i>
            Add Stock In
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i>
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form
                action="{{ route('stock-ins.index') }}"
                method="GET"
                class="row g-3"
            >
                <div class="col-md-5">
                    <label class="form-label">Search</label>

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Movement number, reference, item, or supplier"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Date From</label>

                    <input
                        type="date"
                        name="date_from"
                        class="form-control"
                        value="{{ request('date_from') }}"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Date To</label>

                    <input
                        type="date"
                        name="date_to"
                        class="form-control"
                        value="{{ request('date_to') }}"
                    >
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button
                        type="submit"
                        class="btn btn-dark w-100"
                        title="Apply filter"
                    >
                        <i class="bi bi-search"></i>
                    </button>
                </div>

                @if(
                    request()->filled('search') ||
                    request()->filled('date_from') ||
                    request()->filled('date_to')
                )
                    <div class="col-12">
                        <a
                            href="{{ route('stock-ins.index') }}"
                            class="btn btn-sm btn-outline-secondary"
                        >
                            <i class="bi bi-x-circle me-1"></i>
                            Reset Filter
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                    <tr>
                        <th class="px-3">No.</th>
                        <th>Movement Number</th>
                        <th>Date</th>
                        <th>Item</th>
                        <th>Supplier</th>
                        <th class="text-end">Quantity</th>
                        <th class="text-end">Stock Before</th>
                        <th class="text-end">Stock After</th>
                        <th>Created By</th>
                        <th>Documents</th>
                        <th class="text-center">Action</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($stockIns as $stockIn)
                        <tr>
                            <td class="px-3">
                                {{ $stockIns->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="fw-semibold">
                                    {{ $stockIn->movement_number }}
                                </span>

                                @if($stockIn->reference_number)
                                    <div class="small text-secondary">
                                        Ref: {{ $stockIn->reference_number }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                {{ optional($stockIn->movement_date)->format('d M Y') ?? '-' }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $stockIn->asset?->asset_name ?? '-' }}
                                </div>

                                <div class="small text-secondary">
                                    {{ $stockIn->asset?->asset_code ?? '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $stockIn->supplier?->name ?? '-' }}
                            </td>

                            <td class="text-end fw-semibold">
                                {{ number_format($stockIn->quantity) }}

                                @if($stockIn->asset?->unit)
                                    {{ $stockIn->asset->unit->name }}
                                @endif
                            </td>

                            <td class="text-end">
                                {{ number_format($stockIn->stock_before) }}
                            </td>

                            <td class="text-end text-success fw-bold">
                                {{ number_format($stockIn->stock_after) }}
                            </td>

                            <td>
                                {{ $stockIn->creator?->name ?? '-' }}
                            </td>

                            <td>@foreach($stockIn->documents as $doc)<a target="_blank" href="{{ route('stock-movement-documents.show',$doc) }}" class="btn btn-sm btn-outline-secondary me-1">{{ strtoupper($doc->document_type) }}</a>@endforeach</td>
                            <td class="text-center">
                                <a
                                    href="{{ route('stock-ins.show', $stockIn) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td
                                colspan="10"
                                class="text-center text-secondary py-5"
                            >
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada transaksi Stock In.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>
            </div>

        </div>

        @if($stockIns->hasPages())
            <div class="card-footer bg-white">
                {{ $stockIns->links() }}
            </div>
        @endif
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
