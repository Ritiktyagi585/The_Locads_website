@extends('layouts.admin-panel')

@section('inventory')
@php
    $icons = [
        'all' => 'M3 4h18v13H3zM12 17v4m-5 0h10',
        'active' => 'M3 5h18v16H3zM3 10h18M8 2v6m8-6v6m-9 6 3 3 5-5',
        'scheduled' => 'M3 5h18v16H3zM3 10h18M8 2v6m8-6v6m-8 6h.01m4 0h.01m4 0h.01m-8 4h.01m4 0h.01m4 0h.01',
        'due' => 'M20 4v6h-6M4 20v-6h6M5 10a8 8 0 0 1 13-4l2 4M4 14l2 4a8 8 0 0 0 13-4',
        'overdue' => 'm12 3 10 18H2L12 3Zm0 7v4m0 3h.01',
        'completed' => 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM7 12l3 3 7-7',
        'closed' => 'M6 6l12 12M18 6 6 18',
    ];
    $colors = ['all' => 'available', 'active' => 'outreach', 'scheduled' => 'rental', 'due' => 'amber', 'overdue' => 'sold', 'completed' => 'available', 'closed' => 'total'];
    $summary = ['all' => 'Total Rentals', 'active' => 'Active Rentals', 'scheduled' => 'Scheduled', 'due' => 'Due for Return', 'overdue' => 'Overdue'];
    $overview = ['completed' => 'Return', 'closed' => 'Close', 'scheduled' => 'Scheduled', 'due' => 'Due Return', 'overdue' => 'Overdue'];
