@extends('layouts.admin-panel')


@section('inventory')
{{-- Dashboard cards, distribution and recent stock movements --}}

@php
    $labels = \App\Models\InventoryScreen::STATUSES;
    $icons = [
        'total' => 'm12 2 9 5v10l-9 5-9-5V7l9-5Zm-9 5 9 5 9-5m-9 5v10',
        'available' => 'm12 2 10 6-10 6L2 8l10-6ZM2 12l10 6 10-6M2 16l10 6 10-6',
        'sold' => 'M2 3h3l3 13h11l3-9H6m3 13h.01m9 0h.01',
        'outreach' => 'M3 4h18v13H3zM12 17v4m-5 0h10',
        'rental' => 'M3 5h18v16H3zM3 10h18M8 2v6m8-6v6',
        'active' => 'M5 12h14m-7-7v14',
        'need_repair' => 'M12 8v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3l-7.6-13.1a2 2 0 0 0-3.4 0Z',
    ];
    $colors = ['available' => '#14b768', 'sold' => '#ff2933', 'outreach' => '#963eea', 'rental' => '#1483ff', 'active' => '#0f9f80', 'need_repair' => '#f08c00'];
    $segments = [];
    $end = 0;
    foreach ($counts as $status => $units) {
        $start = $end;
        $end += $total ? $units * 100 / $total : 0;
        $segments[] = "{$colors[$status]} $start% $end%";
    }
    $segments[] = "#edf1f7 $end% 100%";

@endphp

<style>.inv-active{--inv-color:#0f9f80;--inv-tint:#e8faf5}.inv-need_repair{--inv-color:#f08c00;--inv-tint:#fff3de}
</style>

<div class="inv-head">
    
<div>
<h1>Inventory Management
</h1>
<p>Track stock, sales, outreach and rental allocation of screens.
</p>
</div>
    
<div class="inv-actions">
        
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
        
<a class="inv-button inv-primary" href="{{ route('inventory.create') }}">＋ Add Stock
</a>
    
</div>

</div>

<div class="inv-kpis">
    
@foreach (['total' => 'Total Stock'] + $labels as $status => $label)
        
<a class="inv-kpi inv-{{ $status }}" href="{{ route('inventory.screens', $status === 'total' ? [] : ['status' => $status]) }}">
            
<span class="inv-icon">
<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
<path d="{{ $icons[$status] }}"/>
</svg>
</span>
            
<span>
<strong>{{ number_format($status === 'total' ? $total : $counts[$status]) }}
</strong>
<small>{{ $label }}
</small>
</span>
        
</a>
    
@endforeach

</div>

<div class="inv-grid">
    
<section class="inv-card">
        
<h2>Stock Distribution
</h2>
        
<div class="inv-chart">
            
<div class="inv-ring" style="background:conic-gradient({{ implode(', ', $segments) }})">
<div>
<strong>{{ number_format($total) }}
</strong>Units
</div>
</div>
            
<div class="inv-legend">
                
@foreach ($labels as $status => $label)
                    
<div class="inv-{{ $status }}">
<i>
</i>
<span>{{ $label }}
</span>
<strong>{{ number_format($counts[$status]) }}
</strong>
<span>({{ $total ? round($counts[$status] * 100 / $total) : 0 }}%)
</span>
</div>
                
@endforeach
            
</div>
        
</div>
    
</section>
    
<section class="inv-card">
        
<h2>Stock Summary
</h2>
        
<div class="inv-table-wrap">
            
<table class="inv-table">
                
<thead>
<tr>
<th>Type
</th>
<th class="inv-number">Units
</th>
<th class="inv-number">% of Total
</th>
</tr>
</thead>
                
<tbody>
                    
@foreach ($labels as $status => $label)
                        
<tr>
<th scope="row">
<span class="inv-pill inv-{{ $status }}">{{ $label }}
</span>
</th>
<td class="inv-number">{{ number_format($counts[$status]) }}
</td>
<td class="inv-number">{{ $total ? round($counts[$status] * 100 / $total) : 0 }}%
</td>
</tr>
                    
@endforeach
                
</tbody>
                
<tfoot>
<tr>
<th scope="row">Total Stock
</th>
<td class="inv-number">{{ number_format($total) }}
</td>
<td class="inv-number">{{ $total ? 100 : 0 }}%
</td>
</tr>
</tfoot>
            
</table>
        
</div>
    
</section>

</div>

<div class="inv-grid inv-grid-bottom">
    
<section class="inv-card">
        
<div class="inv-card-head">
<h2>Product-wise Stock Allocation
</h2>
<a href="{{ route('inventory.screens') }}">View All Screens →
</a>
</div>
        
<div class="inv-table-wrap">
            
<table class="inv-table">
                
<thead>
<tr>
<th>Product / Model
</th>
<th class="inv-number">Total Stock
</th>
<th class="inv-number">Available
</th>
<th class="inv-number">Sales
</th>
<th class="inv-number">Outreach
</th>
<th class="inv-number">Rental
</th>
</tr>
</thead>
                
<tbody>
                    
@forelse ($products as $product)
                        
<tr>
<th scope="row">{{ $product['name'] }}
</th>
<td class="inv-number">{{ number_format($product['total']) }}
</td>
                            
@foreach ($labels as $status => $label)
<td class="inv-number">
<span class="inv-pill inv-{{ $status }}">{{ number_format($product['counts'][$status] ?? 0) }}
</span>
</td>
@endforeach
                        
</tr>
                    
@empty
                        
<tr>
<td colspan="6" class="inv-empty">No screens in stock yet.
</td>
</tr>
                    
@endforelse
                
</tbody>
            
</table>
        
</div>
    
</section>
    
<section class="inv-card">
        
<div class="inv-card-head">
<h2>Recent Stock Movement
</h2>
<a href="{{ route('inventory.movements', ['period' => request('period', 'month')]) }}">View All →
</a>
</div>
        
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
    
</section>

</div>

@endsection
