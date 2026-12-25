@extends('layouts.admin-panel')

@section('inventory')
<style>
.rr-page{max-width:1650px;margin:0 auto}.rr-heading{display:flex;align-items:center;gap:13px}.rr-heading-icon{width:58px;height:58px;display:grid;place-items:center;border-radius:16px;background:#fff0f1;color:#f21e2a}.rr-heading-icon svg{width:31px;height:31px}.rr-heading h1{font-size:26px;font-weight:800;margin:0;line-height:1.15}.rr-heading p{font-size:14px;color:#526079;margin:4px 0 0}.rr-stats{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:13px;margin:14px 0}.rr-stat{display:flex;align-items:center;gap:12px;min-width:0;padding:13px;background:linear-gradient(140deg,#fff,color-mix(in srgb,var(--inv-tint) 35%,white));border:1px solid #e3e9f3;border-radius:15px;box-shadow:0 3px 8px #273c6509}.rr-stat-icon{width:48px;height:48px;display:grid;place-items:center;flex:none;border-radius:13px;background:var(--inv-tint);color:var(--inv-color)}.rr-stat-icon svg{width:27px;height:27px}.rr-stat strong,.rr-stat small{display:block}.rr-stat strong{font-size:27px;line-height:1.1}.rr-stat small{font-size:13px;margin-top:4px}.rr-blue{--inv-color:#0878f8;--inv-tint:#e9f4ff}.rr-amber{--inv-color:#c66a00;--inv-tint:#fff2df}.rr-search-filter{display:grid;grid-template-columns:minmax(210px,1.5fr) minmax(220px,1.1fr) minmax(160px,.8fr) minmax(170px,.9fr) auto;gap:10px;align-items:end;margin-bottom:14px}.rr-filter{display:grid;gap:5px;font-size:12px;font-weight:700;color:#29364c}.rr-filter .inv-control{width:100%;height:42px}.rr-table th,.rr-table td{padding:8px 9px}.rr-table .rr-customer{min-width:145px}.rr-condition{display:inline-flex;align-items:center;gap:7px;font-weight:750}.rr-condition svg{width:20px;height:20px}.rr-condition.ok{color:#078238}.rr-condition.minor_issue{color:#c56a00}.rr-condition.defective{color:#de1d2a}.rr-pill{min-width:92px;text-align:center}.rr-returned{--inv-tint:#e6f9ec;--inv-color:#078238}.rr-inprogress{--inv-tint:#e8f2ff;--inv-color:#075acb}.rr-inspection{--inv-tint:#fff2d9;--inv-color:#ad5c00}.rr-actions{display:flex;align-items:center;gap:8px}.rr-actions .rent-icon-action{width:23px}.rr-footer{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:13px;color:#43516a;font-size:13px}.rr-footer nav{margin-left:auto}.rr-footer nav>div:first-child{display:none}.rr-empty{padding:24px!important;text-align:center;color:#718096}.rr-export-link{color:#d71924}
@media(max-width:1050px){.rr-search-filter{grid-template-columns:repeat(2,minmax(0,1fr))}.rr-filter:first-child{grid-column:span 2}.rr-search-filter .inv-button{grid-column:span 2}}
@media(max-width:760px){.rr-stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}.rr-stat:first-child{grid-column:span 2}.rr-stat{padding:10px}.rr-stat-icon{width:40px;height:40px}.rr-stat strong{font-size:22px}.rr-footer{align-items:flex-start;flex-direction:column}}
@media(max-width:560px){.rr-search-filter{grid-template-columns:1fr}.rr-filter:first-child,.rr-search-filter .inv-button{grid-column:auto}.rr-heading-icon{width:46px;height:46px}.rr-heading h1{font-size:22px}.rr-page .inv-head{align-items:flex-start;gap:10px;flex-wrap:wrap}.rr-page .inv-head>.inv-button{margin-left:auto}.rr-page .inv-card:has(.rr-table){padding:10px}.rr-table{display:block;width:100%;min-width:0}.rr-table thead{display:none}.rr-table tbody{display:grid;gap:10px}.rr-table tbody tr{display:grid;grid-template-columns:1fr 1fr;gap:0;padding:8px 10px;border:1px solid #e3e9f3;border-radius:12px;background:#fff;box-shadow:0 2px 7px #273c6509}.rr-table tbody td,.rr-table tbody th{display:flex;min-width:0;align-items:flex-start;flex-direction:column;gap:3px;padding:7px 4px;border:0;font-size:12px;overflow-wrap:anywhere}.rr-table tbody td:before,.rr-table tbody th:before{font-size:10px;font-weight:750;color:#718096}.rr-table tbody td:nth-child(1):before{content:"#"}.rr-table tbody th:nth-child(2):before{content:"Return No."}.rr-table tbody td:nth-child(3):before{content:"Rental No."}.rr-table tbody td:nth-child(4):before{content:"Customer / Company"}.rr-table tbody td:nth-child(5):before{content:"Product"}.rr-table tbody td:nth-child(6):before{content:"Qty"}.rr-table tbody td:nth-child(7):before{content:"Return Date"}.rr-table tbody td:nth-child(8):before{content:"Condition"}.rr-table tbody td:nth-child(9):before{content:"Return Status"}.rr-table tbody td:nth-child(10):before{content:"Actions"}.rr-table tbody tr td:last-child{grid-column:1/-1}.rr-actions{gap:12px}.rr-table tbody tr:has(.rr-empty){display:block}.rr-empty{display:block!important;padding:16px 8px!important}.rr-footer{gap:8px}.rr-footer nav{margin-left:0}}
</style>
<div class="rr-page">
    <div class="inv-head">
        <div class="rr-heading"><span class="rr-heading-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11a9 9 0 1 1 2.6 6.4M3 4v7h7"/></svg></span><div><h1>Rental Returns</h1><p>Manage returned rental items, condition and closure.</p></div></div>
        <a href="{{ route('rentals.returns.create') }}" class="inv-button inv-primary"><span aria-hidden="true">＋</span> New Return</a>
    </div>

    <div class="rr-stats">
        @foreach ([['all','Total Rentals','sold','M4 7h16v14H4zM8 7V5a4 4 0 0 1 8 0v2'],['returned','Returned','available','m5 12 4 4L19 6'],['due','Due for Return','amber','M12 3v9l6 3'],['overdue','Overdue','sold','m12 3 10 18H2L12 3Zm0 7v4m0 3h.01'],['in_progress','In Progress','blue','M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z']] as [$key,$label,$tone,$path])
            <div class="rr-stat {{ $tone === 'blue' ? 'rr-blue' : ($tone === 'amber' ? 'rr-amber' : 'inv-'.$tone) }}"><span class="rr-stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}"/></svg></span><span><strong>{{ number_format($counts[$key] ?? 0) }}</strong><small>{{ $label }}</small></span></div>
        @endforeach
    </div>

    <section class="inv-card">
        <form method="GET" action="{{ route('rentals.section', 'returns') }}" class="rr-search-filter">
            <label class="rr-filter"><span>Search</span><input class="inv-control" type="search" name="q" value="{{ request('q') }}" placeholder="Search rental no., customer, product..." aria-label="Search returns"></label>
            <label class="rr-filter"><span>Date Range</span><select class="inv-control" name="period"><option value="month" @selected(request('period','month')==='month')>This Month ({{ now('Asia/Kolkata')->startOfMonth()->format('M j') }} – {{ now('Asia/Kolkata')->endOfMonth()->format('M j, Y') }})</option><option value="previous" @selected(request('period')==='previous')>Last Month</option><option value="all" @selected(request('period')==='all')>All Time</option></select></label>
            <label class="rr-filter"><span>Product</span><select class="inv-control" name="product"><option value="">All Products</option>@foreach ($products as $product)<option value="{{ $product->id }}" @selected((string)request('product')===(string)$product->id)>{{ $product->name }}</option>@endforeach</select></label>
            <label class="rr-filter"><span>Return Status</span><select class="inv-control" name="status"><option value="">All Status</option>@foreach (\App\Models\RentalOrder::RETURN_STATUS_LABELS as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach</select></label>
            <a class="inv-button rent-outline" href="{{ route('rentals.section', 'returns') }}">Reset</a>
        </form>
        <div class="inv-table-wrap">
            <table class="inv-table rent-table rr-table">
                <thead><tr><th>#</th><th>Return No.</th><th>Rental No.</th><th>Customer / Company</th><th>Product</th><th>Qty</th><th>Return Date</th><th>Condition</th><th>Return Status</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse ($orders as $order)
                    @php
                        $returnStatus = $order->return_status ?? ($order->returned_on ? 'returned' : 'in_progress');
                        $condition = $order->return_condition;
                    @endphp
                    <tr>
                        <td class="inv-number">{{ $orders->firstItem() + $loop->index }}</td>
                        <th scope="row">{{ $order->return_number }}</th>
                        <td><a href="{{ route('rentals.edit', $order) }}">{{ $order->rental_number }}</a></td>
                        <td class="rr-customer">{{ $order->customer }}</td>
                        <td>{{ $order->product?->name ?? '—' }}</td>
                        <td>{{ $order->quantity ?? 1 }}</td>
                        <td>{{ ($order->returned_on ?? $order->due_on)->format('d M Y') }}</td>
                        <td>@if ($condition)<span class="rr-condition {{ $condition }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="{{ ['ok' => 'm5 12 4 4L19 6','minor_issue' => 'm12 3 10 18H2L12 3Zm0 7v4m0 3h.01','defective' => 'M18 6 6 18M6 6l12 12'][$condition] }}"/></svg>{{ \App\Models\RentalOrder::RETURN_CONDITION_LABELS[$condition] }}</span>@else<span class="rent-date-hint">—</span>@endif</td>
                        <td><span class="inv-pill rr-pill {{ ['returned'=>'rr-returned','in_progress'=>'rr-inprogress','inspection'=>'rr-inspection'][$returnStatus] ?? '' }}">{{ \App\Models\RentalOrder::RETURN_STATUS_LABELS[$returnStatus] ?? $returnStatus }}</span></td>
                        <td><div class="rr-actions"><a class="rent-icon-action" href="{{ route('rentals.returns.edit', $order) }}" title="View return" aria-label="View return {{ $order->return_number }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></a><a class="rent-icon-action" href="{{ route('rentals.returns.edit', $order) }}" title="Edit return" aria-label="Edit return {{ $order->return_number }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m15 5 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15l-.8 5Z"/></svg></a><a class="rent-icon-action" href="{{ route('rentals.edit', $order) }}" title="Rental details" aria-label="Rental details {{ $order->rental_number }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 3h9l5 5v13H6zM14 3v6h6M9 13h8m-8 4h8"/></svg></a></div></td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="rr-empty">No return records match these filters. Use <strong>New Return</strong> to record one.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="rr-footer"><span>Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} returns</span>{{ $orders->links() }}</div>
    </section>
</div>
@endsection
