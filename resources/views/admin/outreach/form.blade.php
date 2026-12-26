@extends('layouts.admin-panel')

@section('inventory')
@if ($kind === 'screens')
@php
    $viewOnly = $record && request('view') === 'yes';
    $title = $viewOnly ? 'Screen Details' : ($record ? 'Edit Screen' : 'Add Screen');
@endphp
<style>
.os-breadcrumb{font-size:13px;margin-bottom:10px}.os-breadcrumb span{padding:0 7px;color:#758199}
.os-title{display:flex;align-items:center;gap:13px}.os-title .inv-icon{width:57px;height:57px}
.os-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px}
.os-card{padding:0;overflow:hidden}.os-card h2{margin:0;background:#fceef1;color:#cc091b;padding:9px 14px;font-size:15px}
.os-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px 13px;padding:12px 14px}
.os-fields.os-bottom{grid-template-columns:repeat(3,minmax(0,1fr))}
.os-fields label{display:grid;gap:4px;font-size:12px;font-weight:700;min-width:0}
.os-fields b{color:#d80e21}.os-fields .inv-control{width:100%;min-width:0;min-height:34px;padding:6px 9px}
.os-fields textarea{resize:vertical}.os-total{font-size:16px;font-weight:800;background:#fcebf0;color:#14223b}
.os-map{grid-column:1/-1;justify-self:end;color:#d81324;border-color:#f5bdc5}
.os-upload{display:grid;grid-template-columns:1fr 1fr;gap:12px;padding:14px}
.os-preview,.os-drop{display:grid;place-items:center;min-height:150px;border:1px dashed #cfd9e9;border-radius:10px;background:#f6f8fc;color:#526280;text-align:center;overflow:hidden}
.os-preview img{width:100%;height:150px;object-fit:cover}.os-preview img[hidden]{display:none}
.os-drop{padding:9px;min-width:0}.os-drop input{width:100%;font-size:12px}.os-drop strong{color:#17233a}
.os-footer{display:flex;justify-content:flex-end;align-items:center;gap:10px;margin-top:13px}
@media(max-width:760px){.os-grid{grid-template-columns:1fr}}
@media(max-width:460px){.os-fields,.os-fields.os-bottom,.os-upload{grid-template-columns:1fr}}
</style>
<nav class="os-breadcrumb" aria-label="Breadcrumb">
    <a href="{{ route('outreach-dashboard.index') }}">Outreach</a><span aria-hidden="true">›</span>
    <a href="{{ route('outreach-dashboard.section', 'screens') }}">Screens</a><span aria-hidden="true">›</span><strong aria-current="page">{{ $title }}</strong>
</nav>
<div class="inv-head">
    <div class="os-title">
        <span class="inv-icon inv-sold"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true"><path d="M3 4h18v13H3zM12 17v4m-5 0h10"/></svg></span>
        <div><h1>{{ $title }}</h1>@unless ($record)<p>Register a new screen for outreach advertising and set its ad and revenue details.</p>@endunless</div>
    </div>
    @if ($viewOnly)<a class="inv-button inv-primary" href="{{ route('outreach-dashboard.edit', ['screens', $record->id]) }}">Edit Screen</a>@endif
</div>
<form id="outreach-screen-form" method="POST" enctype="multipart/form-data" action="{{ $record ? route('outreach-dashboard.update', ['screens', $record->id]) : route('outreach-dashboard.store', 'screens') }}">
    @csrf
    @if ($record) @method('PUT') @endif
    <fieldset @disabled($viewOnly)>
        <div class="os-grid">
            <section class="inv-card os-card">
                <h2>Outreach Details</h2>
                <div class="os-fields">
                    <label><span>Name <b>*</b></span><input class="inv-control" name="name" maxlength="255" value="{{ old('name', $record?->name) }}" required></label>
                    <label><span>Shop-Name</span><input class="inv-control" name="shop_name" maxlength="255" value="{{ old('shop_name', $record?->shop_name) }}"></label>
                    <label><span>Number</span><input class="inv-control" name="number" type="tel" maxlength="40" value="{{ old('number', \App\Support\ExcelRows::plainNumber($record?->number)) }}"></label>
                    <label><span>Address</span><textarea class="inv-control" name="address" maxlength="500">{{ old('address', $record?->address) }}</textarea></label>
                    <label><span>Product Name</span><select class="inv-control" name="product_id"><option value="">Select product</option><option value="__custom__" @selected(old('product_id') === '__custom__')>Custom</option>@foreach ($products as $product)<option value="{{ $product->id }}" @selected((string) old('product_id', $record?->product_id) === (string) $product->id)>{{ $product->sku ? $product->sku.' � '.$product->name : $product->name }}</option>@endforeach</select></label>
                    <label><span>Product Size</span><input class="inv-control" name="screen_size" maxlength="40" value="{{ old('screen_size', $record?->screen_size) }}" placeholder="Enter product size"></label>
                    <label><span>Quantity</span><input class="inv-control" name="quantity" type="number" min="1" max="2147483647" value="{{ old('quantity', $record?->quantity) }}"></label>
                    <label><span>Status <b>*</b></span><select name="status" class="inv-control" required>@foreach ($statuses as $status)<option value="{{ $status }}" @selected(old('status', $record?->status ?? 'Active') === $status)>{{ $status }}</option>@endforeach</select></label>

                    <label><span>Remarks</span><textarea class="inv-control" name="remarks" maxlength="3000" rows="3" placeholder="Enter follow-up remarks">{{ old("remarks", $record?->remarks) }}</textarea></label>
                </div>
            </section>
        </div>
    </fieldset>
    <div class="os-footer">
        <a class="inv-button" href="{{ route('outreach-dashboard.section', 'screens') }}">{{ $viewOnly ? 'Back' : 'Cancel' }}</a>
        @unless ($viewOnly)<button class="inv-button inv-primary">Save Screen</button>@endunless
    </div>
</form>
@else
@php
    $viewOnly = $record && request('view') === 'yes';
    $label = ['screens' => 'Screen', 'campaigns' => 'Campaign', 'advertisements' => 'Advertisement'][$kind];
@endphp
<div class="inv-head">
    <h1>{{ $viewOnly ? $label.' Details' : ($record ? 'Edit '.$label : 'Add '.$label) }}</h1>
    @if ($viewOnly)<a class="inv-button inv-primary" href="{{ route('outreach-dashboard.edit', [$kind, $record->id]) }}">Edit {{ $label }}</a>@endif
</div>
<section class="inv-card">
    <form method="POST" action="{{ $record ? route('outreach-dashboard.update', [$kind, $record->id]) : route('outreach-dashboard.store', $kind) }}">
        @csrf
        @if ($record) @method('PUT') @endif
        <fieldset @disabled($viewOnly)>
            <label class="inv-field">{{ $label }} Name<input class="inv-control" name="name" value="{{ old('name', $record?->name) }}" required maxlength="255"></label>
            @if ($kind === 'screens')
                <label class="inv-field">Screen Type
                    <select class="inv-control" name="type" required>
                        <option value="">Select type</option>
                        @foreach ($types as $type)<option @selected(old('type', $record?->type) === $type)>{{ $type }}</option>@endforeach
                    </select>
                </label>
                <label class="inv-field">Location<input class="inv-control" name="location" value="{{ old('location', $record?->location) }}" maxlength="255" required></label>
                <label class="inv-field">Price per Ad (₹)<input class="inv-control" type="number" min="0" max="9999999.99" step="0.01" name="amount" value="{{ old('amount', ($record?->price_paise ?? 0) / 100) }}" required></label>
            @elseif ($kind === 'campaigns')
                <label class="inv-field">Start Date<input type="date" class="inv-control" name="start_date" value="{{ old('start_date', $record?->start_date) }}" required></label>
                <label class="inv-field">End Date<input type="date" class="inv-control" name="end_date" value="{{ old('end_date', $record?->end_date) }}" required></label>
            @else
                <label class="inv-field">Screen
                    <select name="screen_id" class="inv-control" required>
                        <option value="">Select screen</option>
                        @foreach ($screens as $id => $name)<option value="{{ $id }}" @selected((string) old('screen_id', $record?->screen_id) === (string) $id)>{{ $name }}</option>@endforeach
                    </select>
                </label>
                <label class="inv-field">Campaign
                    <select name="campaign_id" class="inv-control">
                        <option value="">Select campaign</option>
                        @foreach ($campaigns as $id => $name)<option value="{{ $id }}" @selected((string) old('campaign_id', $record?->campaign_id) === (string) $id)>{{ $name }}</option>@endforeach
                    </select>
                </label>
                <label class="inv-field">Revenue (₹)<input class="inv-control" type="number" min="0" max="9999999.99" step="0.01" name="amount" value="{{ old('amount', ($record?->revenue_paise ?? 0) / 100) }}" required></label>
                <label class="inv-field">Revenue Date<input type="date" class="inv-control" name="revenue_date" value="{{ old('revenue_date', $record?->revenue_date) }}"></label>
                <label class="inv-field">Billing Status
                    <select class="inv-control" name="is_billed">
                        <option value="0" @selected(!(bool) old('is_billed', $record?->is_billed))>Pending</option>
                        <option value="1" @selected((bool) old('is_billed', $record?->is_billed))>Billed</option>
                    </select>
                </label>
            @endif
            <label class="inv-field">Status
                <select name="status" class="inv-control" required>
                    @foreach ($statuses as $status)<option @selected(old('status', $record?->status ?? ($kind === 'campaigns' ? 'Scheduled' : 'Active')) === $status)>{{ $status }}</option>@endforeach
                </select>
            </label>
        </fieldset>
        <div class="inv-actions" style="justify-content:flex-start">
            @unless ($viewOnly)<button class="inv-button inv-primary">Save {{ $label }}</button>@endunless
            <a class="inv-button" href="{{ route('outreach-dashboard.section', $kind) }}">{{ $viewOnly ? 'Back' : 'Cancel' }}</a>
        </div>
    </form>
</section>
@endif
@endsection
