@extends('layouts.admin-panel')

@section('inventory')
@php
    use App\Models\ScreenSale;
    $action = route('outreach-dashboard.section', 'reports');
    $params = request()->only(['month', 'location', 'screen', 'campaign', 'q']);
    $params['month'] = $month->format('Y-m');
    $colors = ['#ff2535', '#1779ef', '#ffae00', '#9639eb', '#08b86a', '#9aa7ba'];
    $locationRows = $locations->all();
    $other = $total - array_sum($locationRows);
    if ($other > 0) {
        $locationRows['Other locations'] = $other;
    }
    $segments = [];
    $offset = 0;
    foreach (array_values($locationRows) as $index => $value) {
        $start = $offset;
        $offset += 100 * $value / $total;
        $segments[] = "{$colors[$index]} $start% $offset%";
    }
    $segments[] = "#edf1f7 $offset% 100%";
    $peak = max(100, ...array_values($trend));
    $points = [];
    foreach (array_values($trend) as $index => $amount) {
        $points[] = (62 + 454 * $index / (count($trend) - 1)).','.(149 - 114 * $amount / $peak);
    }
    $icons = [
        'm12 2 10 6-10 6L2 8l10-6ZM2 12l10 6 10-6M2 16l10 6 10-6',
        'M3 4h18v13H3zM12 17v4m-5 0h10',
        'M20 8V4L4 8v12h16v-4M4 8h16m-1 3h3v5h-3a2.5 2.5 0 0 1 0-5Z',
        'M3 4h18v13H3zM12 17v4m-5 0h10',
        'm3 10 16-5v14L3 14v-4Zm4 5 2 6h4l-2-5m8-6h3',
    ];
    $cardColors = ['sold', 'rental', 'amber', 'outreach', 'available'];
