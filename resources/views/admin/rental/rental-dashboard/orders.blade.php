@extends('layouts.admin-panel')

@section('inventory')
<style>
.rent-orders{max-width:1600px;margin:0 auto}.rent-title{display:flex;align-items:center;gap:14px}.rent-title-icon{height:58px;width:58px;display:grid;place-items:center;border-radius:16px;background:#fff0f1;color:#f21e2a}.rent-title-icon svg{width:30px;height:30px}.rent-subtitle{color:#48566d;font-size:14px;margin:4px 0 0}.rent-top-actions{display:flex;gap:10px}.rent-outline{border-color:#fa2029;color:#e51b25}.rent-tabs{display:flex;gap:9px;flex-wrap:wrap;margin:16px 0 13px}.rent-tab{display:inline-flex;align-items:center;justify-content:center;min-height:40px;padding:8px 18px;border:1px solid #dce4f1;border-radius:11px;background:#fff;color:#17243b;font-size:13px;font-weight:750;box-shadow:0 3px 8px #273c6509}.rent-tab.active{background:#fa2029;border-color:#fa2029;color:white}.rent-filters{display:grid;grid-template-columns:minmax(190px,1.45fr) minmax(225px,1.2fr) minmax(150px,.8fr) minmax(145px,.8fr) auto;gap:10px;align-items:end}.rent-filter{display:grid;gap:5px;font-size:12px;font-weight:700;color:#26334a}.rent-filter .inv-control{width:100%;height:42px}.rent-table td{height:39px}.rent-table .actions{display:flex;gap:9px;align-items:center}.rent-icon-action{display:inline-grid;place-items:center;border:0;background:transparent;color:#111827;width:24px;height:27px;padding:0}.rent-icon-action svg{width:19px;height:19px}.rent-icon-action:hover{color:#f21e2a}.rent-status{min-width:92px;text-align:center}.rent-page-footer{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-top:13px;color:#43516a;font-size:13px}.rent-page-footer nav{margin-left:auto}.rent-page-footer nav>div:first-child{display:none}.rent-page-footer nav a,.rent-page-footer nav span[aria-current="page"] span{border-radius:8px!important}.rent-date-hint{font-weight:500;color:#718096}
@media(max-width:1000px){.rent-filters{grid-template-columns:repeat(2,minmax(0,1fr))}.rent-filters .rent-filter:first-child{grid-column:span 2}.rent-filters .inv-button{grid-column:span 2}}
@media(max-width:620px){.inv-head{align-items:flex-start}.rent-title{align-items:flex-start}.rent-title-icon{width:44px;height:44px}.rent-top-actions{width:100%}.rent-top-actions .inv-button{flex:1}.rent-filters{grid-template-columns:1fr}.rent-filters .rent-filter:first-child,.rent-filters .inv-button{grid-column:auto}.rent-page-footer{align-items:flex-start;flex-direction:column}}
.rent-mobile-cards{display:none}
@media(max-width:620px){.inv-head{align-items:flex-start;flex-direction:column}.rent-title{align-items:flex-start}.rent-title-icon{width:44px;height:44px}.rent-top-actions{width:100%}.rent-top-actions .inv-button{flex:1;justify-content:center}.rent-tabs{flex-wrap:nowrap;overflow-x:auto;white-space:nowrap;gap:6px;margin:10px 0}.rent-tab{flex:none;min-height:34px;padding:6px 10px;font-size:11px}.rent-filters{grid-template-columns:repeat(2,minmax(0,1fr));gap:7px}.rent-filters .rent-filter:first-child{grid-column:span 2}.rent-filters .rent-filter{min-width:0;font-size:11px}.rent-filters .inv-control{height:36px;min-width:0;padding:6px;font-size:11px}.rent-filters .inv-button{grid-column:auto;min-height:34px;padding:6px 8px}.rent-desktop-table{display:none}.rent-mobile-cards{display:grid;gap:9px}.rent-mobile-card{min-width:0;padding:12px;border:1px solid #e3e8f1;border-radius:12px;background:#fff;box-shadow:0 2px 6px #1118270a}.rent-mobile-card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:9px}.rent-mobile-card-head strong,.rent-mobile-card-head div>span{display:block;overflow-wrap:anywhere}.rent-mobile-card-head strong{font-size:13px}.rent-mobile-card-head div>span{margin-top:2px;color:#536078;font-size:12px}.rent-mobile-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px 11px}.rent-mobile-grid small{display:block;margin-bottom:2px;color:#748097;font-size:9px;font-weight:700}.rent-mobile-grid span{display:block;overflow-wrap:anywhere;color:#243149;font-size:11px;line-height:1.35}.rent-mobile-actions{display:grid;grid-template-columns:1fr 1fr;gap:7px;margin-top:10px}.rent-mobile-actions a{display:flex;min-height:34px;align-items:center;justify-content:center;border:1px solid #e1e6ef;border-radius:8px;background:#f8fafc;color:#35445d;font-size:11px;font-weight:650}.rent-page-footer{align-items:flex-start;flex-direction:column}}</style>
<div class="rent-orders">
    <div class="inv-head">
        <div>
            <div class="rent-title"><span class="rent-title-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 9h18"/></svg></span><div><h1>{{ $title }}</h1><p class="rent-subtitle">Manage product rentals, deliveries, returns and renewals.</p></div></div>
        </div>
        @if ($section === 'orders')
            <div class="rent-top-actions"><a class="inv-button inv-primary" href="{{ route('rentals.create') }}"><span aria-hidden="true">＋</span> New Rental</a><form method="POST" action="{{ route('rentals.import') }}" enctype="multipart/form-data">@csrf<input class="sr-only" type="file" name="workbook" accept=".xls,.xlsx" required onchange="this.form.requestSubmit()"><button class="inv-button rent-outline" type="button" onclick="this.previousElementSibling.click()">Import Excel</button></form><a class="inv-button rent-outline" href="{{ route('rentals.export', request()->query()) }}"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg> Export Excel</a></div>
        @endif
    </div>

    @if ($section === 'orders')
        <nav class="rent-tabs" aria-label="Rental statuses">
            @foreach (['all' => 'All Rentals', 'active' => 'Active', 'scheduled' => 'Scheduled', 'due' => 'Due Return', 'overdue' => 'Overdue', 'completed' => 'Completed'] as $key => $label)
                <a class="rent-tab {{ (request('status', '') === ($key === 'all' ? '' : $key)) ? 'active' : '' }}" href="{{ route('rentals.section', array_merge(['section' => 'orders'], request()->except('page', 'status'), ['status' => $key === 'all' ? null : $key])) }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
            @endforeach
        </nav>
    @endif

    <section class="inv-card">
        <form method="GET" action="{{ route('rentals.section', $section) }}" class="rent-filters" style="margin-bottom:14px">
            <label class="rent-filter"><span>Search</span><input class="inv-control" type="search" name="q" value="{{ request('q') }}" placeholder="Search by rental no., customer, product..." aria-label="Search rental orders"></label>
            @if ($section === 'orders')
                <label class="rent-filter"><span>Date Range</span><select class="inv-control" name="period"><option value="month" @selected(request('period', 'month') === 'month')>This Month</option><option value="previous" @selected(request('period') === 'previous')>Last Month</option><option value="all" @selected(request('period') === 'all')>All Time</option></select></label>
                <label class="rent-filter"><span>Product Name</span><select class="inv-control" name="product"><option value="">All Product Names</option>@foreach ($products as $product)<option value="{{ $product->id }}" @selected((string) request('product') === (string) $product->id)>{{ $product->name }}</option>@endforeach</select></label>
                <label class="rent-filter"><span>Status</span><select class="inv-control" name="status"><option value="">All Status</option>@foreach (\App\Models\RentalOrder::STATUS_LABELS as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach</select></label>
            @elseif ($section === 'returns')
                <label class="rent-filter"><span>Status</span><select class="inv-control" name="status"><option value="">Due Return</option><option value="completed" @selected(request('status') === 'completed')>Completed</option></select></label>
            @endif
            <button class="inv-button rent-outline" type="submit">Apply</button>
            <a class="inv-button" href="{{ route('rentals.section', $section) }}">Reset</a>
        </form>
        <div class="inv-table-wrap rent-desktop-table">
            <table class="inv-table rent-table">
                <thead><tr><th>Date</th><th>Name</th><th>Shop Name</th><th>Number</th><th>Address</th><th>Product Name</th><th>Product Size</th><th>Quantity</th><th>Salesman</th><th>Status</th><th>Remarks</th><th>Rent</th><th>Actions</th></tr></thead>
                <tbody>
                @forelse ($orders as $order)
                    @php($status = $order->rental_status)
                    <tr>
                        <td>{{ $order->date_source_blank ? '' : $order->starts_on->format('d M Y') }}</td>
                        <th scope="row">{{ $order->customer }}</th>
                        <td>{{ $order->shop_name ?: '—' }}</td>
                        <td>{{ \App\Support\ExcelRows::plainNumber($order->phone_number) ?: '—' }}</td>
                        <td>{{ $order->address ?: '—' }}</td>
                        <td>{{ $order->product?->name ?? '—' }}</td>
                        <td>{{ $order->product_size ?: '—' }}</td>
                        <td>{{ $order->quantity_source ?? ($order->quantity ?? 1) }}</td>
                        <td>{{ $order->salesman_name ?: '—' }}</td>
                        <td><span class="inv-pill rent-status {{ $status === 'overdue' ? 'inv-sold' : (in_array($status, ['active', 'completed'], true) ? 'inv-available' : ($status === 'due' ? 'inv-outreach' : 'inv-total')) }}">{{ \App\Models\RentalOrder::STATUS_LABELS[$status] }}</span></td>
                        <td>{{ $order->remarks ?: '—' }}</td>
                        <td>{{ $order->rent_source ?? ($order->amount_paise === null ? '—' : '₹'.number_format($order->amount_paise / 100, 2)) }}</td>
                        <td><div class="actions"><a class="rent-icon-action" href="{{ route('rentals.edit', $order) }}" aria-label="View {{ $order->rental_number }}" title="View"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></a><a class="rent-icon-action" href="{{ route('rentals.edit', $order) }}" aria-label="Edit {{ $order->rental_number }}" title="Edit"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m15 5 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15l-.8 5Z"/></svg></a></div></td>
                    </tr>
                @empty
                    <tr><td colspan="13" class="inv-empty">No matching rental orders.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="rent-mobile-cards">
            @forelse ($orders as $order)
                @php($status = $order->rental_status)
                <article class="rent-mobile-card">
                    <div class="rent-mobile-card-head"><div><strong>{{ $order->customer }}</strong><span>{{ $order->shop_name ?: '—' }}</span></div><span class="inv-pill rent-status {{ $status === 'overdue' ? 'inv-sold' : (in_array($status, ['active', 'completed'], true) ? 'inv-available' : ($status === 'due' ? 'inv-outreach' : 'inv-total')) }}">{{ \App\Models\RentalOrder::STATUS_LABELS[$status] }}</span></div>
                    <div class="rent-mobile-grid">
                        <div><small>DATE</small><span>{{ $order->date_source_blank ? '' : $order->starts_on->format('d M Y') }}</span></div>
                        <div><small>NUMBER</small><span>{{ \App\Support\ExcelRows::plainNumber($order->phone_number) ?: '—' }}</span></div>
                        <div><small>ADDRESS</small><span>{{ $order->address ?: '—' }}</span></div>
                        <div><small>SHOP NAME</small><span>{{ $order->shop_name ?: '—' }}</span></div>
                        <div><small>PRODUCT NAME</small><span>{{ $order->product?->name ?? '—' }}</span></div>
                        <div><small>PRODUCT SIZE</small><span>{{ $order->product_size ?: '—' }}</span></div>
                        <div><small>QUANTITY</small><span>{{ $order->quantity_source ?? ($order->quantity ?? 1) }}</span></div>
                        <div><small>SALESMAN</small><span>{{ $order->salesman_name ?: '—' }}</span></div>
                        <div><small>REMARKS</small><span>{{ $order->remarks ?: '—' }}</span></div>
                        <div><small>RENT</small><span>{{ $order->rent_source ?? ($order->amount_paise === null ? '—' : '₹'.number_format($order->amount_paise / 100, 2)) }}</span></div>
                    </div>
                    <div class="rent-mobile-actions"><a href="{{ route('rentals.edit', $order) }}">View</a><a href="{{ route('rentals.edit', $order) }}">Edit</a></div>
                </article>
            @empty
                <p class="rent-mobile-card">No matching rental orders.</p>
            @endforelse
        </div>
        <div class="rent-page-footer"><span>Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of {{ $orders->total() }} rentals</span>{{ $orders->links() }}</div>
    </section>
</div>
@endsection
