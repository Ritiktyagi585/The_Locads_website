@extends('layouts.admin-panel')

@section('inventory')
@php
    use App\Models\ScreenSale;
    use App\Models\ScreenSaleReceipt;

    $cards = [
        ['Total Received', $totals->received, 'available', 'M5 9h14l2 9H3l2-9Zm2-6h10l-2 6H9L7 3Zm5 9v4m-2-2h4'],
        ['Paid Amount', $totals->paid, 'outreach', 'm12 2 10 6-10 6L2 8l10-6ZM2 12l10 6 10-6M2 16l10 6 10-6'],
        ['Pending Amount', $pending, 'pending', 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM12 6v7l4 2'],
        ['Partial Payments', $totals->partial, 'rental', 'M20 4v6h-6M4 20v-6h6M5 10a8 8 0 0 1 13-4l2 4M4 14l2 4a8 8 0 0 0 13-4'],
        ['Cancelled / Refunded', $totals->cancelled_or_refunded, 'sold', 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM8 8l8 8m0-8-8 8'],
    ];
    $colors = ['Bank Transfer' => '#ff2535', 'UPI' => '#9028ed', 'Cheque' => '#ffa900', 'Cash' => '#087af7', '' => '#a1adc0'];
    $segments = [];
    $ringLabels = [];
    $end = 0;
    foreach ($colors as $method => $color) {
        $start = $end;
        $end += $totals->received ? 100 * ($methods[$method] ?? 0) / $totals->received : 0;
        $segments[] = "$color $start% $end%";
        if ($end - $start >= 7) {
            $angle = deg2rad(($start + $end) * 1.8);
            $ringLabels[] = [50 + sin($angle) * 38, 50 - cos($angle) * 38, round($end - $start)];
        }
    }
    $segments[] = "#edf1f7 $end% 100%";
    $peak = max(100, ...array_values($trend));
    $activeStatus = request('status') ?: request('tab', 'all');
@endphp
<style>
.pay-head{display:flex;align-items:center;gap:12px}.pay-head .inv-icon{--inv-color:#ec162b;--inv-tint:#ffebef}
.pay-kpis .inv-kpi{min-height:74px;background:linear-gradient(145deg,#fff,color-mix(in srgb,var(--inv-tint) 27%,white))}
.pay-kpis strong{font-size:clamp(16px,1.7vw,26px);white-space:nowrap}
.pay-pending{--inv-color:#e25c00;--inv-tint:#fff0e2}
.pay-charts{grid-template-columns:1fr 1fr}
.pay-chart{display:grid;grid-template-columns:48px 1fr;gap:6px;padding:14px 0 20px}
.pay-axis{display:flex;flex-direction:column;justify-content:space-between;height:138px;text-align:right;color:#475569;font-size:10px}
.pay-bars{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:clamp(5px,1.4vw,15px);height:138px;padding:0 9px;border-left:1px solid #cbd5e1;border-bottom:1px solid #cbd5e1;background:repeating-linear-gradient(to top,transparent 0,transparent calc(20% - 1px),#edf1f7 calc(20% - 1px),#edf1f7 20%)}
.pay-month{display:flex;position:relative;align-items:end;justify-content:center;min-width:0}
.pay-month span{position:relative;width:100%;background:#ffd4d9;border-radius:5px 5px 0 0}
.pay-month:last-child span{background:#ff2637}
.pay-month b{position:absolute;left:50%;top:0;transform:translate(-50%,-100%);font-size:10px;white-space:nowrap}
.pay-month small{position:absolute;top:100%;padding-top:5px;font-size:11px}
.pay-methods .inv-ring{position:relative;width:clamp(125px,14vw,176px)}.pay-methods .inv-ring strong{font-size:clamp(12px,1.3vw,20px);overflow-wrap:anywhere}
.pay-ring-label{position:absolute;transform:translate(-50%,-50%);color:white;font-size:11px;font-weight:750;text-shadow:0 1px 3px #0007}
.pay-methods .inv-legend div{border:0}
.pay-tabs{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 12px}
.pay-tabs .inv-button{min-height:34px}
.pay-filters{display:grid;grid-template-columns:minmax(180px,1.6fr) repeat(3,minmax(100px,1fr)) auto;gap:10px;align-items:end;margin-bottom:12px}
.pay-filters label{display:grid;min-width:0;gap:4px;font-size:12px;font-weight:700}
.pay-filters .inv-control{width:100%;min-width:0}
.pay-search{position:relative}.pay-search svg{position:absolute;left:12px;top:11px;pointer-events:none}
.pay-search .inv-control{padding-left:35px;border-radius:20px;background:#f2f4fb}
.pay-outline{color:#e21326;border-color:#ff4757}
.pay-table td,.pay-table th{padding:6px 9px}.pay-table td:last-child a{display:inline-grid;place-items:center;padding:2px 4px}
.pay-table th:last-child,.pay-table td:last-child{text-align:center}
.pay-table .inv-pill{min-width:74px;text-align:center}
.pay-pages{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-top:11px;padding-block:8px;font-size:13px}
.pay-page-links{display:flex;align-items:center;gap:4px;flex-wrap:wrap}
.pay-page-links :is(a,span){display:grid;min-width:31px;height:31px;place-items:center;border:1px solid #e5ebf5;border-radius:7px;padding-inline:5px}
.pay-page-links [aria-current="page"]{background:#ff172a;border-color:#ff172a;color:#fff}
.pay-mobile-cards{display:none}
@media(max-width:1100px){.pay-filters{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:850px){.pay-charts{grid-template-columns:1fr}}
@media(max-width:550px){.pay-filters{grid-template-columns:repeat(2,minmax(0,1fr));gap:7px}.pay-search{grid-column:1/-1}.pay-filters label{font-size:11px}.pay-filters .inv-control{box-sizing:border-box;width:100%;min-width:0;padding:6px;font-size:11px}.pay-charts{display:grid;grid-template-columns:1fr;gap:8px}.pay-charts>.inv-card{padding:10px}.pay-charts h2{font-size:13px;margin-bottom:6px}.pay-chart{padding:6px 0 16px;grid-template-columns:30px 1fr}.pay-axis,.pay-bars{height:105px}.pay-bars{gap:5px;padding-inline:5px}.pay-month small{font-size:9px}.pay-month b{font-size:8px}.pay-methods .inv-ring{width:96px}.pay-methods .inv-chart{gap:8px}.pay-methods .inv-legend{font-size:10px}.pay-kpis{display:flex;gap:8px;overflow-x:auto;margin-bottom:10px}.pay-kpis .inv-kpi{flex:0 0 145px;min-height:60px}.pay-tabs{flex-wrap:nowrap;overflow-x:auto;white-space:nowrap;gap:6px;margin-bottom:8px}.pay-tabs .inv-button{flex:none;min-width:0;padding:6px 9px}.pay-table{display:none}.pay-mobile-cards{display:grid;gap:9px}.pay-mobile-card{min-width:0;padding:12px;border:1px solid #e3e8f1;border-radius:12px;background:#fff;box-shadow:0 2px 6px #1118270a}.pay-mobile-card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:10px}.pay-mobile-card-head strong,.pay-mobile-card-head div>span{display:block;overflow-wrap:anywhere}.pay-mobile-card-head strong{font-size:13px}.pay-mobile-card-head div>span{margin-top:2px;color:#536078;font-size:12px}.pay-mobile-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:8px 11px}.pay-mobile-grid small{display:block;margin-bottom:2px;color:#748097;font-size:9px;font-weight:700}.pay-mobile-grid span{display:block;overflow-wrap:anywhere;color:#243149;font-size:11px;line-height:1.35}.pay-mobile-actions{margin-top:10px}.pay-mobile-actions a{display:flex;min-height:34px;align-items:center;justify-content:center;border:1px solid #e1e6ef;border-radius:8px;background:#f8fafc;color:#35445d;font-size:11px;font-weight:650}.pay-mobile-empty{padding:16px;border:1px solid #e3e8f1;border-radius:12px;background:white;text-align:center;color:#64748b}}
</style>
<div class="inv-head">
    <div class="pay-head">
        <span class="inv-icon"><svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M20 8V4L4 8v12h16v-4M4 8h16m-1 3h3v5h-3a2.5 2.5 0 0 1 0-5Z"/></svg></span>
        <div><h1>Payments</h1><p>Track and manage all customer payments.</p></div>
    </div>
    <a class="inv-button pay-outline" href="{{ route('screen-sales.payments', request()->except(['page','export']) + ['export' => 'excel']) }}">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 16v5h16v-5"/></svg>
        Export Excel
    </a>
</div>
<div class="inv-kpis pay-kpis">
    @foreach ($cards as [$label, $amount, $color, $icon])
        <div class="inv-kpi inv-{{ $color }} {{ $color === 'pending' ? 'pay-pending' : '' }}">
            <span class="inv-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg></span>
            <span><strong>{{ ScreenSale::money((int) $amount) }}</strong><small>{{ $label }}</small></span>
        </div>
    @endforeach
</div>
<div class="inv-grid pay-charts">
    <section class="inv-card">
        <h2>Payment Trend</h2>
        <div class="pay-chart" aria-label="Payments by recorded payment date">
            <div class="pay-axis" aria-hidden="true">
                @for ($step = 5; $step >= 0; $step--)
                    @php $tick = (int) round($peak * $step / 5); @endphp
                    <span>{{ $tick >= 10000000 ? round($tick / 10000000, 1).'L' : number_format($tick / 100) }}</span>
                @endfor
            </div>
            <div class="pay-bars">
                @foreach ($trend as $label => $amount)
                    <div class="pay-month" title="{{ $label }} {{ ScreenSale::money($amount) }}"><span style="height:{{ 100 * $amount / $peak }}%"><b>{{ $amount >= 10000000 ? '₹'.round($amount / 10000000, 1).'L' : ScreenSale::money($amount) }}</b></span><small>{{ $label }}</small></div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="inv-card">
        <h2>Payment Methods</h2>
        <div class="inv-chart pay-methods">
            <div class="inv-ring" style="background:conic-gradient({{ implode(', ', $segments) }})">
                <div><strong>{{ $totals->received >= 10000000 ? '₹'.round($totals->received / 10000000, 2).'L' : ScreenSale::money((int) $totals->received) }}</strong>Received</div>
                @foreach ($ringLabels as [$left, $top, $percent])
                    <span class="pay-ring-label" style="left:{{ $left }}%;top:{{ $top }}%" aria-hidden="true">{{ $percent }}%</span>
                @endforeach
            </div>
            <div class="inv-legend">
                @foreach ($colors as $method => $color)
                    @php $amount = (int) ($methods[$method] ?? 0); @endphp
                    @if ($method !== '' || $amount)
                        <div style="--inv-color:{{ $color }}"><i></i><span>{{ $method ?: 'Not recorded' }}</span><strong>{{ ScreenSale::money($amount) }}</strong><span>({{ $totals->received ? round(100 * $amount / $totals->received) : 0 }}%)</span></div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
</div>

<nav class="pay-tabs" aria-label="Payment status">
    @foreach ($tabs as $key => $count)
        <a class="inv-button {{ $activeStatus === $key ? 'inv-primary' : '' }}" href="{{ route('screen-sales.payments', request()->except(['tab','status','page','export']) + ['tab' => $key]) }}">{{ $key === 'all' ? 'All Payments' : ucfirst($key) }} ({{ number_format($count) }})</a>
    @endforeach
</nav>
<form class="pay-filters" method="GET" action="{{ route('screen-sales.payments') }}" id="payment-filters">
    <div class="pay-search">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg>
        <input class="inv-control" type="search" name="q" value="{{ request()->string('q') }}" placeholder="Search by receipt no., invoice no., customer..." aria-label="Search payments">
    </div>
    <label>Date Range
        <select class="inv-control" name="period" data-payment-filter>
            <option value="month" @selected(request('period', 'month') === 'month')>This Month ({{ $month->format('M j') }} – {{ $month->copy()->endOfMonth()->format('M j, Y') }})</option>
            <option value="previous" @selected(request('period') === 'previous')>Last Month</option>
            <option value="all" @selected(request('period') === 'all')>All Time</option>
        </select>
    </label>
    <label>Payment Method
        <select class="inv-control" name="method" data-payment-filter>
            <option value="">All Methods</option>
            @foreach (ScreenSaleReceipt::METHODS as $method)<option @selected(request('method') === $method)>{{ $method }}</option>@endforeach
        </select>
    </label>
    <label>Status
        <select class="inv-control" name="status" data-payment-filter>
            <option value="">All Status</option>
            @foreach (['paid','partial','pending','refunded'] as $status)<option value="{{ $status }}" @selected($activeStatus === $status)>{{ ucfirst($status) }}</option>@endforeach
        </select>
    </label>
    <a class="inv-button pay-outline" href="{{ route('screen-sales.payments') }}">Reset</a>
    <button class="sr-only" type="submit">Apply filters</button>
    <noscript><button class="inv-button">Apply filters</button></noscript>
</form>
<section class="inv-card inv-table-wrap">
    <table class="inv-table pay-table">
        <thead><tr>@foreach (['#','Receipt No.','Invoice No.','Order No.','Customer / Company','Amount','Payment Method','Payment Date','Status','Actions'] as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse ($rows as $sale)
                @php $status = $sale->payment_row_status; @endphp
                <tr>
                    <td>{{ $rows->firstItem() + $loop->index }}</td>
                    <th scope="row">{{ $sale->receipt_number ?? '—' }}</th>
                    <td>{{ $sale->invoice_number ?? '—' }}</td>
                    <td>{{ $sale->order_number }}</td>
                    <td>{{ $sale->customer }}</td>
                    <td>{{ ScreenSale::money($sale->payment_row_amount) }}</td>
                    <td>{{ $sale->receipt_method ?? '—' }}</td>
                    <td>{{ $sale->receipt_date ? \Illuminate\Support\Carbon::parse($sale->receipt_date)->format('d M Y') : '—' }}</td>
                    <td><span class="inv-pill {{ $status === 'Paid' ? 'inv-available' : ($status === 'Partial' ? 'pay-pending' : 'inv-sold') }}">{{ $status }}</span></td>
                    <td><a href="{{ route('screen-sales.show', $sale) }}" title="View order" aria-label="View {{ $sale->order_number }}"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></a></td>
                </tr>
            @empty
                <tr><td colspan="10" class="inv-empty">No matching payments.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pay-mobile-cards">
        @forelse ($rows as $sale)
            @php $status = $sale->payment_row_status; @endphp
            <article class="pay-mobile-card">
                <div class="pay-mobile-card-head"><div><strong>{{ $sale->receipt_number ?? '—' }}</strong><span>{{ $sale->customer_name ?: $sale->customer }}</span></div><span class="inv-pill {{ $status === 'Paid' ? 'inv-available' : ($status === 'Partial' ? 'pay-pending' : 'inv-sold') }}">{{ $status }}</span></div>
                <div class="pay-mobile-grid">
                    <div><small>INVOICE NO.</small><span>{{ $sale->invoice_number ?: '—' }}</span></div>
                    <div><small>ORDER NO.</small><span>{{ $sale->order_number }}</span></div>
                    <div><small>AMOUNT</small><span>{{ ScreenSale::money($sale->payment_row_amount) }}</span></div>
                    <div><small>PAYMENT METHOD</small><span>{{ $sale->receipt_method ?: '—' }}</span></div>
                    <div><small>PAYMENT DATE</small><span>{{ $sale->receipt_date ? \Illuminate\Support\Carbon::parse($sale->receipt_date)->format('d M Y') : '—' }}</span></div>
                </div>
                <div class="pay-mobile-actions"><a href="{{ route('screen-sales.show', $sale) }}">View Payment</a></div>
            </article>
        @empty
            <p class="pay-mobile-empty">No matching payments.</p>
        @endforelse
    </div>
</section>
<div class="inv-card pay-pages">
    @if ($rows->count())
        <span class="text-sm">Showing {{ $rows->firstItem() }} to {{ $rows->lastItem() }} of {{ $rows->total() }} payments</span>
    @else
        <span class="text-sm">0 payments</span>
    @endif
    @if ($rows->hasPages())
    <nav class="pay-page-links" aria-label="Payment pages">
        @if ($rows->onFirstPage())
            <span aria-hidden="true">‹</span>
        @else
            <a href="{{ $rows->previousPageUrl() }}" aria-label="Previous page" rel="prev">‹</a>
        @endif
        @foreach ($rows->getUrlRange(max(1, $rows->currentPage() - 1), min($rows->lastPage(), $rows->currentPage() + 1)) as $pageNumber => $url)
            @if ($pageNumber === $rows->currentPage())
                <span aria-current="page">{{ $pageNumber }}</span>
            @else
                <a href="{{ $url }}" aria-label="Page {{ $pageNumber }}">{{ $pageNumber }}</a>
            @endif
        @endforeach
        @if ($rows->hasMorePages())
            <a href="{{ $rows->nextPageUrl() }}" aria-label="Next page" rel="next">›</a>
        @else
            <span aria-hidden="true">›</span>
        @endif
    </nav>
@endif
</div>
@endsection

@section('scripts')
<script>
    const paymentFilters = document.getElementById('payment-filters');
    paymentFilters.querySelectorAll('[data-payment-filter]').forEach((field) => {
        field.addEventListener('change', () => paymentFilters.requestSubmit());
    });
</script>
@endsection
