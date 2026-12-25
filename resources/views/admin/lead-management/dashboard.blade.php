@extends('layouts.admin')

@section('content')
<main class="lead-page">
    {{-- Dashboard summary, charts and leads --}}    
<div class="lead-heading">        
<div>            
<p>Lead Management 
<span>›
</span> Lead Dashboard
</p>            
<h1>Lead Management
</h1>            
<small>Track where leads come from, assign them to the right team, and move them through the sales pipeline.
</small>        
</div>        
<div class="flex items-center gap-2">        
<form method="POST" action="{{ route('sales.upload-import') }}" enctype="multipart/form-data">            
@csrf            
<input id="lead-import-file-dashboard" type="file" name="workbook" accept=".xlsx" class="sr-only" required onchange="this.form.requestSubmit()">            
<label for="lead-import-file-dashboard" class="cursor-pointer rounded-lg border border-red-200 bg-white px-4 py-2.5 font-semibold text-red-700">Import Excel
</label>        
</form>        
<a class="lead-create" href="{{ route('sales.create') }}">＋ Create Lead
</a>        
</div>    
</div>    
@php        $cardStyles = [            ['#fff1f4', '#dc1427', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m20 0v-2a4 4 0 0 0-3-4M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm5-4a4 4 0 0 1 0 8'],            ['#f2fcf3', '#178429', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M13 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm6 1v8m-4-4h8'],            ['#fffaef', '#b86c00', 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM7 12l3 3 7-7'],            ['#faf3ff', '#862ad0', 'M22 12a10 10 0 1 1-10-10m6 10a6 6 0 1 1-6-6m0 6 9-9m-4 0h4v4'],            ['#f1fcf2', '#178429', 'M3 12l4-7 5 2 5-2 4 7-6 7-3-2-3 2-6-7Zm9-5-3 4 3 2 3-2'],
            ['#f3f8ff', '#1765ad', 'M12 3v10m-4-4 4 4 4-4M5 15v5h14v-5'],
            ['#f3f3f4', '#596579', 'm5 12 4 4L19 6'],        ];        $colors = ['#e20d20', '#ff4653', '#ff727b', '#ff9ba3', '#ffc0c6', '#ffdde0'];    
@endphp    
<div class="lead-cards">        
@foreach ($cards as $label => [$count, $filters])            
@php [$tint, $ink, $icon] = $cardStyles[$loop->index]; 
@endphp            
<a class="lead-card" style="--tint:{{ $tint }};--ink:{{ $ink }}" href="{{ route('sales.index', $filters) }}">                
<span class="lead-card-icon">
<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
<path d="{{ $icon }}"/>
</svg>
</span>                
<span>
<strong>{{ number_format($count) }}
</strong>
<small>{{ $label }}
</small>
</span>            
</a>        
@endforeach    
</div>    
<div class="lead-charts">        
@foreach (['source' => 'Lead Source Breakdown', 'platform' => 'Platform Wise Leads', 'assignment' => 'Assignment Summary'] as $field => $heading)            
@php                $counts = $breakdowns[$field] ?? ['Assigned' => $assigned, 'Unassigned' => $total - $assigned];                $segments = [];                $end = 0;                foreach ($counts as $count) {                    $start = $end;                    $end += $total ? 100 * $count / $total : 0;                    $segments[] = $colors[count($segments)] . " $start% $end%";                }                $segments[] = "#f3ebee $end% 100%";            
@endphp            
<section class="lead-chart">                
<h2>{{ $heading }}
</h2>                
<div class="lead-chart-body">                    
@if ($field !== 'platform')                        
<div class="lead-ring" style="background:conic-gradient({{ implode(', ', $segments) }})">                            
<div class="lead-ring-center">
<strong>{{ number_format($total) }}
</strong>Leads
</div>                        
</div>                    
@endif                    
<div class="lead-legend">                        
@forelse ($counts as $label => $count)                            
<div class="lead-legend-row">                                
<span class="lead-legend-label">                                    
@if ($field !== 'platform') 
<i class="lead-dot" style="background:{{ $colors[$loop->index] }}">
</i> 
@endif                                    
<span>{{ $label ?: 'Not recorded' }}
</span>                                
</span>                                
@if ($field === 'platform')                                    
<span class="lead-track" aria-hidden="true">
<i style="width:{{ $total ? 100 * $count / $total : 0 }}%">
</i>
</span>                                
@endif                                
<strong>{{ number_format($count) }}
</strong>                            
</div>                        
@empty                            
<span class="text-slate-500">No leads yet
</span>                        
@endforelse                    
</div>                
</div>            
</section>        
@endforeach    
</div>    
@php        $monthlyMax = max(1, $monthlyTrend->max('total') ?? 0);        $quarterlyMax = max(1, $quarterlyTrend->max('total') ?? 0);        $monthlyMetricMax = ['high' => max(1, $monthlyTrend->max(fn ($entry) => $entry['priorities']['High'])), 'medium' => max(1, $monthlyTrend->max(fn ($entry) => $entry['priorities']['Medium'])), 'low' => max(1, $monthlyTrend->max(fn ($entry) => $entry['priorities']['Low'])), 'demo' => max(1, $monthlyTrend->max('demos')), 'converted' => max(1, $monthlyTrend->max('converted'))];        $quarterlyMetricMax = ['high' => max(1, $quarterlyTrend->max(fn ($entry) => $entry['priorities']['High'])), 'medium' => max(1, $quarterlyTrend->max(fn ($entry) => $entry['priorities']['Medium'])), 'low' => max(1, $quarterlyTrend->max(fn ($entry) => $entry['priorities']['Low'])), 'demo' => max(1, $quarterlyTrend->max('demos')), 'converted' => max(1, $quarterlyTrend->max('converted'))];        $priorityColors = ['High' => '#e20d20', 'Medium' => '#f08c00', 'Low' => '#188b45', 'Not recorded' => '#9aa4b2'];        $priorityTotal = max(1, (int) $priorityBreakdown->sum());        $priorityStops = [];        $priorityEnd = 0;        foreach ($priorityBreakdown as $priority => $count) {            $priorityStart = $priorityEnd;            $priorityEnd += $count * 100 / $priorityTotal;            $priorityStops[] = ($priorityColors[$priority] ?? '#862ad0')." $priorityStart% $priorityEnd%";        }        $priorityGradient = $priorityStops ? 'conic-gradient('.implode(', ', $priorityStops).')' : '#f3ebee';    
@endphp    
<div class="lead-extra-charts">        
<section class="lead-chart lead-trend-chart">            
<div class="lead-trend-heading">
<h2>Lead Trend
</h2>
<div class="lead-trend-switch" role="group" aria-label="Lead trend period">
<button type="button" class="active" data-lead-trend="monthly" aria-pressed="true">Monthly
</button>
<button type="button" data-lead-trend="quarterly" aria-pressed="false">Quarterly
</button>
</div>
</div>            
<div class="lead-trend-priority-key">
@foreach ($priorityColors as $priority => $color)
<span>
<i style="background:{{ $color }}">
</i>{{ $priority }}
</span>
@endforeach
</div>            
<div class="lead-trend-panel" data-lead-trend-panel="monthly">                
<h3>Monthly Leads ({{ now('Asia/Kolkata')->year }})
</h3>                
<div class="lead-plot" aria-label="Monthly leads chart">
<div class="lead-plot-year">Year total 
<strong>{{ $monthlyTrend->sum('total') }}
</strong>
</div>
@foreach ($monthlyTrend as $label => $entry)
<div class="lead-plot-row">
<strong class="lead-plot-period">{{ $label }}
</strong>
<div class="lead-plot-main">
<span class="lead-plot-bar">
@foreach ($entry['priorities'] as $priority => $count)
<i title="{{ $priority }}: {{ $count }}" style="width:{{ 100 * $count / $monthlyMax }}%;background:{{ $priorityColors[$priority] }}">
@if ($count){{ $count }}
@endif
</i>
@endforeach
</span>
<strong class="lead-plot-total">{{ $entry['total'] }}
</strong>
</div>
<div class="lead-plot-outcomes">
<span class="high">
<small>High
</small>
<b>{{ $entry['priorities']['High'] }}
</b>
</span>
<span class="medium">
<small>Medium
</small>
<b>{{ $entry['priorities']['Medium'] }}
</b>
</span>
<span class="low">
<small>Low
</small>
<b>{{ $entry['priorities']['Low'] }}
</b>
</span>
<span class="demo">
<small>Demo
</small>
<b>{{ $entry['demos'] }}
</b>
</span>
<span class="converted">
<small>Converted
</small>
<b>{{ $entry['converted'] }}
</b>
</span>
</div>
</div>
@endforeach
</div>                
<div class="lead-detail-table-wrap">
<table class="lead-detail-table">
<thead>
<tr>
<th>Month
</th>
<th>Total
</th>
<th>High
</th>
<th>Medium
</th>
<th>Low
</th>
<th>Demo
</th>
<th>Converted
</th>
</tr>
</thead>
<tbody>
@foreach ($monthlyTrend as $label => $entry)
<tr>
<th>{{ $label }}
</th>
<td class="lead-detail-total">
<strong>{{ $entry['total'] }}
</strong>
<span class="lead-detail-bar">
@foreach ($entry['priorities'] as $priority => $count)
<i title="{{ $priority }}: {{ $count }}" style="width:{{ 100 * $count / $trendMax }}%;background:{{ $priorityColors[$priority] }}">
</i>
@endforeach
</span>
</td>
<td>{{ $entry['priorities']['High'] }}
</td>
<td>{{ $entry['priorities']['Medium'] }}
</td>
<td>{{ $entry['priorities']['Low'] }}
</td>
<td>{{ $entry['demos'] }}
</td>
<td>{{ $entry['converted'] }}
</td>
</tr>
@endforeach
</tbody>
<tfoot>
<tr>
<th>Year Total
</th>
<td>{{ $monthlyTrend->sum('total') }}
</td>
<td>{{ $monthlyTrend->sum(fn ($entry) => $entry['priorities']['High']) }}
</td>
<td>{{ $monthlyTrend->sum(fn ($entry) => $entry['priorities']['Medium']) }}
</td>
<td>{{ $monthlyTrend->sum(fn ($entry) => $entry['priorities']['Low']) }}
</td>
<td>{{ $monthlyTrend->sum('demos') }}
</td>
<td>{{ $monthlyTrend->sum('converted') }}
</td>
</tr>
</tfoot>
</table>
</div>            
</div>            
<div class="lead-trend-panel" data-lead-trend-panel="quarterly" hidden>                
<h3>Quarterly Leads ({{ now('Asia/Kolkata')->year }})
</h3>                
<div class="lead-plot" aria-label="Quarterly leads chart">
<div class="lead-plot-year">Year total 
<strong>{{ $quarterlyTrend->sum('total') }}
</strong>
</div>
@foreach ($quarterlyTrend as $label => $entry)
<div class="lead-plot-row">
<strong class="lead-plot-period">{{ $label }}
</strong>
<div class="lead-plot-main">
<span class="lead-plot-bar">
@foreach ($entry['priorities'] as $priority => $count)
<i title="{{ $priority }}: {{ $count }}" style="width:{{ 100 * $count / $quarterlyMax }}%;background:{{ $priorityColors[$priority] }}">
@if ($count){{ $count }}
@endif
</i>
@endforeach
</span>
<strong class="lead-plot-total">{{ $entry['total'] }}
</strong>
</div>
<div class="lead-plot-outcomes">
<span class="high">
<small>High
</small>
<b>{{ $entry['priorities']['High'] }}
</b>
</span>
<span class="medium">
<small>Medium
</small>
<b>{{ $entry['priorities']['Medium'] }}
</b>
</span>
<span class="low">
<small>Low
</small>
<b>{{ $entry['priorities']['Low'] }}
</b>
</span>
<span class="demo">
<small>Demo
</small>
<b>{{ $entry['demos'] }}
</b>
</span>
<span class="converted">
<small>Converted
</small>
<b>{{ $entry['converted'] }}
</b>
</span>
</div>
</div>
@endforeach
</div>                
<div class="lead-detail-table-wrap">
<table class="lead-detail-table">
<thead>
<tr>
<th>Quarter
</th>
<th>Period
</th>
<th>Total
</th>
<th>High
</th>
<th>Medium
</th>
<th>Low
</th>
<th>Demo
</th>
<th>Converted
</th>
</tr>
</thead>
<tbody>
@foreach ($quarterlyTrend as $label => $entry)
<tr>
<th>{{ $label }}
</th>
<td>{{ ['Q1' => 'Jan–Mar', 'Q2' => 'Apr–Jun', 'Q3' => 'Jul–Sep', 'Q4' => 'Oct–Dec'][$label] }}
</td>
<td class="lead-detail-total">
<strong>{{ $entry['total'] }}
</strong>
<span class="lead-detail-bar">
@foreach ($entry['priorities'] as $priority => $count)
<i title="{{ $priority }}: {{ $count }}" style="width:{{ 100 * $count / $trendMax }}%;background:{{ $priorityColors[$priority] }}">
</i>
@endforeach
</span>
</td>
<td>{{ $entry['priorities']['High'] }}
</td>
<td>{{ $entry['priorities']['Medium'] }}
</td>
<td>{{ $entry['priorities']['Low'] }}
</td>
<td>{{ $entry['demos'] }}
</td>
<td>{{ $entry['converted'] }}
</td>
</tr>
@endforeach
</tbody>
<tfoot>
<tr>
<th colspan="2">Year Total
</th>
<td>{{ $quarterlyTrend->sum('total') }}
</td>
<td>{{ $quarterlyTrend->sum(fn ($entry) => $entry['priorities']['High']) }}
</td>
<td>{{ $quarterlyTrend->sum(fn ($entry) => $entry['priorities']['Medium']) }}
</td>
<td>{{ $quarterlyTrend->sum(fn ($entry) => $entry['priorities']['Low']) }}
</td>
<td>{{ $quarterlyTrend->sum('demos') }}
</td>
<td>{{ $quarterlyTrend->sum('converted') }}
</td>
</tr>
</tfoot>
</table>
</div>            
</div>        
</section>        
<section class="lead-chart lead-priority-chart">            
<h2>Leads by Priority
</h2>            
<div class="lead-chart-body">                
<div class="lead-ring" style="background:{{ $priorityGradient }}">
<div class="lead-ring-center">
<strong>{{ number_format($priorityBreakdown->sum()) }}
</strong>Leads
</div>
</div>                
<div class="lead-legend">
@forelse (['High', 'Medium', 'Low', 'Not recorded'] as $priority)
<div class="lead-legend-row">
<span class="lead-legend-label">
<i class="lead-dot" style="background:{{ $priorityColors[$priority] }}">
</i>
<span>{{ $priority }}
</span>
</span>
<strong>{{ number_format($priorityBreakdown[$priority] ?? 0) }}
</strong>
</div>
@empty
<span>No leads yet
</span>
@endforelse
</div>            
</div>        
</section>    
</div>    
<script>        document.querySelectorAll('.lead-trend-chart').forEach(chart => {            chart.querySelectorAll('[data-lead-trend]').forEach(button => button.addEventListener('click', () => {                const selected = button.dataset.leadTrend;                chart.querySelectorAll('[data-lead-trend]').forEach(item => {                    const active = item === button;                    item.classList.toggle('active', active);                    item.setAttribute('aria-pressed', active ? 'true' : 'false');                });                chart.querySelectorAll('[data-lead-trend-panel]').forEach(panel => {                    panel.hidden = panel.dataset.leadTrendPanel !== selected;                });            }));        });    
</script>    
<nav aria-label="Lead views" class="lead-tabs">
        
<a href="{{ route('sales.export', request()->except(['page', 'export'])) }}" class="rounded-lg border border-red-200 bg-white px-3 py-2 font-semibold text-red-700">Export Excel
</a>
        
@foreach (['All Leads' => [], 'Assigned' => ['assignment' => 'assigned'], 'Unassigned' => ['assignment' => 'unassigned'], 'In Progress' => ['stage' => 'progress'], 'Converted' => ['stage' => 'Close']] as $label => $filters)
            
<a href="{{ route('sales.index', $filters) }}" class="rounded-lg border border-red-100 px-3 py-2 font-semibold {{ request()->only(['assignment', 'stage']) == $filters ? 'bg-brand text-white' : 'bg-white text-red-700' }}">{{ $label }}
</a>
        
@endforeach
    
</nav>
    
<form method="GET" action="{{ route('sales.index') }}" class="lead-filters mb-4 flex flex-wrap items-end gap-3 text-sm">
        
@if (is_string(request('assignment')))
            
<input type="hidden" name="assignment" value="{{ request('assignment') }}">
        
@endif
        
@foreach ($options + ['priority' => \App\Models\SalesLead::PRIORITIES, 'stage' => [...\App\Models\SalesLead::STAGES, 'progress']] as $key => $values)
            
<label>{{ ucfirst($key) }}
                
<select name="{{ $key }}" class="block rounded-lg border border-slate-200 bg-white p-2">
                    
<option value="">All
</option>
                    
@foreach ($values as $value)
<option value="{{ $value }}" @selected(request($key) === $value)>{{ $key === 'stage' && $value === 'progress' ? 'In Progress' : $value }}
</option>
@endforeach
                
</select>
            
</label>
        
@endforeach
        
<label>Assigned to
            
<select name="assignee" class="block rounded-lg border border-slate-200 bg-white p-2">
                
<option value="">All workers
</option>
                
@foreach ($assignees as $assignee)
                    
<option value="{{ $assignee }}" @selected(request('assignee') === $assignee)>{{ $assignee }}
</option>
                
@endforeach
            
</select>
        
</label>
        
<label>Create date
<input type="date" name="date" value="{{ request()->string('date') }}" class="block rounded-lg border border-slate-200 p-2">
</label>
        @error('date') 
<span role="alert" class="text-red-700">{{ $message }}
</span> @enderror
        
<label>Search
<input name="q" value="{{ request()->string('q') }}" placeholder="Lead ID, name, company or phone" class="block rounded-lg border border-slate-200 p-2">
</label>
        
<button class="rounded-lg border border-slate-200 bg-white px-3 py-2 font-semibold">Apply
</button>
    
</form>
    
<div class="lead-desktop-table overflow-x-auto rounded-xl border border-slate-200 bg-white">
        
<table class="lead-table">
            
<thead class="bg-red-50" style="white-space: nowrap">
                
<tr>
@foreach (['S.No.', 'Lead ID', 'Company', 'Create-Date', 'Full-Name', 'Phone', 'City', 'First-Call', 'First-Call-Date', 'Lead Type', 'Source', 'Platform', 'Campaign', 'Created By', 'Assigned To', 'Assignment', 'Priority', 'Status', 'Remarks', 'Actions'] as $heading)
<th scope="col" class="p-3">{{ $heading }}
</th>
@endforeach
</tr>
            
</thead>
            
<tbody>
                
@forelse ($leads as $lead)
                    
<tr class="border-t border-slate-100">
                        
<td class="whitespace-nowrap p-3">{{ $leads->firstItem() + $loop->index }}
</td>
                        
<td class="whitespace-nowrap p-3 font-semibold">LD-{{ str_pad((string) $lead->id, 4, '0', STR_PAD_LEFT) }}
</td>
                        
<td class="p-3">{{ $lead->company ?: 'â€”' }}
</td>
                        
<td class="whitespace-nowrap p-3">{{ $lead->lead_date?->format('d M Y') ?? $lead->created_at?->timezone('Asia/Kolkata')->format('d M Y') ?? '—' }}
</td>
                        
<td class="p-3">{{ $lead->name }}
</td>
                        
<td class="p-3">{{ $lead->phone ?: '—' }}
</td>
                        
<td class="p-3">{{ $lead->city ?: '—' }}
</td>
                        
<td class="p-3">{{ $lead->first_call ?: '—' }}
</td>
                        
<td class="whitespace-nowrap p-3">{{ $lead->first_call_date?->format('d M Y') ?? '—' }}
</td>
                        
<td class="p-3">{{ $lead->lead_type ?? '-' }}
</td>
                        
@foreach (['source','platform','campaign'] as $field)
                            
<td class="p-3">{{ $lead->$field ?? '—' }}
</td>
                        
@endforeach
                        
<td class="p-3">{{ $lead->creator?->name ?? '—' }}
</td>
                        
<td class="p-3">{{ $lead->assigned_name ?: ($lead->assignee?->name ?? "-") }}
</td>
                        
<td class="p-3">
<span @class(["rounded-full px-2 py-1 text-xs font-semibold", "bg-green-50 text-green-700" => ($lead->assigned_name || $lead->assigned_to), "bg-slate-100 text-slate-600" => (!$lead->assigned_name && !$lead->assigned_to)])>{{ ($lead->assigned_name || $lead->assigned_to) ? "Assigned" : "Unassigned" }}
</span>
</td>
                        
@foreach (['priority','stage','remarks'] as $field)
                            
<td class="p-3">{{ $field === 'remarks' ? \Illuminate\Support\Str::limit($lead->remarks ?? '', 100) : ($lead->$field ?? '—') }}
</td>
                        
@endforeach
                        
<td class="p-3">
<a class="rounded-lg border border-slate-200 px-3 py-2 text-blue-700" href="{{ route('sales.edit', $lead) }}">Edit
</a>
</td>
                    
</tr>
                
@empty
                    
<tr>
<td colspan="21" class="p-5 text-center text-slate-600">No matching leads.
</td>
</tr>
                
@endforelse
            
</tbody>
        
</table>
    
</div>
    
<div class="lead-mobile-cards">
        
@forelse ($leads as $lead)
            
<article class="lead-mobile-card">
                
<div class="lead-mobile-card-head">
                    
<div>
<strong>{{ $lead->name ?: '—' }}
</strong>
@if ($lead->company)
<span>{{ $lead->company }}
</span>
@endif
</div>
                    
<span class="lead-mobile-badge">{{ $lead->lead_type ?: $lead->stage }}
</span>
                
</div>
                
<div class="lead-mobile-grid">
                    
<div>
<small>CONTACT
</small>
<span>{{ $lead->phone ?: $lead->email ?: '—' }}
</span>
</div>
                    
<div>
<small>RECEIVED
</small>
<span>{{ $lead->lead_date?->format('d M Y') ?? $lead->created_at?->timezone('Asia/Kolkata')->format('d M Y') ?? '—' }}
</span>
</div>
                    
<div>
<small>SOURCE
</small>
<span>{{ $lead->source ?: '—' }}
</span>
</div>
                    
<div>
<small>PRODUCT / SECTION
</small>
<span>{{ $lead->product_interest ?: $lead->city ?: '—' }}
</span>
</div>
                
</div>
                
<div class="lead-mobile-actions">
                    
<details class="lead-mobile-view">
                        
<summary>View
</summary>
                        
<div class="lead-mobile-details">
                            
<p>
<b>Lead ID:
</b> LD-{{ str_pad((string) $lead->id, 4, '0', STR_PAD_LEFT) }}
</p>
                            
<p>
<b>First Call:
</b> {{ $lead->first_call ?: '—' }}
</p>
                            
<p>
<b>First Call Date:
</b> {{ $lead->first_call_date?->format('d M Y') ?? '—' }}
</p>
                            
<p>
<b>Platform:
</b> {{ $lead->platform ?: '—' }}
</p>
                            
<p>
<b>Campaign:
</b> {{ $lead->campaign ?: '—' }}
</p>
                            
<p>
<b>Assigned To:
</b> {{ $lead->assigned_name ?: ($lead->assignee?->name ?? '—') }}
</p>
                            
<p>
<b>Priority / Stage:
</b> {{ $lead->priority ?: '—' }} / {{ $lead->stage }}
</p>
                            
<p>
<b>Remarks:
</b> {{ $lead->remarks ?: '—' }}
</p>
                        
</div>
                    
</details>
                    
<a href="{{ route('sales.edit', $lead) }}">Edit
</a>
                
</div>
            
</article>
        
@empty
            
<p class="lead-mobile-empty">No matching leads.
</p>
        
@endforelse
    
</div>
    
<div class="mt-4">{{ $leads->links() }}
</div>
</main>
@endsection