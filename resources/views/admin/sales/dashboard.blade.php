@extends('layouts.admin-panel')

@section('inventory')
@php
    use App\Models\ScreenSale;

    $cards = [
        ['Screens Sold', number_format($totals->units), 'available', 'M3 4h18v13H3zM12 17v4m-5 0h10'],
        ['Total Sales Value', ScreenSale::money((int) $totals->value_paise), 'outreach', 'M3 4h18v13H3zM6 8h12M6 12h12m-6 5v4m-5 0h10'],
        ['Sales Orders', number_format($totals->orders), 'rental', 'M5 2h14v20H5zM8 7h8m-8 5h8m-8 5h5'],
        ['Payment Received', ScreenSale::money((int) $totals->paid), 'available', 'M4 6c0-2 16-2 16 0v12c0 3-16 3-16 0V6Zm0 0c0 3 16 3 16 0M4 10c0 3 16 3 16 0M4 14c0 3 16 3 16 0'],
        ['Pending Payment', ScreenSale::money((int) ($totals->value_paise - $totals->paid)), 'sold', 'M5 3h14M5 21h14M7 3v4l5 5-5 5v4M17 3v4l-5 5 5 5v4'],
    ];
    $colors = ['sales' => '#ff3039', 'outreach' => '#9429f3', 'rental' => '#1785ff'];
    $segments = [];
    $end = 0;
    foreach ($colors as $key => $color) {
        $start = $end;
        $end += $totals->units ? 100 * ($allocations[$key] ?? 0) / $totals->units : 0;
        $segments[] = "$color $start% $end%";
    }
    $segments[] = "#edf1f7 $end% 100%";
    $peak = max(5, ...array_values($monthly));
    $scale = (int) ceil($peak / 5) * 5;
