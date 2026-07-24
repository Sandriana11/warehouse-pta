@extends('layouts.app')

@section('title', 'Create Stock Opname')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2 class="fw-bold mb-1">Create Stock Opname</h2>

        <p class="text-muted mb-0">
            Perform physical asset verification
        </p>
    </div>

    <a href="{{ route('stock-opnames.index') }}"
       class="btn btn-light shadow-sm">

        <i class="bi bi-arrow-left"></i>

        Back

    </a>

</div>

@if ($errors->any())

    <div class="alert alert-danger">

        <strong>There are some errors:</strong>

        <ul class="mb-0 mt-2">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif

<div class="dashboard-card">

    <form action="{{ route('stock-opnames.store') }}"
          method="POST">

        @csrf

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Asset
            </label>

            <select name="asset_id" id="asset_id"
                    class="form-select"
                    required>

                <option value="">
                    Select Asset
                </option>

                @foreach($assets as $asset)

                    <option value="{{ $asset->id }}" data-locations='@json($asset->locations->map->only(["id", "name"]))'>

                        {{ $asset->asset_code }}
                        -
                        {{ $asset->asset_name }}

                        | {{ $asset->category->name ?? '-' }}

                        | {{ $asset->locations->pluck('name')->join(', ') ?: '-' }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="mb-4"><label class="form-label fw-semibold">Location</label><select required name="location_id" id="location_id" class="form-select @error('location_id') is-invalid @enderror"><option value="">Select asset first</option></select>@error('location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>

        <div class="mb-4"><label class="form-label fw-semibold">Actual Quantity</label><input required type="number" min="0" step="1" name="actual_quantity" value="{{ old('actual_quantity') }}" class="form-control @error('actual_quantity') is-invalid @enderror">@error('actual_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror<small class="text-muted">Expected stock is read from the selected location and the difference will be recorded as an adjustment.</small></div>

        <div class="row">

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Opname Date
                </label>

                <input type="date"
                       name="opname_date"
                       class="form-control"
                       value="{{ date('Y-m-d') }}"
                       required>

            </div>

            <div class="col-md-6 mb-4">

                <label class="form-label fw-semibold">
                    Physical Status
                </label>

                <select name="physical_status"
                        class="form-select"
                        required>

                    <option value="found">
                        Found
                    </option>

                    <option value="missing">
                        Missing
                    </option>

                    <option value="damaged">
                        Damaged
                    </option>

                </select>

            </div>

        </div>

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Condition Status
            </label>

            <select name="condition_status"
                    class="form-select"
                    required>

                <option value="good">
                    Good
                </option>

                <option value="minor_issue">
                    Minor Issue
                </option>

                <option value="damaged">
                    Damaged
                </option>

            </select>

        </div>

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Notes
            </label>

            <textarea name="notes"
                      class="form-control"
                      rows="4"
                      placeholder="Additional information"></textarea>

        </div>

        <button type="submit"
                class="btn btn-primary">

            <i class="bi bi-save"></i>

            Save Stock Opname

        </button>

    </form>

</div>

@endsection
@push('scripts')<script>document.addEventListener('DOMContentLoaded',()=>{const a=document.getElementById('asset_id'),l=document.getElementById('location_id'),old=@json(old('location_id'));function fill(){let x=[];try{x=JSON.parse(a.selectedOptions[0]?.dataset.locations||'[]')}catch(e){}l.innerHTML='<option value="">Select location</option>'+x.map(v=>`<option value="${v.id}">${v.name}</option>`).join('');if(old)l.value=String(old)}a.addEventListener('change',fill);fill()});</script>@endpush
