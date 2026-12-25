@extends('layouts.admin-panel')

@if ($mode === 'list')
    {{-- Main All Screens list and its filters --}}
    @section('inventory')
{{-- Search filters and the complete screen list --}}

<style>
.screen-crumb{margin-bottom:7px;font-size:13px}.screen-crumb span{margin:0 7px;color:#66738a}
.screen-kpis{grid-template-columns:repeat(4,minmax(0,1fr))}
.screen-kpis .inv-kpi{background:linear-gradient(125deg,#fff,var(--inv-tint));min-height:77px}
.screen-filters{display:grid;grid-template-columns:minmax(175px,1.7fr) repeat(4,minmax(98px,1fr)) auto;gap:10px;align-items:end;margin-bottom:14px}
.screen-filters label{display:grid;gap:4px;min-width:0;font-size:12px;font-weight:700}
.screen-filters .inv-control{width:100%;min-width:0}
.screen-search{position:relative;display:block}.screen-search svg{position:absolute;left:12px;top:11px;color:#36465e;pointer-events:none}
.screen-search input{padding-left:35px;border-radius:20px;background:#fcfdff}
.screen-reset{border-color:#ef3241;color:#d41526}
.screen-grid .inv-table th,.screen-grid .inv-table td{padding:8px 10px}
.screen-grid .inv-table thead th{background:#f0f2f8}
.screen-grid .inv-table tr:last-child td{border-bottom:0}
.screen-view{display:inline-grid;place-items:center;border-radius:7px;padding:3px 8px;color:#df1022}.screen-view:hover{background:#ffeaee}.screen-actions{display:flex;align-items:center;justify-content:flex-end;gap:4px}.screen-actions .screen-action{display:inline-grid;place-items:center;width:30px;height:30px;border:0;border-radius:7px;background:transparent;color:#df1022}.screen-actions .screen-action:hover{background:#ffeaee}.screen-actions form{margin:0}
.screen-pages{margin-top:12px}
.screen-mobile-cards{display:none}
@media(max-width:1140px){.screen-filters{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:600px){.screen-kpis,.screen-filters{grid-template-columns:repeat(2,minmax(0,1fr))}.screen-search{grid-column:1/-1}.screen-grid>.inventory-desktop-table{display:none}.screen-mobile-cards{display:grid;gap:9px}.screen-mobile-card{min-width:0;padding:12px;border:1px solid #e3e8f1;border-radius:12px;background:#fff;box-shadow:0 2px 6px #1118270a}.screen-mobile-card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:10px}.screen-mobile-card-head strong,.screen-mobile-card-head div>span{display:block;overflow-wrap:anywhere}.screen-mobile-card-head strong{font-size:13px}.screen-mobile-card-head div>span{margin-top:2px;color:#536078;font-size:12px}.screen-mobile-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:8px 11px}.screen-mobile-grid small{display:block;margin-bottom:2px;color:#748097;font-size:9px;font-weight:700}.screen-mobile-grid span{display:block;overflow-wrap:anywhere;color:#243149;font-size:11px;line-height:1.35}.screen-mobile-actions{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:7px;margin-top:11px}.screen-mobile-actions a,.screen-mobile-actions button{display:flex;width:100%;min-height:34px;align-items:center;justify-content:center;border:1px solid #e1e6ef;border-radius:8px;background:#f8fafc;color:#35445d;font-size:11px;font-weight:650}.screen-mobile-actions form{margin:0}.screen-mobile-empty{padding:16px;border:1px solid #e3e8f1;border-radius:12px;background:white;text-align:center;color:#64748b}}

</style>

@php
    $labels = ['available' => 'Available', 'sold' => 'Sold', 'outreach' => 'Outreach', 'rental' => 'Rental', 'active' => 'Active', 'need_repair' => 'Need Repair'];
    $icons = [
        'available' => 'm12 2 10 6-10 6L2 8l10-6ZM2 12l10 6 10-6M2 16l10 6 10-6',
        'sold' => 'M2 3h3l3 13h11l3-9H6m3 13h.01m9 0h.01',
        'outreach' => 'M3 4h18v13H3zM12 17v4m-5 0h10',
        'rental' => 'M3 5h18v16H3zM3 10h18M8 2v6m8-6v6',
        'active' => 'M5 12h14m-7-7v14',
        'need_repair' => 'M12 8v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3l-7.6-13.1a2 2 0 0 0-3.4 0Z',
    ];

@endphp

<nav class="screen-crumb" aria-label="Breadcrumb">
<a href="{{ route('inventory.dashboard') }}">Inventory
</a>
<span aria-hidden="true">›
</span>
<strong aria-current="page">All Screens
</strong>
</nav>

<div class="inv-head">
    
<div>
<h1>All Screens (Stock Allocation)
</h1>
<p>Track every screen’s status, allocation and movement details.
</p>
</div>

</div>

<div class="inv-actions" style="justify-content:flex-end;margin:-5px 0 10px">
<form method="POST" action="{{ route('inventory.import') }}" enctype="multipart/form-data">
@csrf
<input class="sr-only" type="file" name="workbook" accept=".xls,.xlsx" required onchange="this.form.requestSubmit()">
<button class="inv-button screen-reset" type="button" onclick="this.previousElementSibling.click()">Import Excel</button>
</form>
<a class="inv-button screen-reset" href="{{ route('inventory.export', request()->query()) }}">Export Excel
</a>
</div>

<div class="inv-kpis screen-kpis">
    
@foreach ($labels as $status => $label)
        
<a class="inv-kpi inv-{{ $status }}" href="{{ route('inventory.screens', ['status' => $status]) }}">
            
<span class="inv-icon">
<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
<path d="{{ $icons[$status] }}"/>
</svg>
</span>
            
<span>
<strong>{{ number_format($counts[$status] ?? 0) }}
</strong>
<small>{{ $label }}
</small>
</span>
        
</a>
    
@endforeach

</div>

<form id="inventory-screen-filters" class="screen-filters" action="{{ route('inventory.screens') }}" method="GET">
    
<div class="screen-search">
        
<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
<circle cx="10.5" cy="10.5" r="6.5"/>
<path d="m16 16 5 5"/>
</svg>
        
<input type="search" name="q" value="{{ request()->string('q') }}" class="inv-control" aria-label="Search screens" placeholder="Search by Screen ID / Serial / Customer...">
    
</div>
    
<label>Product
        
<select name="product" class="inv-control" data-filter>
            
<option value="">All Products
</option>
            
@foreach ($products as $product)
<option value="{{ $product->id }}" @selected(request()->integer('product') === $product->id)>{{ $product->name }}
</option>
@endforeach
        
</select>
    
</label>
    
<label>Status
        
<select name="status" class="inv-control" data-filter>
            
<option value="">All Status
</option>
            
@foreach ($labels as $status => $label)
<option value="{{ $status }}" @selected(request('status') === $status)>{{ $label }}
</option>
@endforeach
        
</select>
    
</label>
    
<label>From Date
<input type="date" name="from" value="{{ request()->string('from') }}" class="inv-control" data-filter aria-label="Allocation from date">
</label>
    
<label>To Date
<input type="date" name="to" value="{{ request()->string('to') }}" class="inv-control" data-filter aria-label="Allocation to date">
</label>
    
<a class="inv-button screen-reset" href="{{ route('inventory.screens') }}">Reset
</a>
    
<button class="sr-only" type="submit">Apply filters
</button>
    
<noscript>
<button class="inv-button" type="submit">Apply filters
</button>
</noscript>

</form>

<section class="inv-card screen-grid" aria-label="Screens">
    
<div class="inv-table-wrap inventory-desktop-table">
        
<table class="inv-table">
            
<thead>
<tr>
<th>Screen No.
</th>
<th>Product Name
</th>
<th>Product Size
</th>
<th>Unit
</th>
<th>Supplier
</th>
<th>Purchase Date
</th>
<th>Received Date
</th>
<th>Location
</th>
<th>Last Updated
</th>
<th>Handling
</th>
<th>Status
</th>
<th>Remarks
</th>
<th class="inv-number">Actions
</th>
</tr>
</thead>
            
<tbody>
                
@forelse ($screens as $screen)
                    
<tr>
                        
<td class="whitespace-nowrap font-semibold">{{ $screen->code }}
</td>
                        
<td>{{ $screen->product->name }}
</td>
                        
<td>{{ $screen->product_size ?: '-' }}
</td>
                        
<td>{{ $screen->unit ?: 'Nos' }}
</td>
                        
<td>{{ $screen->stockLine?->receipt?->supplier ?: '-' }}
</td>
                        
<td>{{ $screen->stockLine?->receipt?->purchase_date?->format('d M Y') ?? '-' }}
</td>
                        
<td>{{ $screen->stockLine?->receipt?->received_date?->format('d M Y') ?? '-' }}
</td>
                        
<td>{{ $screen->location ?: '-' }}
</td>
                        
<td>{{ $screen->updated_at?->timezone('Asia/Kolkata')->format('d M Y') ?? '-' }}
</td>
                        
<td>{{ $screen->handling ?: '-' }}
</td>
                        
<td>
<span class="inv-pill inv-{{ $screen->status }}">{{ $labels[$screen->status] }}
</span>
</td>
                        
<td>{{ $screen->remarks ?: '-' }}
</td>
                        
<td class="inv-number">
<div class="screen-actions">
                            
<a class="screen-action" href="{{ route('inventory.show', $screen) }}" aria-label="View {{ $screen->product->name }}" title="View">
<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
<circle cx="12" cy="12" r="3"/>
</svg>
</a>
                            
<a class="screen-action" href="{{ route('inventory.edit', $screen) }}" aria-label="Edit {{ $screen->product->name }}" title="Edit">
<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
<path d="m15 5 4 4M4 20l4-.8L20 7a2.8 2.8 0 0 0-4-4L4.8 15.2 4 20Z"/>
</svg>
</a>
                            
<form method="POST" action="{{ route('inventory.destroy', $screen) }}" onsubmit="return confirm('Delete this inventory screen and its movement history?')">
@csrf 
@method('DELETE')
<button class="screen-action" type="submit" aria-label="Delete {{ $screen->product->name }}" title="Delete">
<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
<path d="M3 6h18M8 6V4h8v2m3 0-1 15H6L5 6m4 4v7m6-7v7"/>
</svg>
</button>
</form>
                        
</div>
</td>
                    
</tr>
                
@empty
                    
<tr>
<td colspan="13" class="inv-empty">No screens found.
</td>
</tr>
                
@endforelse
            
</tbody>
        
</table>
    
</div>
    
<div class="screen-mobile-cards">
        
@forelse ($screens as $screen)
            
<article class="screen-mobile-card">
                
<div class="screen-mobile-card-head">
                    
<div>
<strong>{{ $screen->code }}
</strong>
<span>{{ $screen->product->name }}
</span>
</div>
                    
<span class="inv-pill inv-{{ $screen->status }}">{{ $labels[$screen->status] }}
</span>
                
</div>
                
<div class="screen-mobile-grid">
                    
<div>
<small>PRODUCT SIZE
</small>
<span>{{ $screen->product_size ?: '—' }}
</span>
</div>
                    
<div>
<small>UNIT
</small>
<span>{{ $screen->unit ?: 'Nos' }}
</span>
</div>
                    
<div>
<small>SUPPLIER
</small>
<span>{{ $screen->stockLine?->receipt?->supplier ?: '—' }}
</span>
</div>
                    
<div>
<small>PURCHASE DATE
</small>
<span>{{ $screen->stockLine?->receipt?->purchase_date?->format('d M Y') ?? '—' }}
</span>
</div>
                    
<div>
<small>RECEIVED DATE
</small>
<span>{{ $screen->stockLine?->receipt?->received_date?->format('d M Y') ?? '—' }}
</span>
</div>
                    
<div>
<small>LOCATION
</small>
<span>{{ $screen->location ?: '—' }}
</span>
</div>
                    
<div>
<small>LAST UPDATED
</small>
<span>{{ $screen->updated_at?->timezone('Asia/Kolkata')->format('d M Y') ?? '—' }}
</span>
</div>
                    
<div>
<small>HANDLING
</small>
<span>{{ $screen->handling ?: '—' }}
</span>
</div>
                    
<div>
<small>REMARKS
</small>
<span>{{ $screen->remarks ?: '—' }}
</span>
</div>
                
</div>
                
<div class="screen-mobile-actions">
                    
<a href="{{ route('inventory.show', $screen) }}">View
</a>
                    
<a href="{{ route('inventory.edit', $screen) }}">Edit
</a>
                    
<form method="POST" action="{{ route('inventory.destroy', $screen) }}" onsubmit="return confirm('Delete this inventory screen and its movement history?')">
@csrf 
@method('DELETE')
<button type="submit">Delete
</button>
</form>
                
</div>
            
</article>
        
@empty
            
<p class="screen-mobile-empty">No screens found.
</p>
        
@endforelse
    
</div>

</section>

<div class="inv-card screen-pages">
    
@if ($screens->hasPages())
        {{ $screens->onEachSide(1)->links() }}
    
@elseif ($screens->count())
        
<span class="text-sm">Showing {{ $screens->firstItem() }} to {{ $screens->lastItem() }} of {{ $screens->total() }} screens
</span>
    
@else
        
<span class="text-sm">0 screens
</span>
    
@endif

</div>
    @endsection

    @section('scripts')
<script>
    const screenFilters = document.getElementById('inventory-screen-filters');
    screenFilters.querySelectorAll('[data-filter]').forEach((field) => {
        field.addEventListener('change', () => screenFilters.requestSubmit());
    });

</script>
    @endsection
@elseif ($mode === 'create')
    {{-- Add Stock form --}}
    @section('inventory')
<style>
.stock-wrap{display:grid;grid-template-columns:minmax(0,2.3fr) minmax(230px,1fr);gap:14px}
.stock-column{display:grid;align-content:start;gap:14px;min-width:0}
.stock-card{overflow:hidden;padding:0}
.stock-card h2{display:flex;align-items:center;gap:8px;margin:0;padding:9px 13px;background:#fceef1;color:#c9091a;font-size:14px}
.stock-body{padding:12px}
.stock-details{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px 12px}
.stock-field{display:grid;gap:4px;min-width:0;font-size:12px;font-weight:650}
.stock-field input,.stock-field select,.stock-field textarea,.stock-items select,.stock-items input{min-width:0;width:100%;min-height:32px;border:1px solid #dce3f0;border-radius:7px;padding:5px 8px;background:#fff;color:#17233a;font:inherit;font-size:12px}
.stock-field textarea{min-height:53px;resize:vertical}
.stock-field b,.stock-items b{color:#d31323}
.stock-crumb{margin-bottom:9px;font-size:13px}
.stock-crumb a{color:#3c4b63}.stock-crumb span{padding:0 6px}
.stock-heading{justify-content:flex-start;align-items:center;flex-wrap:nowrap}
.stock-heading .inv-icon{color:#e32433;background:#fce4e8}
.stock-items{font-size:12px;min-width:540px}
.stock-items td,.stock-items th{padding:4px}
.stock-items th:first-child{width:24px}.stock-items td:nth-child(2){width:37%}
.stock-items select,.stock-items input{min-width:62px}
.stock-items output{display:block;text-align:center;background:#fce9ed;padding:6px 8px;border-radius:6px;font-weight:750}
.stock-remove,.stock-add{border:1px solid #f9bbc3;border-radius:7px;color:#d40818;background:white;padding:5px 8px;font-size:12px;font-weight:700}
.stock-remove:disabled{opacity:.4}
.stock-add{margin-top:8px}
.stock-summary{display:grid;gap:3px;margin:0;font-size:13px}
.stock-summary div,.stock-grand{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:7px 9px}
.stock-summary div{border-bottom:1px solid #edf1f7}
.stock-summary dd{margin:0;font-weight:800}
.stock-summary div:last-child,.stock-grand{border:0;border-radius:7px;background:#fce9ed}
.stock-attachment{display:grid;place-items:center;gap:3px;margin-top:8px;padding:12px;border:1px dashed #c9d4e8;border-radius:8px;background:#f8faff;text-align:center}
.stock-attachment input{border:0;padding:4px;background:transparent}
.stock-footer{display:grid;grid-template-columns:minmax(0,2.3fr) minmax(230px,1fr);gap:14px;margin-top:14px}
.stock-footer .inv-actions{justify-content:flex-end}.stock-grand{justify-self:end;min-width:210px;font-size:13px;font-weight:700}.stock-grand strong{color:#ce0c1a;font-size:17px}
@media(max-width:980px){.stock-wrap,.stock-footer{grid-template-columns:1fr}.stock-grand{justify-self:stretch}}
@media(max-width:560px){.stock-details{grid-template-columns:1fr 1fr}}

</style>

@php
    $today = now('Asia/Kolkata')->toDateString();
    $rows = old('items') ?: [['unit' => 'Nos', 'quantity' => 1]];

@endphp

<nav class="stock-crumb" aria-label="Breadcrumb">
<a href="{{ route('inventory.dashboard') }}">Inventory
</a>
<span aria-hidden="true">›
</span>
<strong aria-current="page">Add Stock
</strong>
</nav>

<div class="inv-head stock-heading">
    
<span class="inv-icon">
<svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
<path d="m12 2 9 5v10l-9 5-9-5V7l9-5Zm-9 5 9 5 9-5m-9 5v10"/>
</svg>
</span>
    
<div>
<h1>Add Stock
</h1>
<p>Record new stock purchase or inward into inventory.
</p>
</div>

</div>

<form method="POST" action="{{ route('inventory.store') }}" enctype="multipart/form-data" id="stock-form">
    
@csrf
    
<div class="stock-wrap">
        
<div class="stock-column">
            
<section class="inv-card stock-card">
                
<h2>Stock Details
</h2>
                
<div class="stock-body stock-details">
                    
<label class="stock-field">
<span>Stock Type 
<b>*
</b>
</span>
                        
<select name="stock_type" required>
                            
@foreach (['Purchase', 'Inward'] as $type)
<option @selected(old('stock_type', 'Purchase') === $type)>{{ $type }}
</option>
@endforeach
                        
</select>
                    
</label>
                    
<label class="stock-field">
<span>Supplier Name 
<b>*
</b>
</span>
                        
<input name="supplier" list="stock-suppliers" value="{{ old('supplier') }}" placeholder="Enter supplier name" maxlength="160" required>
                        
<datalist id="stock-suppliers">
                            
@foreach ($suppliers as $supplier)
<option value="{{ $supplier }}">
</option>
@endforeach
                        
</datalist>
                    
</label>
                    
<label class="stock-field">
<span>Purchase Invoice No. 
<b>*
</b>
</span>
                        
<input name="invoice_number" value="{{ old('invoice_number') }}" placeholder="Enter invoice number" maxlength="100" required>
                    
</label>
                    
<label class="stock-field">
<span>Purchase Date 
<b>*
</b>
</span>
                        
<input type="date" name="purchase_date" value="{{ old('purchase_date', $today) }}" required>
                    
</label>
                    
<label class="stock-field">
<span>Received Date 
<b>*
</b>
</span>
                        
<input type="date" name="received_date" value="{{ old('received_date', $today) }}" max="{{ $today }}" required>
                    
</label>
                    
<label class="stock-field">Reference / GRN No.
                        
<input name="reference" value="{{ old('reference') }}" placeholder="Enter reference number" maxlength="100">
                    
</label>
                
</div>
            
</section>
            
<section class="inv-card stock-card">
                
<h2>Add Products
</h2>
                
<div class="stock-body">
                    
<div class="inv-table-wrap">
                        
<table class="inv-table stock-items">
                            
<thead>
<tr>
<th>#
</th>
<th>Screen No.
</th>
<th>Product (SKU / Model) 
<b>*
</b>
</th>
<th>Unit
</th>
<th>Quantity 
<b>*
</b>
</th>
<th>Unit Cost (₹) 
<b>*
</b>
</th>
<th>Total (₹)
</th>
<th>Action
</th>
</tr>
</thead>
                            
<tbody id="stock-rows">
                                
@foreach ($rows as $index => $row)
<tr data-index="{{ $index }}">
    
<td data-row-number>{{ is_numeric($index) ? $index + 1 : '' }}
</td>
    
<td>Auto after save
</td>
    
<td>
        
<select name="items[{{ $index }}][product_id]" data-stock-product aria-label="Product / Model" required>
            
<option value="">Select product
</option>
            
<option value="__custom__" @selected(($row['product_id'] ?? '') === '__custom__')>Custom
</option>
            
@foreach ($products as $product)
                
<option value="{{ $product->id }}" @selected((string) ($row['product_id'] ?? '') === (string) $product->id)>{{ $product->name }}{{ $product->sku ? ' · '.$product->sku : '' }}
</option>
            
@endforeach
        
</select>
        
<input name="items[{{ $index }}][product_custom]" data-stock-custom-product placeholder="Enter custom product" maxlength="255" value="{{ $row['product_custom'] ?? '' }}" 
@if(($row['product_id'] ?? '') !== '__custom__') hidden 
@endif>
    
</td>
    
<td>
<select name="items[{{ $index }}][unit]" aria-label="Unit">
<option value="Nos">Nos
</option>
</select>
</td>
    
<td>
<input name="items[{{ $index }}][quantity]" data-stock-quantity type="number" min="1" max="500" step="1" value="{{ $row['quantity'] ?? 1 }}" aria-label="Quantity" required>
</td>
    
<td>
<input name="items[{{ $index }}][unit_cost]" data-stock-cost type="number" min="0" max="9999999.99" step="0.01" value="{{ $row['unit_cost'] ?? '' }}" aria-label="Unit cost in rupees" required>
</td>
    
<td>
<output aria-label="Line total">₹0.00
</output>
</td>
    
<td>
<button class="stock-remove" type="button" data-remove-stock aria-label="Remove product" title="Remove product">
        
<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
<path d="M3 6h18M9 6V3h6v3m4 0-1 14H6L5 6m5 4v6m4-6v6"/>
</svg>
    
</button>
</td>

</tr>
@endforeach
                            
</tbody>
                        
</table>
                    
</div>
                    
<button type="button" class="stock-add" id="stock-add-row">＋ Add Product
</button>
                
</div>
            
</section>
        
</div>
        
<div class="stock-column">
            
<section class="inv-card stock-card">
                
<h2>Purchase Summary
</h2>
                
<div class="stock-body">
                    
<dl class="stock-summary">
                        
<div>
<dt>Total Items
</dt>
<dd id="stock-total-items">0
</dd>
</div>
                        
<div>
<dt>Total Quantity
</dt>
<dd id="stock-total-quantity">0
</dd>
</div>
                        
<div>
<dt>Total Value
</dt>
<dd id="stock-total-value">₹0.00
</dd>
</div>
                    
</dl>
                
</div>
            
</section>
            
<section class="inv-card stock-card">
                
<h2>Additional Details
</h2>
                
<div class="stock-body">
                    
<label class="stock-field">Remarks (Optional)
                        
<textarea name="remarks" maxlength="3000" placeholder="Enter remarks (e.g., batch, warranty, etc.)">{{ old('remarks') }}
</textarea>
                    
</label>
                    
<label class="stock-field stock-attachment">
                        
<span>Attach Document (Optional)
</span>
<span>Upload Invoice / GRN
</span>
                        
<input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png">
                        
<small>PDF, JPG, PNG (Max 5 MB)
</small>
                    
</label>
                
</div>
            
</section>
        
</div>
    
</div>
    
<div class="stock-footer">
        
<div class="stock-grand">Grand Total 
<strong id="stock-grand-total">₹0.00
</strong>
</div>
        
<div class="inv-actions">
            
<a class="inv-button" href="{{ route('inventory.dashboard') }}">Cancel
</a>
            
<button class="inv-button inv-primary" type="submit">Save Stock
</button>
        
</div>
    
</div>

</form>

<template id="stock-row-template">
<tr data-index="{{ $index }}">
    
<td data-row-number>{{ is_numeric($index) ? $index + 1 : '' }}
</td>
    
<td>Auto after save
</td>
    
<td>
        
<select name="items[{{ $index }}][product_id]" data-stock-product aria-label="Product / Model" required>
            
<option value="">Select product
</option>
            
<option value="__custom__" @selected(($row['product_id'] ?? '') === '__custom__')>Custom
</option>
            
@foreach ($products as $product)
                
<option value="{{ $product->id }}" @selected((string) ($row['product_id'] ?? '') === (string) $product->id)>{{ $product->name }}{{ $product->sku ? ' · '.$product->sku : '' }}
</option>
            
@endforeach
        
</select>
        
<input name="items[{{ $index }}][product_custom]" data-stock-custom-product placeholder="Enter custom product" maxlength="255" value="{{ $row['product_custom'] ?? '' }}" 
@if(($row['product_id'] ?? '') !== '__custom__') hidden 
@endif>
    
</td>
    
<td>
<select name="items[{{ $index }}][unit]" aria-label="Unit">
<option value="Nos">Nos
</option>
</select>
</td>
    
<td>
<input name="items[{{ $index }}][quantity]" data-stock-quantity type="number" min="1" max="500" step="1" value="{{ $row['quantity'] ?? 1 }}" aria-label="Quantity" required>
</td>
    
<td>
<input name="items[{{ $index }}][unit_cost]" data-stock-cost type="number" min="0" max="9999999.99" step="0.01" value="{{ $row['unit_cost'] ?? '' }}" aria-label="Unit cost in rupees" required>
</td>
    
<td>
<output aria-label="Line total">₹0.00
</output>
</td>
    
<td>
<button class="stock-remove" type="button" data-remove-stock aria-label="Remove product" title="Remove product">
        
<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
<path d="M3 6h18M9 6V3h6v3m4 0-1 14H6L5 6m5 4v6m4-6v6"/>
</svg>
    
</button>
</td>

</tr>
</template>
    @endsection

    @section('scripts')
<script>
    const stockRows = document.getElementById('stock-rows');
    const addStockRow = document.getElementById('stock-add-row');
    const stockTemplate = document.getElementById('stock-row-template');
    const formatStockCost = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' });
    let nextStockIndex = Math.max(-1, ...Array.from(stockRows.children, (row) => Number(row.dataset.index))) + 1;

    function updateStockTotals() {
        let items = 0;
        let quantity = 0;
        let totalPaise = 0;
        const rows = Array.from(stockRows.children);
        rows.forEach((row, index) => {
            row.querySelector('[data-row-number]').textContent = index + 1;
            row.querySelector('[data-remove-stock]').disabled = rows.length === 1;
            const selected = row.querySelector('[data-stock-product]').value !== '';
            const units = Number(row.querySelector('[data-stock-quantity]').value) || 0;
            const costPaise = Math.round((Number(row.querySelector('[data-stock-cost]').value) || 0) * 100);
            const subtotal = selected ? units * costPaise : 0;
            row.querySelector('output').textContent = formatStockCost.format(subtotal / 100);
            if (selected) {
                items++;
                quantity += units;
                totalPaise += subtotal;
            }
        });
        document.getElementById('stock-total-items').textContent = items;
        document.getElementById('stock-total-quantity').textContent = quantity;
        document.getElementById('stock-total-value').textContent = formatStockCost.format(totalPaise / 100);
        document.getElementById('stock-grand-total').textContent = formatStockCost.format(totalPaise / 100);
        addStockRow.disabled = rows.length >= 50;
    }

    addStockRow.addEventListener('click', () => {
        const row = stockTemplate.content.firstElementChild.cloneNode(true);
        row.dataset.index = nextStockIndex;
        row.querySelectorAll('[name]').forEach((field) => {
            field.name = field.name.replace('[INDEX]', '[' + nextStockIndex + ']');
        });
        nextStockIndex++;
        stockRows.append(row);
        row.querySelector('[data-stock-product]').focus();
        updateStockTotals();
    });
    stockRows.addEventListener('click', (event) => {
        const button = event.target.closest('[data-remove-stock]');
        if (button && stockRows.children.length > 1) {
            button.closest('tr').remove();
            addStockRow.focus();
            updateStockTotals();
        }
    });
    stockRows.addEventListener('input', updateStockTotals);
    stockRows.addEventListener('change', (event) => {
        if (event.target.matches('[data-stock-product]')) {
            const custom = event.target.closest('tr').querySelector('[data-stock-custom-product]');
            custom.hidden = event.target.value !== '__custom__';
            if (!custom.hidden) custom.focus();
        }
        updateStockTotals();
    });
    document.getElementById('stock-form').addEventListener('submit', (event) => {
        for (const row of stockRows.children) {
            const product = row.querySelector('[data-stock-product]');
            const custom = row.querySelector('[data-stock-custom-product]');
            if (product.value === '__custom__' && !custom.value.trim()) {
                event.preventDefault();
                custom.setCustomValidity('Enter a custom product name.');
                custom.reportValidity();
                custom.focus();
                return;
            }
            custom.setCustomValidity('');
        }
    });
    stockRows.addEventListener('input', (event) => {
        if (event.target.matches('[data-stock-custom-product]')) event.target.setCustomValidity('');
    });
    updateStockTotals();

</script>
    @endsection
@elseif ($mode === 'edit')
    {{-- Edit one screen --}}
    @section('inventory')
<div class="inv-head">
    
<div>
<h1>{{ $screen->code }}
</h1>
<p>{{ $screen->product->name }}
</p>
</div>
    
<div class="inv-actions">
<a class="inv-button" href="{{ route('inventory.show', $screen) }}">View Screen
</a>
<a class="inv-button" href="{{ route('inventory.screens') }}">Back to All Screens
</a>
</div>

</div>

<div class="inv-grid">
    
<section class="inv-card">
        
<h2>Screen Allocation
</h2>
        
<form method="POST" action="{{ route('inventory.update', $screen) }}">
            
@csrf
            
@method('PATCH')
            
<label class="inv-field">Screen No.
                
<input class="inv-control" value="{{ $screen->code }}" readonly>
            
</label>
            
<label class="inv-field">Product Name
                
<select class="inv-control" name="product_id" id="inventory-product-select" required>
                    
<option value="">Select product
</option>
                    
<option value="__custom__" @selected(old('product_id') === '__custom__')>Custom
</option>
                    
@foreach ($products as $product)
                        
<option value="{{ $product->id }}" @selected((string) old('product_id', $screen->product_id) === (string) $product->id)>{{ $product->name }}
</option>
                    
@endforeach
                
</select>
                
<input class="inv-control" name="product_custom" id="inventory-product-custom" maxlength="255" placeholder="Enter custom product" value="{{ old('product_custom') }}" 
@if(old('product_id') !== '__custom__') hidden 
@endif>
            
</label>
            
<label class="inv-field">Product Size
                
<input class="inv-control" name="product_size" maxlength="100" value="{{ old('product_size', $screen->product_size) }}" placeholder="Enter product size">
            
</label>
            
<label class="inv-field">Unit
                
<input class="inv-control" name="unit" maxlength="30" value="{{ old('unit', $screen->unit ?? 'Nos') }}" required>
            
</label>
            
<label class="inv-field">Last Updated
                
<input class="inv-control" value="{{ $screen->updated_at?->timezone('Asia/Kolkata')->format('d M Y') ?? '-' }}" readonly>
            
</label>
            
<label class="inv-field">Supplier
                
<input class="inv-control" value="{{ $screen->stockLine?->receipt?->supplier ?: '-' }}" readonly>
            
</label>
            
<label class="inv-field">Purchase Date
                
<input class="inv-control" value="{{ $screen->stockLine?->receipt?->purchase_date?->format('d M Y') ?? '-' }}" readonly>
            
</label>
            
<label class="inv-field">Received Date
                
<input class="inv-control" value="{{ $screen->stockLine?->receipt?->received_date?->format('d M Y') ?? '-' }}" readonly>
            
</label>
            
<label class="inv-field">Location
                
<input class="inv-control" name="location" maxlength="255" value="{{ old('location', $screen->location) }}">
            
</label>
            
<label class="inv-field">Handling
                
<input class="inv-control" name="handling" maxlength="255" value="{{ old('handling', $screen->handling) }}">
            
</label>
            
<label class="inv-field">Remarks
                
<textarea class="inv-control" name="remarks" maxlength="5000">{{ old('remarks', $screen->remarks) }}
</textarea>
            
</label>
            
<label class="inv-field">Status
                
<select class="inv-control" name="status" required>
                    
@foreach (\App\Models\InventoryScreen::STATUSES as $status => $label)
                        
<option value="{{ $status }}" @selected(old('status', $screen->status) === $status)>{{ $label }}
</option>
                    
@endforeach
                
</select>
            
</label>
            
<button class="inv-button inv-primary">Save Screen
</button>
        
</form>
    
</section>
    
<section class="inv-card">
        
<h2>Stock Movement
</h2>
        
<div class="inv-table-wrap">
    
<table class="inv-table">
        
<thead>
<tr>
<th>Date
</th>
<th>Screen ID
</th>
<th>Movement
</th>
<th class="inv-number">Qty
</th>
</tr>
</thead>
        
<tbody>
            
@forelse ($movements as $movement)
                
<tr>
                    
<td>{{ $movement->recorded_at->copy()->timezone('Asia/Kolkata')->format('d M Y') }}
</td>
                    
<td>{{ $movement->screen->code }}
</td>
                    
<td>
<span class="inv-pill inv-{{ $movement->to_status }}">{{ $movement->from_status === null ? 'Stock In' : \App\Models\InventoryScreen::STATUSES[$movement->to_status] }}
</span>
</td>
                    
<td class="inv-number">1
</td>
                
</tr>
            
@empty
                
<tr>
<td colspan="4" class="inv-empty">No stock movements in this period.
</td>
</tr>
            
@endforelse
        
</tbody>
    
</table>

</div>
        
<div class="mt-4">{{ $movements->links() }}
</div>
    
</section>

</div>

<script>
    const inventoryProduct = document.getElementById('inventory-product-select');
    const inventoryCustomProduct = document.getElementById('inventory-product-custom');
    inventoryProduct.addEventListener('change', () => {
        inventoryCustomProduct.hidden = inventoryProduct.value !== '__custom__';
        if (!inventoryCustomProduct.hidden) inventoryCustomProduct.focus();
    });

</script>
    @endsection
@elseif ($mode === 'view')
    {{-- View one screen and its stock history --}}
    @section('inventory')
<div class="inv-head">
    
<div>
<h1>{{ $screen->product->name }}
</h1>
<p>{{ $screen->code }} · Inventory screen details
</p>
</div>
    
<div class="inv-actions">
        
<a class="inv-button inv-primary" href="{{ route('inventory.edit', $screen) }}">Edit
</a>
        
<a class="inv-button" href="{{ route('inventory.screens') }}">Back to Inventory
</a>
    
</div>

</div>

<section class="inv-card">
    
<div class="inv-table-wrap">
        
<table class="inv-table">
            
<thead>
<tr>
<th>Product Name
</th>
<th>Unit
</th>
<th>Location
</th>
<th>Last Updated
</th>
<th>Handling
</th>
<th>Status
</th>
<th>Remarks
</th>
</tr>
</thead>
            
<tbody>
<tr>
                
<td>{{ $screen->product->name }}
</td>
                
<td>Nos
</td>
                
<td>{{ $screen->location ?: '-' }}
</td>
                
<td>{{ $screen->updated_at?->timezone('Asia/Kolkata')->format('d M Y') ?? '-' }}
</td>
                
<td>{{ $screen->handling ?: '-' }}
</td>
                
<td>
<span class="inv-pill inv-{{ $screen->status }}">{{ \App\Models\InventoryScreen::STATUSES[$screen->status] }}
</span>
</td>
                
<td>{{ $screen->remarks ?: '-' }}
</td>
            
</tr>
</tbody>
        
</table>
    
</div>

</section>

<section class="inv-card mt-4">
    
<h2>Stock Movement
</h2>
    
<div class="inv-table-wrap">
    
<table class="inv-table">
        
<thead>
<tr>
<th>Date
</th>
<th>Screen ID
</th>
<th>Movement
</th>
<th class="inv-number">Qty
</th>
</tr>
</thead>
        
<tbody>
            
@forelse ($movements as $movement)
                
<tr>
                    
<td>{{ $movement->recorded_at->copy()->timezone('Asia/Kolkata')->format('d M Y') }}
</td>
                    
<td>{{ $movement->screen->code }}
</td>
                    
<td>
<span class="inv-pill inv-{{ $movement->to_status }}">{{ $movement->from_status === null ? 'Stock In' : \App\Models\InventoryScreen::STATUSES[$movement->to_status] }}
</span>
</td>
                    
<td class="inv-number">1
</td>
                
</tr>
            
@empty
                
<tr>
<td colspan="4" class="inv-empty">No stock movements in this period.
</td>
</tr>
            
@endforelse
        
</tbody>
    
</table>

</div>
    
<div class="mt-4">{{ $movements->links() }}
</div>

</section>
    @endsection
@elseif ($mode === 'movements')
    {{-- Stock movement list --}}
    @section('inventory')
<div class="inv-head">
<h1>Stock Movement
</h1>
<form action="{{ url()->current() }}" method="GET" class="inv-actions">
    
<select name="period" class="inv-control" aria-label="Stock movement period" onchange="this.form.submit()">
        
<option value="month" @selected(request('period', 'month') === 'month')>This Month
</option>
        
<option value="previous" @selected(request('period') === 'previous')>Last Month
</option>
        
<option value="all" @selected(request('period') === 'all')>All Time
</option>
    
</select>
    
<noscript>
<button class="inv-button">Apply
</button>
</noscript>

</form>
</div>

<section class="inv-card">
    
<div class="inv-table-wrap">
    
<table class="inv-table">
        
<thead>
<tr>
<th>Date
</th>
<th>Screen ID
</th>
<th>Movement
</th>
<th class="inv-number">Qty
</th>
</tr>
</thead>
        
<tbody>
            
@forelse ($movements as $movement)
                
<tr>
                    
<td>{{ $movement->recorded_at->copy()->timezone('Asia/Kolkata')->format('d M Y') }}
</td>
                    
<td>{{ $movement->screen->code }}
</td>
                    
<td>
<span class="inv-pill inv-{{ $movement->to_status }}">{{ $movement->from_status === null ? 'Stock In' : \App\Models\InventoryScreen::STATUSES[$movement->to_status] }}
</span>
</td>
                    
<td class="inv-number">1
</td>
                
</tr>
            
@empty
                
<tr>
<td colspan="4" class="inv-empty">No stock movements in this period.
</td>
</tr>
            
@endforelse
        
</tbody>
    
</table>

</div>
    
<div class="mt-4">{{ $movements->links() }}
</div>

</section>
    @endsection
@endif