@endphp
<style>
.sales-heading{display:flex;align-items:center;gap:12px}.sales-heading .inv-icon{background:#ffedef;color:#eb1623}
.sales-kpis .inv-kpi{background:linear-gradient(140deg,#fff,color-mix(in srgb,var(--inv-tint) 34%,white));min-height:82px}
.sales-kpis .inv-kpi strong{font-size:clamp(17px,1.8vw,29px);white-space:nowrap}
.sales-graphs{grid-template-columns:1.22fr 1fr}
.sales-plot{display:grid;grid-template-columns:32px 1fr;gap:6px;padding:13px 0 4px}
.sales-axis{display:flex;flex-direction:column;justify-content:space-between;height:157px;text-align:right;font-size:11px;color:#475569}
.sales-bars{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:clamp(6px,1.5vw,18px);height:157px;border-left:1px solid #cbd5e1;border-bottom:1px solid #cbd5e1;padding:0 8px;background:repeating-linear-gradient(to top,transparent 0,transparent calc(20% - 1px),#edf1f7 calc(20% - 1px),#edf1f7 20%)}
.sales-bar-cell{position:relative;display:flex;align-items:end;justify-content:center;min-width:0}
.sales-bar{position:relative;width:100%;border-radius:6px 6px 0 0;background:linear-gradient(#ffd8dc,#ffbfc6)}
.sales-bar-cell:last-child .sales-bar{background:linear-gradient(#ff333e,#f41b28)}
.sales-bar strong{position:absolute;left:50%;top:0;transform:translate(-50%,-100%);font-size:12px}
.sales-bar-cell small{position:absolute;top:100%;padding-top:5px;font-size:11px}
.sales-chart{padding:5px 0 13px}.sales-chart .inv-ring{width:clamp(115px,14vw,200px)}.sales-legend div{border:0}
.sales-eye{display:inline-grid;place-items:center;border-radius:7px;padding:4px 8px}.sales-eye:hover{background:#ffedef;color:#e51523}
.sales-main-table .inv-table th,.sales-main-table .inv-table td{padding:9px 10px}
.sales-mobile-cards{display:none}
@media(max-width:950px){.sales-graphs{grid-template-columns:1fr}}
@media(max-width:600px){.sales-graphs{display:none}.sales-kpis{display:flex;gap:8px;overflow-x:auto;margin-bottom:10px}.sales-kpis .inv-kpi{flex:0 0 145px;min-height:60px}.sales-main-table .sales-desktop-table{display:none}.sales-main-table .sales-mobile-cards{display:grid;gap:9px}.sales-mobile-card{min-width:0;padding:12px;border:1px solid #e3e8f1;border-radius:12px;background:#fff;box-shadow:0 2px 6px #1118270a}.sales-mobile-card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:10px}.sales-mobile-card-head strong,.sales-mobile-card-head div>span{display:block;overflow-wrap:anywhere}.sales-mobile-card-head strong{font-size:13px}.sales-mobile-card-head div>span{margin-top:2px;color:#536078;font-size:12px}.sales-mobile-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:8px 11px}.sales-mobile-grid small{display:block;margin-bottom:2px;color:#748097;font-size:9px;font-weight:700}.sales-mobile-grid span{display:block;overflow-wrap:anywhere;color:#243149;font-size:11px;line-height:1.35}.sales-mobile-actions{display:grid;grid-template-columns:1fr 1fr;gap:7px;margin-top:11px}.sales-mobile-actions a{display:flex;min-height:34px;align-items:center;justify-content:center;border:1px solid #e1e6ef;border-radius:8px;background:#f8fafc;color:#35445d;font-size:11px;font-weight:650}.sales-mobile-empty{padding:16px;text-align:center;color:#64748b}}
</style>
<div class="inv-head">
    <div class="sales-heading">
        <span class="inv-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h3l3 13h11l3-9H6m3 13h.01m9 0h.01"/></svg></span>
        <div><h1>Sales Management</h1><p>Manage screen sales, orders, invoices and payments.</p></div>
    </div>
    <div class="inv-actions">
        <form class="inv-actions" method="GET" action="{{ route('screen-sales.dashboard') }}">
            <select class="inv-control" name="period" aria-label="Sales period" onchange="this.form.submit()">
                <option value="month" @selected(request('period', 'month') === 'month')>This Month ({{ $currentMonth->format('M j') }} – {{ $currentMonth->copy()->endOfMonth()->format('M j, Y') }})</option>
                <option value="previous" @selected(request('period') === 'previous')>Last Month ({{ $currentMonth->copy()->subMonth()->format('M Y') }})</option>
                <option value="all" @selected(request('period') === 'all')>All Time</option>
            </select>
            <noscript><button class="inv-button">Apply</button></noscript>
        </form>
        <a class="inv-button inv-primary" href="{{ route('screen-sales.create') }}">＋ New Sale</a>
    </div>
</div>
<div class="inv-kpis sales-kpis">
    @foreach ($cards as [$label, $value, $color, $icon])
        <div class="inv-kpi inv-{{ $color }}">
            <span class="inv-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg></span>
            <span><strong>{{ $value }}</strong><small>{{ $label }}</small></span>
        </div>
    @endforeach
</div>
<div class="inv-grid sales-graphs">
    <section class="inv-card">
        <h2>Sales by Month</h2>
        <div class="sales-plot" role="group" aria-label="Screens sold in the six months through {{ $month->format('F Y') }}">
            <div class="sales-axis" aria-hidden="true">@for ($step = 5; $step >= 0; $step--)<span>{{ $scale * $step / 5 }}</span>@endfor</div>
            <div class="sales-bars">
                @foreach ($monthly as $label => $count)
                    <div class="sales-bar-cell"><div class="sales-bar" style="height:{{ 100 * $count / $scale }}%"><strong>{{ $count }}</strong></div><small>{{ $label }}</small></div>
                @endforeach
            </div>
        </div>
        <div aria-hidden="true" style="height:16px"></div>
    </section>
    <section class="inv-card">
        <h2>Sales by Allocation</h2>
        <div class="inv-chart sales-chart">
            <div class="inv-ring" style="background:conic-gradient({{ implode(', ', $segments) }})"><div><strong>{{ number_format($totals->units) }}</strong>Screens</div></div>
            <div class="inv-legend sales-legend">
                @foreach (ScreenSale::ALLOCATIONS as $key => $label)
                    @php $count = (int) ($allocations[$key] ?? 0); @endphp
                    <div style="--inv-color:{{ $colors[$key] }}"><i></i><span>{{ $label }}</span><strong>{{ number_format($count) }}</strong><span>({{ $totals->units ? round(100 * $count / $totals->units) : 0 }}%)</span></div>
                @endforeach
            </div>
        </div>
    </section>
</div>
<section class="inv-card sales-main-table">
    <div class="inv-card-head"><h2>Recent Sales Orders</h2><a href="{{ route('screen-sales.index') }}">View All Sales →</a></div>
    {{-- Recent sales table --}}
<div class="inv-table-wrap sales-desktop-table">
    <table class="inv-table">
        <thead><tr><th>Order No.</th><th>Customer / Company</th><th>Product / Size</th><th class="inv-number">Qty</th><th>Total Amount</th><th>Payment Status</th><th>Sale Date</th><th>Allocation</th><th class="inv-number">Actions</th></tr></thead>
        <tbody>
            @forelse ($sales as $sale)
                @php
                    $statusClass = ['Paid' => 'inv-available', 'Partial' => 'inv-rental', 'Pending' => 'inv-sold'][$sale->payment_status];
                    $allocationClass = ['sales' => 'inv-sold', 'outreach' => 'inv-outreach', 'rental' => 'inv-rental'][$sale->allocation];
                @endphp
                <tr>
                    <th scope="row">{{ $sale->order_number }}</th>
                    <td>{{ $sale->customer }}@if ($sale->invoice_number)<small class="block text-slate-500">{{ $sale->invoice_number }}</small>@endif</td>
                    <td>{{ $sale->product->name }}</td>
                    <td class="inv-number">{{ number_format($sale->quantity) }}</td>
                    <td>{{ \App\Models\ScreenSale::money($sale->total_paise) }}</td>
                    <td><span class="inv-pill {{ $statusClass }}" @if ($sale->payment_status === 'Partial') style="--inv-color:#a54e00;--inv-tint:#fff3de" @endif>{{ $sale->payment_status }}</span></td>
                    <td>{{ $sale->sale_date->format('d M Y') }}</td>
                    <td><span class="inv-pill {{ $allocationClass }}">{{ \App\Models\ScreenSale::ALLOCATIONS[$sale->allocation] }}</span></td>
                    <td class="inv-number"><a class="inline-block p-2 text-slate-900 hover:text-red-700" href="{{ route('screen-sales.show', $sale) }}" aria-label="View {{ $sale->order_number }}">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a></td>
                </tr>
            @empty
                <tr><td colspan="9" class="inv-empty">No sales orders found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="sales-mobile-cards">
    @forelse ($sales as $sale)
        <article class="sales-mobile-card">
            <div class="sales-mobile-card-head"><div><strong>{{ $sale->order_number }}</strong><span>{{ $sale->customer_name ?: $sale->customer }}</span></div><span class="inv-pill {{ $sale->payment_status === 'Paid' ? 'inv-available' : 'inv-sold' }}">{{ $sale->payment_status }}</span></div>
            <div class="sales-mobile-grid">
                <div><small>PRODUCT / SIZE</small><span>{{ $sale->product->name }}{{ $sale->screen_size ? ' / '.$sale->screen_size : '' }}</span></div>
                <div><small>QTY</small><span>{{ number_format($sale->quantity) }}</span></div>
                <div><small>TOTAL AMOUNT</small><span>{{ \App\Models\ScreenSale::money($sale->total_paise) }}</span></div>
                <div><small>SALE DATE</small><span>{{ $sale->sale_date->format('d M Y') }}</span></div>
            </div>
            <div class="sales-mobile-actions"><a href="{{ route('screen-sales.show', $sale) }}">View</a><a href="{{ route('screen-sales.edit', $sale) }}">Edit</a></div>
        </article>
    @empty
        <p class="sales-mobile-empty">No sales orders found.</p>
    @endforelse
</div>

</section>
@endsection
