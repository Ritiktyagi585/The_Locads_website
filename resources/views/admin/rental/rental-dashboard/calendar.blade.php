@extends('layouts.admin-panel')

@section('inventory')
@php
    $calendarStart = $month->copy()->startOfMonth()->startOfWeek(\Illuminate\Support\Carbon::SUNDAY);
    $calendarEnd = $month->copy()->endOfMonth()->endOfWeek(\Illuminate\Support\Carbon::SATURDAY);
    $calendarDays = [];
    for ($cursor = $calendarStart->copy(); $cursor->lte($calendarEnd); $cursor->addDay()) $calendarDays[] = $cursor->copy();
    $statCards = [
        ['all', 'Total Rentals', 'all'], ['active', 'Active', 'available'], ['scheduled', 'Scheduled', 'rental'], ['due', 'Due for Return', 'amber'], ['overdue', 'Overdue', 'sold'],
    ];
@endphp
<style>
.rc-page{max-width:1650px;margin:0 auto}.rc-head{display:flex;align-items:center;gap:13px;margin-bottom:15px}.rc-head-icon{width:58px;height:58px;display:grid;place-items:center;border-radius:16px;background:#fff0f1;color:#f21e2a;flex:none}.rc-head-icon svg{width:31px;height:31px}.rc-head h1{font-size:26px;font-weight:800;line-height:1.15;margin:0}.rc-head p{font-size:14px;color:#536078;margin:4px 0 0}.rc-stats{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:13px;margin-bottom:14px}.rc-stat{display:flex;align-items:center;gap:12px;min-width:0;padding:13px 15px;background:linear-gradient(140deg,#fff,color-mix(in srgb,var(--inv-tint) 34%,white));border:1px solid #e3e9f3;border-radius:15px;box-shadow:0 3px 8px #273c6509}.rc-stat-icon{width:49px;height:49px;display:grid;place-items:center;border-radius:13px;background:var(--inv-tint);color:var(--inv-color);flex:none}.rc-stat-icon svg{width:27px;height:27px}.rc-stat strong,.rc-stat small{display:block}.rc-stat strong{font-size:27px;line-height:1.1}.rc-stat small{font-size:13px;margin-top:4px}.rc-amber{--inv-color:#ce6500;--inv-tint:#fff2df}.rc-main{display:grid;grid-template-columns:minmax(0,2.05fr) minmax(300px,.95fr);gap:14px;align-items:start}.rc-calendar-card{padding:11px}.rc-calendar-toolbar{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:4px 2px 13px}.rc-month-controls{display:flex;gap:8px;align-items:center}.rc-month-title{display:flex;align-items:center;gap:9px;font-weight:800;font-size:17px}.rc-month-title svg{width:20px;height:20px;color:#182236}.rc-month-nav{width:38px;height:38px;padding:0;font-size:21px}.rc-today{color:#e51b25;border-color:#ffc5c9}.rc-calendar-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));border-left:1px solid #e2e8f2;border-top:1px solid #e2e8f2;border-radius:10px;overflow:hidden}.rc-weekday{height:39px;display:grid;place-items:center;background:#f6f8fc;border-right:1px solid #e2e8f2;border-bottom:1px solid #e2e8f2;font-weight:800;font-size:13px}.rc-weekday.weekend{color:#e51b25}.rc-day{height:clamp(105px,11vw,140px);min-width:0;padding:7px 6px;border-right:1px solid #e2e8f2;border-bottom:1px solid #e2e8f2;overflow:hidden;background:#fff}.rc-day.outside{background:#fafbfd}.rc-day-number{font-size:13px;font-weight:750;color:#202b40}.rc-day.outside .rc-day-number{color:#9aa4b4}.rc-day.weekend .rc-day-number{color:#e51b25}.rc-day.today{background:#fffafb}.rc-day.today .rc-day-number{display:inline-grid;place-items:center;width:24px;height:24px;border-radius:50%;background:#fa2029;color:#fff}.rc-events{display:grid;gap:4px;margin-top:5px}.rc-event{display:flex;align-items:center;gap:5px;min-width:0;padding:4px 6px;border-radius:8px;background:#e8f1ff;color:#17489a;font-size:11px;font-weight:750;text-decoration:none;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.rc-event-dot{width:8px;height:8px;border-radius:50%;background:currentColor;flex:none}.rc-event.active{background:#e5faeb;color:#06772e}.rc-event.scheduled{background:#e5f0ff;color:#075acb}.rc-event.due{background:#fff1d7;color:#ab5700}.rc-event.overdue{background:#ffeaec;color:#d21724}.rc-event.completed{background:#f0e8ff;color:#7026bd}.rc-more{font-size:10px;color:#64748b;padding-left:5px}.rc-side{display:grid;gap:14px}.rc-side .inv-card{padding:15px}.rc-card-head{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:10px}.rc-card-head h2{font-size:18px;font-weight:800;margin:0}.rc-card-head a{font-size:13px;font-weight:750;color:#e51b25;text-decoration:none}.rc-upcoming{display:grid;gap:0}.rc-upcoming-row{display:grid;grid-template-columns:39px minmax(0,1fr) auto;align-items:center;gap:9px;padding:10px 0;border-bottom:1px solid #edf1f7}.rc-upcoming-row:last-child{border:0;padding-bottom:0}.rc-product-icon{width:38px;height:32px;display:grid;place-items:center;background:#f1f4f9;border-radius:7px;color:#5a6a83}.rc-product-icon svg{width:24px;height:24px}.rc-upcoming-info{min-width:0}.rc-upcoming-info strong,.rc-upcoming-info small{display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.rc-upcoming-info strong{font-size:13px}.rc-upcoming-info small{font-size:12px;color:#526079;margin-top:2px}.rc-upcoming-date{font-size:11px;font-weight:650;color:#4b5870;white-space:nowrap}.rc-legend{display:grid;gap:10px}.rc-legend-row{display:grid;grid-template-columns:12px minmax(85px,.8fr) 1.5fr;gap:9px;align-items:center;font-size:12px}.rc-legend-dot{height:12px;width:12px;border-radius:50%}.rc-legend-row small{font-size:11px;color:#64748b}.rc-empty{padding:18px 8px;text-align:center;color:#718096;font-size:13px}
@media(max-width:1100px){.rc-main{grid-template-columns:1fr}.rc-side{grid-template-columns:1fr 1fr}}
@media(max-width:760px){.rc-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.rc-stat:first-child{grid-column:span 2}.rc-calendar-card{min-width:0;overflow:hidden;padding:7px}.rc-calendar-grid{width:100%;min-width:0;grid-template-columns:repeat(7,minmax(0,1fr))}.rc-calendar-toolbar{min-width:0;flex-wrap:wrap;justify-content:space-between;gap:7px;padding:3px 0 9px}.rc-month-controls{gap:4px;max-width:100%}.rc-month-nav{width:30px;height:32px;flex:none}.rc-month-title{gap:4px;min-width:0}.rc-month-title svg{display:none}.rc-month-title .inv-control{width:125px;max-width:100%;padding:0 5px;font-size:11px}.rc-calendar-toolbar>.inv-button{font-size:11px;padding:7px 9px}.rc-weekday{height:28px;font-size:10px}.rc-day{height:72px;padding:4px 2px}.rc-day-number{font-size:10px}.rc-day.today .rc-day-number{width:19px;height:19px}.rc-events{gap:2px;margin-top:3px}.rc-event{justify-content:center;padding:3px 1px;font-size:0;gap:0}.rc-event-dot{width:6px;height:6px}.rc-more{font-size:8px;padding-left:0}.rc-side{grid-template-columns:1fr}}
@media(max-width:430px){.rc-stats{gap:8px}.rc-stat{padding:10px}.rc-stat-icon{width:39px;height:39px}.rc-stat strong{font-size:22px}.rc-head h1{font-size:21px}}
</style>
<div class="rc-page">
    <div class="rc-head"><span class="rc-head-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 9h18"/></svg></span><div><h1>Rental Calendar</h1><p>Manage rental schedules, product allocation and return dates.</p></div></div>

    <div class="rc-stats">
        @foreach ($statCards as [$status, $label, $tone])
            <div class="rc-stat inv-{{ $tone }}"><span class="rc-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="{{ ['all' => 'M3 5h18v15H3zM3 10h18M8 2v6m8-6v6', 'active' => 'M5 12h4l2 3 5-7 3 4h2', 'scheduled' => 'M3 5h18v16H3zM3 10h18M8 2v6m8-6v6', 'due' => 'M20 4v6h-6M4 20v-6h6M5 10a8 8 0 0 1 13-4l2 4M4 14l2 4a8 8 0 0 0 13-4', 'overdue' => 'm12 3 10 18H2L12 3Zm0 7v4m0 3h.01'][$status] }}"/></svg></span><span><strong>{{ number_format($counts[$status] ?? 0) }}</strong><small>{{ $label }}</small></span></div>
        @endforeach
    </div>

    <div class="rc-main">
        <section class="inv-card rc-calendar-card">
            <div class="rc-calendar-toolbar">
                <div class="rc-month-controls">
                    <a class="inv-button rc-month-nav" href="{{ route('rentals.calendar', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}" aria-label="Previous month">‹</a>
                    <form method="GET" action="{{ route('rentals.calendar') }}" class="rc-month-title"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 9h18"/></svg><input type="month" name="month" value="{{ $month->format('Y-m') }}" class="inv-control" aria-label="Select calendar month" onchange="this.form.submit()"></form>
                    <a class="inv-button rc-month-nav" href="{{ route('rentals.calendar', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}" aria-label="Next month">›</a>
                    <a class="inv-button rc-month-nav rc-today" href="{{ route('rentals.calendar') }}" aria-label="Current month" title="Current month"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 9h18"/></svg></a>
                </div>
                <a class="inv-button inv-primary" href="{{ route('rentals.create') }}">＋ New Rental</a>
            </div>
            <div class="rc-calendar-grid">
                @foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $weekday)<div class="rc-weekday {{ in_array($weekday, ['Sun','Sat'], true) ? 'weekend' : '' }}">{{ $weekday }}</div>@endforeach
                @foreach ($calendarDays as $date)
                    @php($dayEvents = collect($events[$date->toDateString()] ?? []))
                    <div class="rc-day {{ $date->month !== $month->month ? 'outside' : '' }} {{ in_array($date->dayOfWeek, [0,6], true) ? 'weekend' : '' }} {{ $date->isToday() ? 'today' : '' }}">
                        <div class="rc-day-number">{{ $date->day }}</div>
                        <div class="rc-events">
                            @foreach ($dayEvents->take(2) as $order)
                                <a class="rc-event {{ $order->rental_status }}" href="{{ route('rentals.edit', $order) }}" title="{{ $order->rental_number }} · {{ $order->customer }} · {{ $order->product?->name }}">
                                    <span class="rc-event-dot"></span><span>{{ $order->rental_number }} ({{ $order->quantity ?? 1 }} {{ ($order->quantity ?? 1) === 1 ? 'Unit' : 'Units' }})</span>
                                </a>
                            @endforeach
                            @if ($dayEvents->count() > 2)<span class="rc-more">+{{ $dayEvents->count() - 2 }} more</span>@endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <aside class="rc-side">
            <section class="inv-card">
                <div class="rc-card-head"><h2>Upcoming Rentals</h2><a href="{{ route('rentals.section', ['section' => 'orders', 'period' => 'month']) }}">View All</a></div>
                <div class="rc-upcoming">
                    @forelse ($upcoming as $order)
                        <a class="rc-upcoming-row" href="{{ route('rentals.edit', $order) }}" style="text-decoration:none;color:inherit">
                            <span class="rc-product-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="2.5" y="4" width="19" height="13" rx="1.5"/><path d="M8 21h8m-4-4v4M5 8h14"/></svg></span>
                            <span class="rc-upcoming-info"><strong>{{ $order->rental_number }}</strong><small>{{ $order->product?->name ?? 'Product' }} · {{ $order->quantity ?? 1 }} {{ ($order->quantity ?? 1) === 1 ? 'Unit' : 'Units' }}</small></span>
                            <span class="rc-upcoming-date">{{ $order->starts_on->format('d M') }} – {{ $order->due_on->format('d M') }}</span>
                        </a>
                    @empty<div class="rc-empty">No upcoming rentals this month.</div>@endforelse
                </div>
            </section>

            <section class="inv-card">
                <div class="rc-card-head"><h2>Calendar Legend</h2></div>
                <div class="rc-legend">
                    <div class="rc-legend-row"><i class="rc-legend-dot" style="background:#13ae45"></i><strong>Active Rental</strong><small>Currently in use</small></div>
                    <div class="rc-legend-row"><i class="rc-legend-dot" style="background:#1674ef"></i><strong>Scheduled</strong><small>Not yet started</small></div>
                    <div class="rc-legend-row"><i class="rc-legend-dot" style="background:#7930d7"></i><strong>Completed</strong><small>Returned</small></div>
                    <div class="rc-legend-row"><i class="rc-legend-dot" style="background:#ed8b00"></i><strong>Due for Return</strong><small>Return in next 7 days</small></div>
                    <div class="rc-legend-row"><i class="rc-legend-dot" style="background:#e51523"></i><strong>Overdue</strong><small>Return date has passed</small></div>
                </div>
            </section>
        </aside>
    </div>
</div>
@endsection