@endphp
<style>
.rd-heading{display:flex;align-items:center;gap:12px}.rd-heading .inv-icon{width:52px;height:52px}
.rd-head-actions{display:flex;align-items:center;gap:10px;flex-direction:row-reverse}.rd-head-actions form{margin:0}
.rd-kpis .inv-kpi,.rd-overview-item{background:linear-gradient(140deg,#fff,color-mix(in srgb,var(--inv-tint) 34%,white))}
.rd-kpis .inv-kpi{min-height:74px}.rd-kpis .inv-kpi strong{font-size:clamp(20px,2vw,30px)}
.inv-amber{--inv-color:#ad5200;--inv-tint:#fff2df}
.rd-upper{grid-template-columns:1.5fr 1fr}.rd-lower{grid-template-columns:1fr 1fr}
.rd-overview{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;padding-top:8px}
.rd-overview-item{display:grid;justify-items:center;align-content:center;gap:6px;text-align:center;min-height:125px;border:1px solid #e3e9f3;border-radius:13px;padding:8px}
.rd-overview-item strong{font-size:24px;line-height:1.1}.rd-overview-item small{font-size:13px}
.rd-product{display:flex;align-items:center;gap:9px}.rd-product img,.rd-product-placeholder{display:grid;place-items:center;width:36px;height:24px;object-fit:contain;border-radius:4px;background:#eef2f8;color:#6d809b}
.rd-body .inv-table td,.rd-body .inv-table th{padding:6px 8px}
.rd-date svg{vertical-align:middle;margin-right:4px}
.rd-mobile-cards{display:none}
@media(max-width:900px){.rd-upper,.rd-lower{grid-template-columns:1fr}}
@media(max-width:540px){.rd-overview{grid-template-columns:repeat(2,minmax(0,1fr))}.rd-kpis{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.rd-kpis .inv-kpi{min-height:60px;padding:8px}.rd-kpis .inv-kpi strong{font-size:19px}.rd-kpis .inv-kpi small{font-size:10px}.rd-head-actions{width:100%;display:grid;grid-template-columns:minmax(0,1fr) auto;gap:7px;flex-direction:row}.rd-head-actions form{min-width:0}.rd-head-actions form .inv-control{width:100%;min-width:0;font-size:11px;padding:6px}.rd-head-actions>.inv-button{white-space:nowrap;padding:8px 10px}.rd-desktop-table{display:none}.rd-mobile-cards{display:grid;gap:8px}.rd-mobile-card{min-width:0;padding:10px;border:1px solid #e3e8f1;border-radius:10px;background:#fff}.rd-mobile-card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:8px}.rd-mobile-card strong{font-size:12px;overflow-wrap:anywhere}.rd-mobile-card small{display:block;color:#748097;font-size:9px;font-weight:700}.rd-mobile-card span{display:block;color:#263248;font-size:11px;overflow-wrap:anywhere}.rd-mobile-card-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:7px;margin-top:7px}}
</style>
<div class="inv-head">
    <div class="rd-heading">
        <span class="inv-icon inv-sold"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M3 5h18v16H3zM3 10h18M8 2v6m8-6v6"/></svg></span>
        <div><h1>Rental Dashboard</h1><p>Overview of rental orders, status, returns and due items.</p></div>
    </div>
    <div class="rd-head-actions">
    <a class="inv-button inv-primary" href="{{ route('rentals.create') }}"><span aria-hidden="true">＋</span> Add Rental</a>
    <form method="GET" action="{{ route('rentals.dashboard') }}">
        <select class="inv-control" name="period" aria-label="Rental reporting period" onchange="this.form.submit()">
            <option value="month" @selected($period === 'month')>This Month ({{ $month->format('M j') }} – {{ $month->copy()->endOfMonth()->format('M j, Y') }})</option>
            <option value="previous" @selected($period === 'previous')>Last Month</option>
            <option value="all" @selected($period === 'all')>All Time</option>
        </select>
        <noscript><button class="inv-button">Apply</button></noscript>
    </form>
    </div>
</div>
<div class="inv-kpis rd-kpis">
    @foreach ($summary as $status => $label)
        <a class="inv-kpi inv-{{ $colors[$status] }}" href="{{ route('rentals.section', ['section' => 'orders', 'status' => $status, 'period' => $period]) }}">
            <span class="inv-icon"><svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons[$status] }}"/></svg></span>
            <span><strong>{{ number_format($counts[$status]) }}</strong><small>{{ $label }}</small></span>
        </a>
    @endforeach
</div>
<div class="inv-grid rd-upper">
    <section class="inv-card">
        <h2>Rental Orders Overview</h2>
        <div class="rd-overview">
            @foreach ($overview as $status => $label)
                <a class="rd-overview-item inv-{{ $colors[$status] }}" href="{{ route('rentals.section', ['section' => 'orders', 'status' => $status, 'period' => $period]) }}">
                    <span class="inv-icon"><svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons[$status] }}"/></svg></span>
                    <strong>{{ number_format($counts[$status]) }}</strong><small>{{ $label }}</small>
                </a>
            @endforeach
        </div>
    </section>
    <section class="inv-card rd-body">
        <div class="inv-card-head"><h2>Top Rented Products</h2><a href="{{ route('rentals.section', ['section' => 'orders', 'period' => $period]) }}">View All</a></div>
        <div class="inv-table-wrap rd-desktop-table">
            <table class="inv-table"><thead><tr><th>Product</th><th class="inv-number">Rental Count</th></tr></thead>
                <tbody>@forelse ($top as $row)
                    <tr><th scope="row"><span class="rd-product">
                        @if ($row->product->image_path)
                            <img src="{{ asset($row->product->image_path) }}" alt="" width="36" height="24">
                        @else
                            <span class="rd-product-placeholder" aria-hidden="true">▣</span>
                        @endif
                        {{ $row->product->name }}
                    </span></th><td class="inv-number">{{ number_format($row->rentals) }}</td></tr>
                @empty<tr><td colspan="2" class="inv-empty">No rentals in this period.</td></tr>@endforelse</tbody>
            </table>
        </div>
        <div class="rd-mobile-cards">
            @forelse ($top as $row)
                <article class="rd-mobile-card rd-mobile-card-head"><strong>{{ $row->product->name }}</strong><div><small>RENTAL COUNT</small><span>{{ number_format($row->rentals) }}</span></div></article>
            @empty
                <p class="rd-mobile-card">No rentals in this period.</p>
            @endforelse
        </div>
    </section>
</div>
<div class="inv-grid rd-lower">
    <section class="inv-card rd-body">
        <div class="inv-card-head"><h2>Upcoming Returns (Next 7 Days)</h2></div>
        <div class="inv-table-wrap rd-desktop-table">
            <table class="inv-table"><thead><tr><th>#</th><th>Rental No.</th><th>Customer / Company</th><th>Return Date</th><th>Days Left</th></tr></thead>
                <tbody>@forelse ($returns as $order)
                    @php $days = (int) now('Asia/Kolkata')->startOfDay()->diffInDays(\Illuminate\Support\Carbon::parse($order->due_on->toDateString(), 'Asia/Kolkata')); @endphp
                    <tr><td>{{ $loop->iteration }}</td><th scope="row"><a href="{{ route('rentals.edit', $order) }}">{{ $order->rental_number }}</a></th><td>{{ $order->customer }}</td>
                        <td class="rd-date"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 5h18v16H3zM3 10h18M8 2v6m8-6v6"/></svg>{{ $order->due_on->format('d M Y') }}</td>
                        <td><span class="inv-pill inv-amber">{{ $days === 0 ? 'Today' : $days.' '.\Illuminate\Support\Str::plural('Day', $days) }}</span></td>
                    </tr>
                @empty<tr><td colspan="5" class="inv-empty">No upcoming returns.</td></tr>@endforelse</tbody>
            </table>
        </div>
        <div class="rd-mobile-cards">
            @forelse ($returns as $order)
                @php $days = (int) now('Asia/Kolkata')->startOfDay()->diffInDays(\Illuminate\Support\Carbon::parse($order->due_on->toDateString(), 'Asia/Kolkata')); @endphp
                <article class="rd-mobile-card">
                    <div class="rd-mobile-card-head"><strong>{{ $order->rental_number }}</strong><span class="inv-pill inv-amber">{{ $days === 0 ? 'Today' : $days.' '.\Illuminate\Support\Str::plural('Day', $days) }}</span></div>
                    <div class="rd-mobile-card-grid"><div><small>CUSTOMER / COMPANY</small><span>{{ $order->customer }}</span></div><div><small>RETURN DATE</small><span>{{ $order->due_on->format('d M Y') }}</span></div></div>
                </article>
            @empty
                <p class="rd-mobile-card">No upcoming returns.</p>
            @endforelse
        </div>
    </section>
    <section class="inv-card rd-body">
        <div class="inv-card-head"><h2>Recent Rental Orders</h2><a href="{{ route('rentals.section', ['section' => 'orders', 'period' => $period]) }}">View All</a></div>
        <div class="inv-table-wrap rd-desktop-table">
            <table class="inv-table"><thead><tr><th>#</th><th>Rental No.</th><th>Customer / Company</th><th>Product Name</th><th>Product Size</th><th>Status</th></tr></thead>
                <tbody>@forelse ($recent as $order)
                    <tr><td>{{ $loop->iteration }}</td><th scope="row"><a href="{{ route('rentals.edit', $order) }}">{{ $order->rental_number }}</a></th><td>{{ $order->customer }}</td><td>{{ $order->product->name }}</td><td>{{ $order->product_size ?: '—' }}</td>
                        <td><span class="inv-pill inv-{{ $colors[$order->rental_status] }}">{{ \App\Models\RentalOrder::STATUS_LABELS[$order->rental_status] }}</span></td></tr>
                @empty<tr><td colspan="6" class="inv-empty">No rental orders yet.</td></tr>@endforelse</tbody>
            </table>
        </div>
        <div class="rd-mobile-cards">
            @forelse ($recent as $order)
                <article class="rd-mobile-card">
                    <div class="rd-mobile-card-head"><strong>{{ $order->rental_number }}</strong><span class="inv-pill inv-{{ $colors[$order->rental_status] }}">{{ \App\Models\RentalOrder::STATUS_LABELS[$order->rental_status] }}</span></div>
                    <div class="rd-mobile-card-grid"><div><small>CUSTOMER / COMPANY</small><span>{{ $order->customer }}</span></div><div><small>PRODUCT NAME</small><span>{{ $order->product->name }}</span></div><div><small>PRODUCT SIZE</small><span>{{ $order->product_size ?: '—' }}</span></div></div>
                </article>
            @empty
                <p class="rd-mobile-card">No rental orders yet.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
