@extends('layouts.app')
@section('title', 'Create Stock Transfer')
@section('content')
<div class="d-flex justify-content-between mb-4"><div><h2 class="fw-bold">Create Stock Transfer</h2><p class="text-muted">Move permanent stock between locations.</p></div><a href="{{ route('asset-transfers.index') }}" class="btn btn-light">Back</a></div>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="dashboard-card"><form id="transferForm" action="{{ route('asset-transfers.store') }}" method="POST" enctype="multipart/form-data">@csrf
<input type="hidden" name="request_token" value="{{ old('request_token', (string) \Illuminate\Support\Str::uuid()) }}">
<div class="row g-3">
    <div class="col-md-6"><label class="form-label">Asset *</label><select required name="asset_id" id="asset_id" class="form-select"><option value="">Select Asset</option>@foreach($assets as $asset)<option value="{{ $asset->id }}" data-name="{{ $asset->asset_name }}" data-stocks='@json($asset->locations->map(fn($l) => ["id"=>$l->id,"name"=>$l->name,"quantity"=>$l->pivot->quantity,"reserved"=>$l->pivot->reserved_quantity,"borrowed"=>$l->pivot->borrowed_quantity,"available"=>max(0,$l->pivot->quantity-$l->pivot->reserved_quantity-$l->pivot->borrowed_quantity)]))' @selected(old('asset_id') == $asset->id)>{{ $asset->asset_code }} - {{ $asset->asset_name }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">From Location *</label><select required name="from_location_id" id="from_location_id" class="form-select"><option value="">Select asset first</option></select></div>
    <div class="col-md-3"><label class="form-label">To Location *</label><select required name="to_location_id" id="to_location_id" class="form-select"><option value="">Select destination</option>@foreach($locations as $location)<option value="{{ $location->id }}" @selected(old('to_location_id') == $location->id)>{{ $location->name }}</option>@endforeach</select></div>
    <div class="col-12"><div class="alert alert-info mb-0" id="stockSummary">Select an asset and source location to view stock.</div></div>
    <div class="col-md-3"><label class="form-label">Transfer Quantity *</label><input required type="number" min="1" step="1" name="quantity" id="quantity" value="{{ old('quantity',1) }}" class="form-control"></div>
    <div class="col-md-3"><label class="form-label">Transfer Date *</label><input required type="date" name="transfer_date" value="{{ old('transfer_date',now()->toDateString()) }}" class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Reference Number</label><input name="reference_number" value="{{ old('reference_number') }}" class="form-control"></div>
    <div class="col-12"><label class="form-label">Reason *</label><textarea required name="reason" rows="3" class="form-control">{{ old('reason') }}</textarea></div>
    <div class="col-12"><label class="form-label">Attachment</label><input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" class="form-control"><small class="text-muted">PDF, JPG, JPEG, PNG; maximum 15 MB.</small></div>
    <div class="col-12"><button class="btn btn-primary"><i class="bi bi-arrow-left-right"></i> Complete Transfer</button></div>
</div></form></div>
@endsection
@push('scripts')<script>
document.addEventListener('DOMContentLoaded',()=>{const asset=document.getElementById('asset_id'),from=document.getElementById('from_location_id'),to=document.getElementById('to_location_id'),qty=document.getElementById('quantity'),summary=document.getElementById('stockSummary'),form=document.getElementById('transferForm');let stocks=[];
function load(){try{stocks=JSON.parse(asset.selectedOptions[0]?.dataset.stocks||'[]')}catch(e){stocks=[]}from.innerHTML='<option value="">Select source</option>'+stocks.filter(s=>s.available>0).map(s=>`<option value="${s.id}">${s.name}</option>`).join('');const old=@json(old('from_location_id'));if(old)from.value=String(old);show()}
function show(){const s=stocks.find(x=>String(x.id)===from.value);if(!s){summary.textContent='Select an asset and source location to view stock.';return}summary.textContent=`Physical: ${s.quantity} | Reserved: ${s.reserved} | Borrowed: ${s.borrowed} | Available: ${s.available} | Remaining after transfer: ${Math.max(0,s.available-Number(qty.value||0))}`;Array.from(to.options).forEach(o=>o.disabled=o.value===from.value)}
asset.addEventListener('change',load);from.addEventListener('change',show);qty.addEventListener('input',show);form.addEventListener('submit',e=>{const s=stocks.find(x=>String(x.id)===from.value),name=asset.selectedOptions[0]?.dataset.name;if(!s||!confirm(`Anda akan memindahkan ${qty.value} unit ${name} dari ${s.name} ke ${to.selectedOptions[0]?.text}. Lanjutkan?`))e.preventDefault()});load()});
</script>@endpush
