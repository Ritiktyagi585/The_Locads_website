@extends('layouts.admin-panel')

@section('inventory')
@php

    $tabs = ['screens' => 'Screens', 'advertisements' => 'Advertisements', 'campaigns' => 'Campaigns'];
    $title = $section === 'overview' ? 'Outreach Dashboard' : ($tabs[$section] ?? 'Reports');
    $colors = ['Indoor Display' => '#2275fa','Outdoor Display' => '#9639eb','Video Wall' => '#ff990b'];
    $campaignColors = ['Running' => 'available', 'Scheduled' => 'rental', 'Completed' => 'outreach', 'Expired' => ''];
    $screenTotal = (int) $types->sum();
    $segments = [];
    $end = 0;
    foreach ($colors as $type => $color) {
        $start = $end;
        $end += $screenTotal ? 100 * ($types[$type] ?? 0) / $screenTotal : 0;
        $segments[] = "$color $start% $end%";
    }
    $segments[] = "#edf1f7 $end% 100%";
    $peak = max(100, ...array_values($trend));
    $points = [];
    foreach (array_values($trend) as $index => $amount) {
        $points[] = (28 + 84 * $index).','.(112 - 90 * $amount / $peak);
    }
    $cardColors = ['outreach', 'available', 'rental', 'amber', 'available'];
    $cardIcons = [
        'M3 4h18v13H3zM12 17v4m-5 0h10',
        'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0Zm-12-4 6 4-6 4V8Z',
        'm3 10 16-5v14L3 14v-4Zm4 5 2 6h4l-2-5m8-6h3',
        'm12 2 10 6-10 6L2 8l10-6ZM2 12l10 6 10-6M2 16l10 6 10-6',
        'M4 20v-5m5 5v-8m5 8V8m5 12V4',
    ];
    $screensPage = $section === 'screens';
    $displayCards = $cards;
    if ($screensPage) {
        $values = array_values($cards);
        $displayCards = [
            'Total Screens' => $values[0],
            'Running Ads' => $values[1],
            'Revenue (This Month)' => $values[3],
            'Total Revenue (All Time)' => $values[4],
        ];
        $cardColors = ['sold', 'available', 'amber', 'rental'];
        $cardIcons = [$cardIcons[0], $cardIcons[1], $cardIcons[3], $cardIcons[4]];
    }
    $action = $section === 'overview' ? route('outreach-dashboard.index') : route('outreach-dashboard.section', $section);