@endphp
<style>
.orr-crumb{font-size:13px;margin-bottom:8px}.orr-crumb span{margin:0 8px;color:#66758d}
.orr-heading{display:flex;align-items:center;gap:12px}
.orr-kpis .inv-kpi{position:relative;min-height:72px;background:linear-gradient(145deg,#fff,color-mix(in srgb,var(--inv-tint) 40%,white))}
.orr-kpis .inv-kpi strong{font-size:clamp(17px,1.7vw,25px);white-space:nowrap}.orr-kpis .inv-kpi small{font-size:12px}
.inv-amber{--inv-color:#c87305;--inv-tint:#fff2dc}
.orr-delta{align-self:flex-start;color:#12742c;background:#e7f9eb;border-radius:9px;padding:3px 5px;font-size:10px;font-weight:750;white-space:nowrap}
.orr-delta-warn{color:#d41428;background:#fce5e9}
.orr-filters{display:grid;grid-template-columns:repeat(4,minmax(100px,1fr)) auto auto;gap:10px;align-items:end;margin-bottom:15px}
.orr-filters label{display:grid;gap:4px;font-size:12px;font-weight:700;min-width:0}.orr-filters .inv-control{min-width:0;width:100%}
.orr-card{padding:0;overflow:hidden}.orr-card h2{margin:0;color:#c90d1e;font-size:16px}.orr-card-head{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:8px 13px;background:#fceef1}.orr-card-head a{color:#124ecb;font-size:12px;font-weight:650}
.orr-body{padding:10px 12px}.orr-trend{width:100%;height:auto;display:block;max-height:205px}
.orr-location .inv-ring{width:clamp(130px,14vw,185px)}.orr-location .inv-ring strong{font-size:clamp(13px,1.3vw,20px)}
.orr-location .inv-legend div{border:0}.orr-location .inv-legend strong{min-width:65px;text-align:right}
@media(max-width:1100px){.orr-delta{position:absolute;right:5px;top:3px}.orr-filters{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:600px){.orr-filters{grid-template-columns:repeat(2,minmax(0,1fr))}}
</style>
<nav class="orr-crumb" aria-label="Breadcrumb"><a href="{{ route('outreach-dashboard.index') }}">Outreach</a><span aria-hidden="true">›</span><strong aria-current="page">Revenue Report</strong></nav>
<div class="inv-head">
    <div class="orr-heading">
        <span class="inv-icon inv-sold"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M3 21h18M5 21V11h3v10m3 0V4h3v17m3 0V7h3v14"/></svg></span>
        <div><h1>Revenue Report</h1><p>Track ad revenue from all outreach screens, campaigns and locations.</p></div>
    </div>
</div>
<div class="inv-kpis orr-kpis">
    @foreach ($cards as $index => [$label, $amount, $previous])
        @php $change = $previous ? ($amount - $previous) / $previous * 100 : null; @endphp
        <div class="inv-kpi inv-{{ $cardColors[$index] }}">
            <span class="inv-icon"><svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="{{ $icons[$index] }}"/></svg></span>
            <span><strong>{{ $index < 3 ? ScreenSale::money($amount) : number_format($amount) }}</strong><small>{{ $label }}</small></span>
            @if ($change !== null)
                <span class="orr-delta {{ ($index === 2 ? $change > 0 : $change < 0) ? 'orr-delta-warn' : '' }}" title="Compared with previous month">{{ $change >= 0 ? '↑' : '↓' }} {{ number_format(abs($change), 0) }}%</span>
            @endif
        </div>
    @endforeach
</div>
<form class="orr-filters" method="GET" action="{{ $action }}">
    @if (request()->filled('q'))<input type="hidden" name="q" value="{{ request()->string('q') }}">@endif
    <label>Date Range<input class="inv-control" name="month" type="month" value="{{ $month->format('Y-m') }}" aria-label="Revenue report month"></label>
    @foreach (['location' => ['Location', $locationOptions], 'screen' => ['Screen', $screenOptions], 'campaign' => ['Campaign', $campaignOptions]] as $field => [$label, $options])
        <label>{{ $label }}
            <select class="inv-control" name="{{ $field }}">
                <option value="">All {{ $label }}s</option>
                @foreach ($options as $key => $name)
                    @php $option = $field === 'location' ? $name : (string) $key; @endphp
                    <option value="{{ $option }}" @selected((string) request()->string($field) === $option)>{{ $name }}</option>
                @endforeach
            </select>
        </label>
    @endforeach
    <button type="submit" class="inv-button inv-primary">Apply</button>
    <button type="submit" name="export" value="excel" class="inv-button">Export Excel</button>
</form>
<div class="inv-grid">
    <section class="inv-card orr-card">
        <div class="orr-card-head"><h2>Revenue Trend</h2></div>
        <div class="orr-body">
            <svg class="orr-trend" viewBox="0 0 540 180" role="img" aria-label="Daily revenue for {{ $month->format('F Y') }}">
                @for ($step = 0; $step <= 4; $step++)
                    @php $y = 35 + $step * 28.5; $tick = (int) round($peak * (1 - $step / 4)); @endphp
                    <line x1="62" y1="{{ $y }}" x2="516" y2="{{ $y }}" stroke="#edf1f7"/>
                    <text x="57" y="{{ $y + 4 }}" text-anchor="end" fill="#43526a" font-size="10">{{ $tick >= 10000000 ? '₹'.round($tick / 10000000, 1).'L' : ScreenSale::money($tick) }}</text>
                @endfor
                <polygon points="62,149 {{ implode(' ', $points) }} 516,149" fill="#fce0e5"/>
                <polyline points="{{ implode(' ', $points) }}" fill="none" stroke="#ef2030" stroke-width="2" stroke-linejoin="round"/>
                @foreach ($trend as $day => $amount)
                    @php [$x, $y] = explode(',', $points[$loop->index]); @endphp
                    @if ($amount)<circle cx="{{ $x }}" cy="{{ $y }}" r="3" fill="white" stroke="#ef2030" stroke-width="1.5"><title>{{ $day }} {{ ScreenSale::money($amount) }}</title></circle>@endif
                    @if ($loop->first || $loop->last || ($loop->iteration % 5 === 0 && count($trend) - $loop->iteration > 2))
                        <text x="{{ $x }}" y="168" text-anchor="middle" fill="#43526a" font-size="11">{{ $day }}</text>
                    @endif
                @endforeach
            </svg>
        </div>
    </section>
    <section class="inv-card orr-card">
        <div class="orr-card-head"><h2>Revenue by Screen{{ $screenRows instanceof \Illuminate\Contracts\Pagination\Paginator ? '' : ' (Top 5)' }}</h2><a href="{{ $action.'?'.http_build_query($params + ['details' => 'screens']) }}">View All</a></div>
        <div class="orr-body inv-table-wrap">
            <table class="inv-table">
                <thead><tr><th>#</th><th>Screen Name</th><th>Location</th><th class="inv-number">Ads Run</th><th>Revenue (₹)</th></tr></thead>
                <tbody>
                    @forelse ($screenRows as $row)
                        <tr><td>{{ ($screenRows instanceof \Illuminate\Contracts\Pagination\Paginator ? $screenRows->firstItem() : 1) + $loop->index }}</td><th scope="row">{{ $row->name }}</th><td>{{ $row->location }}</td><td class="inv-number">{{ $row->ads_count }}</td><td>{{ ScreenSale::money((int) $row->revenue) }}</td></tr>
                    @empty
                        <tr><td colspan="5" class="inv-empty">No screen revenue in this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if ($screenRows instanceof \Illuminate\Contracts\Pagination\Paginator){{ $screenRows->links() }}@endif
        </div>
    </section>
    <section class="inv-card orr-card">
        <div class="orr-card-head"><h2>Campaign Revenue</h2><a href="{{ $action.'?'.http_build_query($params + ['details' => 'campaigns']) }}">View All</a></div>
        <div class="orr-body inv-table-wrap">
            <table class="inv-table">
                <thead><tr><th>#</th><th>Campaign Name</th><th class="inv-number">No. of Ads</th><th class="inv-number">Screens</th><th>Duration</th><th>Revenue (₹)</th></tr></thead>
                <tbody>
                    @forelse ($campaignRows as $row)
                        <tr><td>{{ ($campaignRows instanceof \Illuminate\Contracts\Pagination\Paginator ? $campaignRows->firstItem() : 1) + $loop->index }}</td><th scope="row">{{ $row->name }}</th><td class="inv-number">{{ $row->ads_count }}</td><td class="inv-number">{{ $row->screens_count }}</td><td>{{ \Illuminate\Support\Carbon::parse($row->start_date)->format('d M') }} – {{ \Illuminate\Support\Carbon::parse($row->end_date)->format('d M') }}</td><td>{{ ScreenSale::money((int) $row->revenue) }}</td></tr>
                    @empty
                        <tr><td colspan="6" class="inv-empty">No campaign revenue in this period.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if ($campaignRows instanceof \Illuminate\Contracts\Pagination\Paginator){{ $campaignRows->links() }}@endif
        </div>
    </section>
    <section class="inv-card orr-card">
        <div class="orr-card-head"><h2>Revenue by Location</h2></div>
        <div class="orr-body inv-chart orr-location">
            <div class="inv-ring" style="background:conic-gradient({{ implode(', ', $segments) }})"><div><strong>{{ ScreenSale::money($total) }}</strong>Total</div></div>
            <div class="inv-legend">
                @forelse ($locationRows as $location => $amount)
                    <div style="--inv-color:{{ $colors[$loop->index] }}"><i></i><span>{{ $location }}</span><strong>{{ round(100 * $amount / $total) }}%</strong><span>{{ ScreenSale::money((int) $amount) }}</span></div>
                @empty
                    <p class="inv-empty">No location revenue in this period.</p>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