@endphp
<style>
.out-head{display:flex;align-items:center;gap:12px}
.out-kpis .inv-kpi{min-height:74px;background:linear-gradient(145deg,#fff,color-mix(in srgb,var(--inv-tint) 34%,white))}
.out-kpis .inv-kpi strong{font-size:clamp(17px,1.9vw,27px);white-space:nowrap}
.out-screens-kpis{grid-template-columns:repeat(4,minmax(0,1fr))}
.out-crumb{margin-bottom:8px;font-size:14px}.out-crumb span{padding:0 9px;color:#586780}
.out-screen-filters{display:grid;grid-template-columns:repeat(3,minmax(0,1fr)) minmax(88px,.8fr);align-items:end;gap:16px;margin-bottom:16px}
.out-screen-filters label{display:grid;gap:4px;font-size:13px;font-weight:700;min-width:0}
.out-screen-filters .inv-control{width:100%;min-width:0}
.out-reset{justify-self:end;color:#dc1022;border-color:#ff3442}
.out-screen-table{padding:4px 8px}
.out-screen-table .inv-table th,.out-screen-table .inv-table td{padding:8px 9px}
.out-screen-table .inv-table thead{background:#f3f5f9}
.out-location,.out-screen-type{display:inline-flex;align-items:center;gap:5px}
.out-location svg{color:#e71828;flex:none}
.out-more{position:relative;display:inline-block;vertical-align:middle}
.out-more summary{cursor:pointer;list-style:none;padding:2px 6px}
.out-more summary::-webkit-details-marker{display:none}
.out-more-panel{border:1px solid #e3e9f3;border-radius:7px;padding:4px 8px;color:#384963}
.out-more-panel input{width:72px;background:#f4f7fc;padding:2px 3px}
.inv-amber{--inv-color:#a95700;--inv-tint:#fff3de}
.out-charts{grid-template-columns:1.6fr 1.15fr .82fr}
.out-charts .inv-card{padding:12px 14px}
.out-trend{display:block;width:100%;height:auto;min-height:150px;max-height:195px}
.out-types .inv-ring{width:clamp(100px,12vw,158px)}
.out-types .inv-legend{min-width:108px}
.out-chart-status{display:flex;flex-direction:column;gap:7px;padding-top:3px}
.out-chart-status div{display:flex;justify-content:space-between;align-items:center;gap:8px;padding:6px 9px;border-radius:8px;background:var(--inv-tint,#f3f5f9);font-size:13px}
.out-chart-status i{display:inline-block;width:8px;height:8px;margin-right:7px;border-radius:50%;background:var(--inv-color,#758195)}
.out-list-head{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:12px}
.out-tabs{display:flex;flex-wrap:wrap;gap:4px}
.out-tabs a{min-height:34px;padding:6px 12px}
.out-filter{display:flex;gap:7px;align-items:center;flex-wrap:wrap}
.out-filter input{border-radius:14px;background:#f8f9fd;min-width:200px}
.out-row-actions a{display:inline-grid;place-items:center;padding:3px 6px;border-radius:5px}
.out-row-actions a:hover{background:#ffedef;color:#d81020}
.out-pages{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-top:10px;font-size:13px}
.out-page-links{display:flex;align-items:center;gap:5px}
.out-page-links a,.out-page-links span{padding:4px 9px;border:1px solid #e3e9f3;border-radius:7px;background:#fff}
.out-page-links [aria-current]{background:#ff202c;color:white}
@media(max-width:1170px){.out-charts{grid-template-columns:1.2fr 1fr}.out-charts section:last-child{grid-column:1/-1}.out-chart-status{display:grid;grid-template-columns:repeat(4,1fr)}}
@media(max-width:760px){.out-charts{grid-template-columns:1fr}.out-chart-status{grid-template-columns:repeat(2,1fr)}}
@media(max-width:800px){.out-screens-kpis,.out-screen-filters{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.out-head{min-width:0;gap:9px}.out-head h1{font-size:21px;line-height:1.2}.out-head p{font-size:12px;line-height:1.35}.out-head .inv-icon{width:40px;height:40px;flex:none}.inv-head:has(.out-head){align-items:flex-start;gap:9px;flex-wrap:wrap}.inv-head:has(.out-head)>.inv-actions{width:100%;display:flex;justify-content:flex-end;gap:7px;flex-wrap:wrap}.inv-head:has(.out-head)>.inv-actions form{min-width:0;flex:1}.inv-head:has(.out-head)>.inv-actions .inv-control{width:100%;min-width:0;font-size:11px}.inv-head:has(.out-head)>.inv-actions>.inv-button{white-space:nowrap}.out-kpis{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.out-kpis .inv-kpi{min-width:0;min-height:64px;padding:9px;gap:7px}.out-kpis .inv-kpi .inv-icon{width:32px;height:32px;flex:none}.out-kpis .inv-kpi strong{font-size:15px;white-space:normal;overflow-wrap:anywhere}.out-kpis .inv-kpi small{font-size:10px;line-height:1.25}.out-kpis .inv-kpi:last-child:nth-child(odd){grid-column:1/-1}.out-charts{grid-template-columns:minmax(0,1fr);gap:9px}.out-charts .inv-card{min-width:0;padding:11px}.out-charts h2{font-size:14px}.out-trend{width:100%;min-width:0;min-height:0;max-height:none}.out-types .inv-chart{gap:10px}.out-types .inv-ring{width:92px;flex:none}.out-types .inv-legend{min-width:0;width:100%}.out-chart-status{grid-template-columns:repeat(2,minmax(0,1fr));gap:6px}.out-chart-status div{padding:6px;font-size:11px}.out-list-head{align-items:stretch}.out-tabs{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));width:100%}.out-tabs a{text-align:center;padding:6px 8px;font-size:11px}.out-filter{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);width:100%}.out-filter input{grid-column:1/-1;min-width:0;width:100%}.out-filter select{min-width:0;width:100%}.out-filter button{width:100%}.out-screen-filters{grid-template-columns:1fr 1fr;gap:8px}.out-screen-filters label{font-size:11px}.out-screen-filters .out-reset{justify-self:stretch;text-align:center}.out-pages{align-items:flex-start;flex-direction:column}}

@media(max-width:560px){.out-screen-table{padding:8px}.out-screen-table .inv-table{display:block;width:100%;min-width:0}.out-screen-table .inv-table thead{display:none}.out-screen-table .inv-table tbody{display:grid;gap:9px}.out-screen-table .inv-table tbody tr{display:grid;grid-template-columns:1fr 1fr;gap:0;padding:8px 10px;border:1px solid #e3e9f3;border-radius:11px;background:#fff;box-shadow:0 2px 7px #273c6509}.out-screen-table .inv-table tbody td,.out-screen-table .inv-table tbody th{display:flex;min-width:0;flex-direction:column;align-items:flex-start;gap:3px;padding:6px 4px;border:0;font-size:11px;overflow-wrap:anywhere}.out-screen-table .inv-table tbody td:before,.out-screen-table .inv-table tbody th:before{font-size:9px;font-weight:750;color:#718096}.out-screen-table .inv-table tbody td:nth-child(1):before{content:"#"}.out-screen-table .inv-table tbody td:nth-child(2):before{content:"Screen ID"}.out-screen-table .inv-table tbody th:nth-child(3):before{content:"Screen Name"}.out-screen-table .inv-table tbody td:nth-child(4):before{content:"Screen Type"}.out-screen-table .inv-table tbody td:nth-child(5):before{content:"Location"}.out-screen-table .inv-table tbody td:nth-child(6):before{content:"Running Ads"}.out-screen-table .inv-table tbody td:nth-child(7):before{content:"Price / Ad"}.out-screen-table .inv-table tbody td:nth-child(8):before{content:"Monthly Revenue"}.out-screen-table .inv-table tbody td:nth-child(9):before{content:"Status"}.out-screen-table .inv-table tbody td:nth-child(10):before{content:"Actions"}.out-screen-table .inv-table tbody td:last-child{grid-column:1/-1}.out-screen-table .inv-table tbody tr:has(.inv-empty){display:block}.out-screen-table .inv-empty{display:block!important;padding:14px!important}.out-row-actions{display:flex!important;flex-direction:row!important;gap:9px!important}}
@media(max-width:560px){.out-screen-table .inv-table tbody th:nth-child(2):before{content:"Name"}.out-screen-table .inv-table tbody td:nth-child(3):before{content:"Shop-Name"}.out-screen-table .inv-table tbody td:nth-child(4):before{content:"Number"}.out-screen-table .inv-table tbody td:nth-child(5):before{content:"Address"}.out-screen-table .inv-table tbody td:nth-child(6):before{content:"Product"}.out-screen-table .inv-table tbody td:nth-child(7):before{content:"Quantity"}.out-screen-table .inv-table tbody td:nth-child(8):before{content:"Status"}.out-screen-table .inv-table tbody td:nth-child(9):before{content:"Follow Up"}.out-screen-table .inv-table tbody td:nth-child(10):before{content:"Actions"}}
@media(max-width:560px){.out-screen-table .inv-table tbody td:nth-child(6):before{content:"Product Name"}.out-screen-table .inv-table tbody td:nth-child(7):before{content:"Product Size"}.out-screen-table .inv-table tbody td:nth-child(8):before{content:"Quantity"}.out-screen-table .inv-table tbody td:nth-child(9):before{content:"Status"}.out-screen-table .inv-table tbody td:nth-child(10):before{content:"Remarks"}.out-screen-table .inv-table tbody td:nth-child(11):before{content:"Actions"}}
</style>
@if ($screensPage)
    <nav class="out-crumb" aria-label="Breadcrumb"><a href="{{ route('outreach-dashboard.index') }}">Outreach</a><span aria-hidden="true">›</span><strong aria-current="page">Screens</strong></nav>
@endif
<div class="inv-head">
    <div class="out-head">
        <span class="inv-icon {{ $screensPage ? 'inv-sold' : 'inv-outreach' }}"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M3 4h18v13H3zM12 17v4m-5 0h10"/></svg></span>
        <div><h1>{{ $title }}</h1>@if ($screensPage)<p>Manage all outreach display screens, running advertisements and pricing.</p>@elseif ($section === 'overview')<p>Manage outdoor &amp; partner screens, run advertisements and track revenue.</p>@endif</div>
    </div>
    <div class="inv-actions">
        @if ($tab === 'screens')
            <form method="POST" action="{{ route('outreach-dashboard.import') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="tab" value="screens">
                <input class="sr-only" type="file" name="workbook" accept=".xls,.xlsx" required onchange="this.form.requestSubmit()">
                <button class="inv-button" type="button" onclick="this.previousElementSibling.click()">Import Excel</button>
            </form>
        @endif
        <a class="inv-button" href="{{ route('outreach-dashboard.export', request()->except(['page', 'export']) + ['tab' => $tab]) }}">Export Excel</a>
        @if (in_array($section, ['overview', 'revenue', 'reports'], true))
            <form action="{{ $action }}" method="GET">
                @foreach (request()->only(['q', 'status', 'tab']) as $key => $value)
                    @if (is_string($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
                @endforeach
                <select class="inv-control" name="period" aria-label="Revenue period" onchange="this.form.submit()">
                    <option value="month" @selected($period === 'month')>{{ $month->format('M j, Y') }} – {{ $month->copy()->endOfMonth()->format('M j, Y') }}</option>
                    <option value="previous" @selected($period === 'previous')>Last Month</option>
                    <option value="all" @selected($period === 'all')>All Time</option>
                </select>
                <noscript><button class="inv-button">Apply</button></noscript>
            </form>
        @endif
        @if (in_array($tab, ['screens', 'advertisements', 'campaigns'], true))
            <a class="inv-button inv-primary" href="{{ route('outreach-dashboard.create', $tab) }}">＋ {{ ['screens' => 'Add Screen', 'advertisements' => 'Add Advertisement', 'campaigns' => 'Add Campaign'][$tab] }}</a>
        @endif
    </div>
</div>

@if ($screensPage || in_array($section, ['overview', 'reports'], true))
    <div class="inv-kpis out-kpis {{ $screensPage ? 'out-screens-kpis' : '' }}">
        @foreach ($displayCards as $label => $value)
            @php $color = $cardColors[$loop->index]; @endphp
            <div class="inv-kpi inv-{{ $color }}">
                <span class="inv-icon"><svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $cardIcons[$loop->index] }}"/></svg></span>
                <span><strong>{{ str_contains($label, 'Revenue') ? \App\Models\ScreenSale::money($value) : number_format($value) }}</strong><small>{{ $label }}</small></span>
            </div>
        @endforeach
    </div>
@endif
@if (in_array($section, ['overview', 'reports'], true))
    <div class="inv-grid out-charts">
        <section class="inv-card">
            <h2>Outreach Revenue Trend</h2>
            <svg class="out-trend" viewBox="0 0 480 147" role="img" aria-label="Six month outreach revenue trend">
                @for ($line = 0; $line <= 4; $line++)
                    <line x1="28" y1="{{ 22 + $line * 22.5 }}" x2="464" y2="{{ 22 + $line * 22.5 }}" stroke="#e6edf5"/>
                @endfor
                <polygon points="28,112 {{ implode(' ', $points) }} 448,112" fill="#eee0ff"/>
                <polyline points="{{ implode(' ', $points) }}" fill="none" stroke="#8d28ee" stroke-width="3" stroke-linejoin="round"/>
                @foreach ($trend as $label => $amount)
                    @php [$x, $y] = explode(',', $points[$loop->index]); @endphp
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="4" fill="white" stroke="#8d28ee" stroke-width="2"/>
                    <text x="{{ $x }}" y="{{ $y - 9 }}" text-anchor="{{ $loop->first ? 'start' : ($loop->last ? 'end' : 'middle') }}" fill="#23243b" font-size="11" font-weight="700">{{ $amount >= 10000000 ? '₹'.round($amount / 10000000, 1).'L' : \App\Models\ScreenSale::money($amount) }}</text>
                    <text x="{{ $x }}" y="135" text-anchor="middle" fill="#405171" font-size="12">{{ $label }}</text>
                @endforeach
            </svg>
        </section>
        <section class="inv-card">
            <h2>Screens by Type</h2>
            <div class="inv-chart out-types">
                <div class="inv-ring" style="background:conic-gradient({{ implode(', ', $segments) }})"><div><strong>{{ number_format($screenTotal) }}</strong>Screens</div></div>
                <div class="inv-legend">
                    @foreach ($colors as $type => $color)
                        <div style="--inv-color:{{ $color }}"><i></i><span>{{ $type }}</span><strong>{{ number_format($types[$type] ?? 0) }}</strong></div>
                    @endforeach
                </div>
            </div>
        </section>
        <section class="inv-card">
            <h2>Campaign Status</h2>
            <div class="out-chart-status">
                @foreach ($campaignStatuses as $status)
                    <div class="inv-{{ $campaignColors[$status] }}"><span><i></i>{{ $status }}</span><strong>{{ number_format($campaigns[$status] ?? 0) }}</strong></div>
                @endforeach
            </div>
        </section>
    </div>
@endif

@if ($screensPage)
    <form method="GET" action="{{ $action }}" class="out-screen-filters">
        @if (request()->filled('q'))<input type="hidden" name="q" value="{{ request()->string('q') }}">@endif
        @foreach (['type' => ['Screen Type', 'All Types', $typeOptions], 'location' => ['Location', 'All Locations', $locations], 'status' => ['Status', 'All Status', $screenStatuses]] as $field => [$label, $placeholder, $options])
            <label>{{ $label }}
                <select class="inv-control" name="{{ $field }}" onchange="this.form.requestSubmit()">
                    <option value="">{{ $placeholder }}</option>
                    @foreach ($options as $option)<option value="{{ $option }}" @selected(request($field) === $option)>{{ $option }}</option>@endforeach
                </select>
            </label>
        @endforeach
        <a class="inv-button out-reset" href="{{ $action }}">↻ Reset</a>
        <noscript><button class="inv-button">Apply</button></noscript>
    </form>
@endif
<section class="inv-card {{ $screensPage ? 'out-screen-table' : '' }}">
    @unless ($screensPage)
    <div class="out-list-head">
        @if ($section === 'overview')
            <nav class="out-tabs" aria-label="Outreach records">
                @foreach ($tabs as $key => $label)
                    <a class="inv-button {{ $tab === $key ? 'inv-primary' : '' }}" href="{{ $key === 'revenue' ? route('outreach-dashboard.section', ['section' => 'reports', 'period' => $period]) : route('outreach-dashboard.index', ['tab' => $key, 'period' => $period]) }}">{{ $label }}</a>
                @endforeach
            </nav>
        @endif
        <form class="out-filter" method="GET" action="{{ $action }}">
            @if ($section === 'overview')<input type="hidden" name="tab" value="{{ $tab }}">@endif
            <input type="hidden" name="period" value="{{ $period }}">
            <input class="inv-control" type="search" name="q" value="{{ request()->string('q') }}" placeholder="{{ $tab === 'screens' ? 'Search by screen ID, location…' : 'Search by name…' }}" aria-label="Search outreach records">
            <select class="inv-control" name="status" aria-label="Filter by status">
                <option value="">All Status</option>
                @foreach ($tab === 'campaigns' ? $campaignStatuses : ($tab === 'screens' ? $screenStatuses : ['Active', 'Inactive']) as $status)
                    <option @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <button class="inv-button">Filter</button>
        </form>
    </div>
    @endunless
    @php

    $headings = match ($tab) {
        'screens' => ['Name', 'Shop-Name', 'Number', 'Address', 'Product Name', 'Product Size', 'Quantity', 'Status', 'Remarks', 'Actions'],
        'campaigns' => ['Campaign', 'Start Date', 'End Date', 'Status', 'Actions'],
        default => ['Advertisement', 'Screen', 'Campaign', 'Revenue', 'Revenue Date', 'Status', 'Actions'],
    };
    $kind = in_array($tab, ['revenue', 'reports'], true) ? 'advertisements' : $tab;
@endphp
<div class="inv-table-wrap">
    <table class="inv-table">
        <thead><tr><th scope="col">#</th>@foreach ($headings as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $rows->firstItem() + $loop->index }}</td>
                    @if ($tab === 'screens')
                        @php $screenCode = $row->screen_code ?? 'SCR-'.str_pad((string) $row->id, 3, '0', STR_PAD_LEFT); @endphp
                        <th scope="row">{{ $row->name }}</th>
                        <td>{{ $row->shop_name ?: '—' }}</td>
                        <td>{{ \App\Support\ExcelRows::plainNumber($row->number) ?: '—' }}</td>
                        <td>{{ $row->address ?: '—' }}</td>
                        <td>{{ $row->product_name ?: '—' }}</td>
                        <td>{{ $row->screen_size ?: '—' }}</td>
                        <td>{{ $row->quantity ?? '—' }}</td>
                        <td><span class="inv-pill {{ in_array($row->status, ['Active', 'Agree'], true) ? 'inv-available' : (in_array($row->status, ['Maintenance', 'Follow Up'], true) ? 'inv-amber' : 'inv-sold') }}">{{ $row->status }}</span></td>
                        <td>{{ $row->remarks ?: '—' }}</td>
                    @elseif ($tab === 'campaigns')
                        <th scope="row">{{ $row->name }}</th>
                        <td>{{ \Illuminate\Support\Carbon::parse($row->start_date)->format('d M Y') }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($row->end_date)->format('d M Y') }}</td>
                    @else
                        <th scope="row">{{ $row->name }}</th>
                        <td>{{ $row->screen_name }}</td><td>{{ $row->campaign_name ?? '—' }}</td>
                        <td>{{ \App\Models\ScreenSale::money((int) $row->revenue_paise) }}</td>
                        <td>{{ $row->revenue_date ? \Illuminate\Support\Carbon::parse($row->revenue_date)->format('d M Y') : '—' }}</td>
                    @endif
                    @unless ($tab === 'screens')
                        <td><span class="inv-pill {{ ['Active' => 'inv-available', 'Running' => 'inv-available', 'Scheduled' => 'inv-rental', 'Completed' => 'inv-outreach', 'Maintenance' => 'inv-amber'][$row->status] ?? 'inv-sold' }}">{{ $row->status }}</span></td>
                    @endunless
                    <td class="out-row-actions">
                        <a href="{{ route('outreach-dashboard.edit', [$kind, $row->id, 'view' => 'yes']) }}" aria-label="View {{ $row->name }}" title="View"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></a>
                        <a href="{{ route('outreach-dashboard.edit', [$kind, $row->id]) }}" aria-label="Edit {{ $row->name }}" title="Edit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 5 4 4M4 20l4-.8L20 7a2.8 2.8 0 0 0-4-4L4.8 15.2 4 20Z"/></svg></a>
                        @if ($screensPage)
                            <details class="out-more"><summary aria-label="More for {{ $screenCode }}">⋮</summary><div class="out-more-panel"><input aria-label="Screen ID" value="{{ $screenCode }}" readonly onfocus="this.select()"></div></details>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ count($headings) + 1 }}" class="inv-empty">No matching records.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

</section>
<div class="out-pages">
    @php $unit = $screensPage ? 'screens' : 'records'; @endphp
    <span>{{ $rows->count() ? 'Showing '.$rows->firstItem().' to '.$rows->lastItem().' of '.$rows->total().' '.$unit : '0 '.$unit }}</span>
    @if ($rows->hasPages())
        <nav class="out-page-links" aria-label="Outreach pages">
            @if ($rows->previousPageUrl())<a href="{{ $rows->previousPageUrl() }}" aria-label="Previous page">‹</a>@endif
            @foreach ($rows->getUrlRange(max(1, $rows->currentPage() - 2), min($rows->lastPage(), $rows->currentPage() + 2)) as $number => $url)
                @if ($number === $rows->currentPage())<span aria-current="page">{{ $number }}</span>@else<a href="{{ $url }}">{{ $number }}</a>@endif
            @endforeach
            @if ($rows->nextPageUrl())<a href="{{ $rows->nextPageUrl() }}" aria-label="Next page">›</a>@endif
        </nav>
    @endif
</div>
@endsection
