@extends('layouts.admin-panel')

@section('inventory')
@if (($page ?? 'list') === 'form')
    {{-- Create or edit a sale --}}
<div class="inv-head"><div><h1>{{ $sale->exists ? 'Edit Sale' : 'New Sale' }}</h1><p>{{ $sale->exists ? $sale->order_number : 'Record a screen sale, invoice reference and payment received.' }}</p></div></div>
<section class="inv-card">
    <form method="POST" action="{{ $sale->exists ? route('screen-sales.update', $sale) : route('screen-sales.store') }}">
        @csrf
        @if ($sale->exists)
            @method('PUT')
            <input type="hidden" name="previous_paid_paise" value="{{ old('previous_paid_paise', $sale->paid_paise) }}">
        @else
            <input type="hidden" name="request_token" value="{{ old('request_token', (string) \Illuminate\Support\Str::uuid()) }}">
        @endif
        <input type="hidden" name="allocation" value="sales">
        <div class="inv-grid">
            <div>
                <label class="inv-field">Order No.
                    <input class="inv-control" value="{{ $sale->exists ? $sale->order_number : 'Auto after save' }}" readonly>
                </label>
                @unless ($sale->exists)
                    <label class="inv-field">Lead No. (optional)
                        <select id="sales-lead-select" name="sales_lead_id" class="inv-control">
                            <option value="">Select a lead</option>
                            @foreach ($leads as $lead)
                                <option value="{{ $lead->id }}" data-customer="{{ $lead->name }}" data-company="{{ $lead->company }}" @selected((string) old('sales_lead_id') === (string) $lead->id)>
                                    LD-{{ str_pad((string) $lead->id, 4, '0', STR_PAD_LEFT) }} · {{ $lead->name }}{{ $lead->company ? ' · '.$lead->company : '' }}{{ $lead->phone ? ' · '.$lead->phone : '' }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                @endunless
                <label class="inv-field">Customer Name<input name="customer_name" required maxlength="255" class="inv-control" value="{{ old('customer_name', $sale->customer_name ?: $sale->customer) }}"></label>
                <label class="inv-field">Company Name<input name="company_name" maxlength="255" class="inv-control" value="{{ old('company_name', $sale->company_name) }}"></label>
                <label class="inv-field">Contact Number<input name="contact_number" maxlength="40" class="inv-control" value="{{ old('contact_number', $sale->contact_number) }}"></label>
                <label class="inv-field">Address<input name="address" maxlength="500" class="inv-control" value="{{ old('address', $sale->address) }}"></label>
                <input type="hidden" name="customer" value="{{ old('customer', $sale->customer) }}">
                <label class="inv-field">Product
                    <select name="product_id" id="sale-product-select" required class="inv-control">
                        <option value="">Select product</option>
                        <option value="__custom__" @selected(old('product_id') === '__custom__')>Custom</option>
                        @foreach ($products as $product)<option value="{{ $product->id }}" @selected((string) old('product_id', $sale->product_id) === (string) $product->id)>{{ $product->name }}{{ $product->sku ? ' · '.$product->sku : '' }}</option>@endforeach
                    </select>
                    <input name="product_custom" id="sale-product-custom" class="inv-control" maxlength="255" placeholder="Enter custom product" value="{{ old('product_custom') }}" @if(old('product_id') !== '__custom__') hidden @endif>
                </label>
                <label class="inv-field">Screen Size<input name="screen_size" maxlength="100" class="inv-control" value="{{ old('screen_size', $sale->screen_size) }}" placeholder="Enter screen size"></label>
                <label class="inv-field">Sale Type<input name="sale_type" maxlength="100" class="inv-control" value="{{ old('sale_type', $sale->sale_type) }}"></label>
                <label class="inv-field">Quantity<input type="number" name="quantity" required min="1" max="10000" class="inv-control" value="{{ old('quantity', $sale->quantity ?? 1) }}"></label>
                <label class="inv-field">Unit Price (₹)<input type="number" name="unit_price" required min="0" max="9999999.99" step="0.01" class="inv-control" value="{{ old('unit_price', $sale->exists ? number_format($sale->unit_price_paise / 100, 2, '.', '') : '') }}"></label>
                <label class="inv-field">Invoice Total (₹)<input id="sale-invoice-total" class="inv-control" value="{{ old('unit_price', $sale->exists ? number_format($sale->total_paise / 100, 2, '.', '') : '0.00') }}" readonly></label>
                <label class="inv-field">Order Status
                    <select name="order_status" class="inv-control">
                        <option value="">Automatic (based on payment)</option>
                        @foreach (\App\Models\ScreenSale::ORDER_STATUSES as $status)<option value="{{ $status }}" @selected(old('order_status', $sale->getRawOriginal('order_status')) === $status)>{{ $status }}</option>@endforeach
                    </select>
                </label>
            </div>
            <div>
                <label class="inv-field">Sale Date<input type="date" name="sale_date" required class="inv-control" max="{{ now('Asia/Kolkata')->toDateString() }}" value="{{ old('sale_date', $sale->sale_date?->toDateString() ?? now('Asia/Kolkata')->toDateString()) }}"></label>
                <label class="inv-field">Invoice Date<input type="date" name="invoice_date" class="inv-control" value="{{ old('invoice_date', $sale->invoice_date?->toDateString()) }}"></label>
                <label class="inv-field">Salesman
                    <input name="salesman_name" class="inv-control" maxlength="255" placeholder="Enter salesman name" value="{{ old('salesman_name', $sale->salesman_display_name) }}">
                </label>
                <label class="inv-field">Remarks<textarea name="remarks" maxlength="5000" class="inv-control">{{ old('remarks', $sale->remarks) }}</textarea></label>
                <label class="inv-field">Payment Status
                    <select name="payment_status_choice" class="inv-control">
                        @php $paymentChoice = old('payment_status_choice', $sale->exists && $sale->paid_paise >= $sale->total_paise ? 'Paid' : 'Unpaid'); @endphp
                        <option value="Paid" @selected($paymentChoice === 'Paid')>Paid</option>
                        <option value="Unpaid" @selected($paymentChoice === 'Unpaid')>Unpaid</option>
                    </select>
                </label>
                <input type="hidden" name="payment_received" value="{{ old('payment_received', $sale->exists ? number_format($sale->paid_paise / 100, 2, '.', '') : '0') }}">
                <label class="inv-field">Paid Amount (₹)<input id="sale-paid-amount" class="inv-control" value="{{ old('payment_received', $sale->exists ? number_format($sale->paid_paise / 100, 2, '.', '') : '0.00') }}" readonly></label>
                <label class="inv-field">Balance (₹)<input id="sale-balance" class="inv-control" value="{{ old('unit_price', $sale->exists ? number_format(($sale->total_paise - $sale->paid_paise) / 100, 2, '.', '') : '0.00') }}" readonly></label>
            </div>
        </div>
        <div class="inv-actions" style="justify-content:flex-end">
            <a class="inv-button" href="{{ route($sale->exists ? 'screen-sales.index' : 'screen-sales.dashboard') }}">Cancel</a>
            <button class="inv-button inv-primary">{{ $sale->exists ? 'Save Changes' : 'Save Sale' }}</button>
        </div>
    </form>
</section>
<script>
    const saleForm = document.querySelector('form');
    const saleProduct = document.getElementById('sale-product-select');
    const saleCustomProduct = document.getElementById('sale-product-custom');
    saleProduct.addEventListener('change', () => {
        saleCustomProduct.hidden = saleProduct.value !== '__custom__';
        if (!saleCustomProduct.hidden) saleCustomProduct.focus();
    });
    const syncCustomerName = () => {
        saleForm.querySelector('[name="customer"]').value = saleForm.querySelector('[name="customer_name"]').value;
    };
    saleForm.querySelector('[name="customer_name"]').addEventListener('input', syncCustomerName);
    const syncPaymentAmount = () => {
        const isPaid = saleForm.querySelector('[name="payment_status_choice"]').value === 'Paid';
        const unitPrice = Number(saleForm.querySelector('[name="unit_price"]').value) || 0;
        const quantity = Number(saleForm.querySelector('[name="quantity"]').value) || 0;
        const total = unitPrice * quantity;
        const paid = isPaid ? total : 0;
        saleForm.querySelector('[name="payment_received"]').value = paid.toFixed(2);
        document.getElementById('sale-invoice-total').value = total.toFixed(2);
        document.getElementById('sale-paid-amount').value = paid.toFixed(2);
        document.getElementById('sale-balance').value = Math.max(0, total - paid).toFixed(2);
    };
    saleForm.querySelectorAll('[name="payment_status_choice"], [name="unit_price"], [name="quantity"]').forEach((field) => {
        field.addEventListener('input', syncPaymentAmount);
        field.addEventListener('change', syncPaymentAmount);
    });
    syncPaymentAmount();
</script>
@unless ($sale->exists)
    <script>
        document.getElementById('sales-lead-select')?.addEventListener('change', function () {
            const option = this.options[this.selectedIndex];
            if (option?.dataset.customer) document.querySelector('[name="customer_name"]').value = option.dataset.customer;
            document.querySelector('[name="company_name"]').value = option?.dataset.company ?? '';
            syncCustomerName();
        });
    </script>
@endunless
@elseif (($page ?? 'list') === 'detail')
    {{-- Sale details and payment actions --}}

<div class="inv-head">
    <div><h1>{{ $sale->order_number }}</h1><p>{{ $sale->customer }}</p></div>
    <div class="inv-actions">
        <a class="inv-button" href="{{ route('screen-sales.index') }}">Back to All Sales</a>
        <a class="inv-button inv-primary" href="{{ route('screen-sales.edit', $sale) }}">Edit Sale</a>
    </div>
</div>
<div class="inv-grid">
    <section class="inv-card">
        <h2>Order Details</h2>
        <dl class="grid gap-3 text-sm">
            <div><dt class="font-semibold">Product / Size</dt><dd>{{ $sale->product->name }}</dd></div>
            <div><dt class="font-semibold">Quantity</dt><dd>{{ number_format($sale->quantity) }}</dd></div>
            <div><dt class="font-semibold">Sale Date</dt><dd>{{ $sale->sale_date->format('d M Y') }}</dd></div>
            <div><dt class="font-semibold">Allocation</dt><dd>{{ \App\Models\ScreenSale::ALLOCATIONS[$sale->allocation] }}</dd></div>
            <div><dt class="font-semibold">Invoice Number</dt><dd>{{ $sale->invoice_number ?? '—' }}</dd></div>
            <div><dt class="font-semibold">Salesman</dt><dd>{{ $sale->salesman_display_name ?? 'Unassigned' }}</dd></div>
        </dl>
        <a class="inv-button mt-4" href="{{ route('screen-sales.download-invoice', $sale) }}">Download Invoice PDF</a>
    </section>
    <section class="inv-card">
        <h2>Payment Summary</h2>
        <dl class="grid gap-3 text-sm">
            <div><dt class="font-semibold">Total Amount</dt><dd>{{ \App\Models\ScreenSale::money($sale->total_paise) }}</dd></div>
            <div><dt class="font-semibold">Payment Received</dt><dd>{{ \App\Models\ScreenSale::money($sale->paid_paise) }}</dd></div>
            <div><dt class="font-semibold">Pending Payment</dt><dd>{{ \App\Models\ScreenSale::money($sale->total_paise - $sale->paid_paise) }}</dd></div>
            <div><dt class="font-semibold">Payment Status</dt><dd>{{ $sale->payment_status }}</dd></div>
        </dl>
        @php $canReceive = $sale->order_status !== 'Cancelled' && $sale->paid_paise < $sale->total_paise; @endphp
        @if ($canReceive || $sale->paid_paise > 0)
            <form method="POST" action="{{ route('screen-sales.record-payment', $sale) }}" class="mt-4">
                @csrf
                <input type="hidden" name="previous_paid_paise" value="{{ $sale->paid_paise }}">
                <label class="inv-field">Payment or Refund Amount (₹)
                    <input type="number" name="payment_received" min="0.01" step="0.01" required class="inv-control" value="{{ old('payment_received') }}">
                </label>
                                <label class="inv-field">Payment Method
                    <select name="method" class="inv-control">
                        <option value="">Select method</option>
                        @foreach (\App\Models\ScreenSaleReceipt::METHODS as $method)
                            <option value="{{ $method }}" @selected(old('method') === $method)>{{ $method }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="inv-field">Payment Date
                    <input type="date" name="payment_date" class="inv-control" max="{{ now('Asia/Kolkata')->toDateString() }}" value="{{ old('payment_date', now('Asia/Kolkata')->toDateString()) }}">
                </label>
                <div class="inv-actions" style="justify-content:flex-start">
                    @if ($canReceive)<button class="inv-button inv-primary" name="kind" value="payment">Record Payment</button>@endif
                    @if ($sale->paid_paise > 0)<button class="inv-button" name="kind" value="refund">Record Refund</button>@endif
                </div>
            </form>
        @endif
    </section>
</div>
@else
    {{-- All sales list --}}
<style>
.sales-list-head{display:flex;align-items:center;gap:12px}.sales-list-head .inv-icon{background:#ffedef;color:#e51523}
.sales-list-kpis .inv-kpi{min-height:76px;background:linear-gradient(140deg,#fff,color-mix(in srgb,var(--inv-tint) 27%,white))}
.sales-list-kpis .inv-kpi strong{font-size:clamp(17px,1.8vw,26px);white-space:nowrap}
.sales-list-tabs{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:12px}
.sales-list-tabs a{min-width:108px;min-height:34px;padding:6px 12px}
.sales-list-filters{display:grid;grid-template-columns:minmax(165px,1.7fr) repeat(3,minmax(105px,1fr)) auto;gap:10px;align-items:end;margin-bottom:14px}
.sales-list-filters label{display:grid;gap:4px;min-width:0;font-size:12px;font-weight:700}
.sales-list-filters .inv-control{width:100%;min-width:0}
.sales-outline{border-color:#ff3443;color:#db1022}
.sales-search{border-radius:20px;padding-left:13px;background:#f9fbff}
.sales-list-table th,.sales-list-table td{padding:8px;color:#131b2c}
.sales-list-table thead th{background:#f0f2f8}
.sales-row-actions{display:flex;align-items:center;justify-content:center;gap:5px}
.sales-row-actions button,.sales-row-actions a{display:inline-grid;place-items:center;padding:3px 4px;border-radius:6px}
.sales-row-actions :is(button,a):hover{background:#feecef;color:#d41624}
.sales-row-actions .sales-invoice{font-size:11px;color:#d41624}
.sales-pages{margin-top:12px}
.sales-mobile-cards{display:none}
@media(max-width:1130px){.sales-list-filters{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:590px){.sales-list-filters{grid-template-columns:repeat(2,minmax(0,1fr))}.sales-list-filters .sales-search{grid-column:1/-1}.sales-list-table{display:none}.sales-mobile-cards{display:grid;gap:9px}.sales-mobile-card{min-width:0;padding:12px;border:1px solid #e3e8f1;border-radius:12px;background:#fff;box-shadow:0 2px 6px #1118270a}.sales-mobile-card-head{display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:10px}.sales-mobile-card-head strong,.sales-mobile-card-head div>span{display:block;overflow-wrap:anywhere}.sales-mobile-card-head strong{font-size:13px}.sales-mobile-card-head div>span{margin-top:2px;color:#536078;font-size:12px}.sales-mobile-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:8px 11px}.sales-mobile-grid small{display:block;margin-bottom:2px;color:#748097;font-size:9px;font-weight:700}.sales-mobile-grid span{display:block;overflow-wrap:anywhere;color:#243149;font-size:11px;line-height:1.35}.sales-mobile-actions{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:7px;margin-top:11px}.sales-mobile-actions a,.sales-mobile-actions button{display:flex;width:100%;min-height:34px;align-items:center;justify-content:center;border:1px solid #e1e6ef;border-radius:8px;background:#f8fafc;color:#35445d;font-size:11px;font-weight:650}.sales-mobile-actions form{margin:0}.sales-mobile-empty{padding:16px;border:1px solid #e3e8f1;border-radius:12px;background:white;text-align:center;color:#64748b}}
</style>
@php

    $icons = [
        'available' => 'M3 4h18v13H3zM12 17v4m-5 0h10',
        'outreach' => 'm12 2 10 6-10 6L2 8l10-6ZM2 12l10 6 10-6M2 16l10 6 10-6',
        'rental' => 'M5 2h14v20H5zM8 7h8m-8 5h8m-8 5h5',
        'pending' => 'M5 3h14M5 21h14M7 3v4l5 5-5 5v4M17 3v4l-5 5 5 5v4',
        'sold' => 'M4 8h15l-4-4m5 12H5l4 4M4 8l4-4m12 12-4 4',
    ];
    $cards = [
        ['Total Sales', number_format($tabs['all']), 'available'],
        ['Total Sales Value', \App\Models\ScreenSale::money((int) $totals->value_paise), 'outreach'],
        ['Paid Amount', \App\Models\ScreenSale::money((int) $totals->paid), 'rental'],
        ['Pending Amount', \App\Models\ScreenSale::money((int) ($totals->value_paise - $totals->paid)), 'pending'],
        ['Cancelled Sales', number_format($tabs['cancelled']), 'sold'],
    ];
    $currentRoute = request()->route()->getName();
    $month = now('Asia/Kolkata')->startOfMonth();
@endphp
<div class="inv-head">
    <div class="sales-list-head">
        <span class="inv-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h3l3 13h11l3-9H6m3 13h.01m9 0h.01"/></svg></span>
        <div><h1>{{ $title }}</h1><p>View and manage all product sales orders.</p></div>
    </div>
    <div class="inv-actions">
        <a class="inv-button inv-primary" href="{{ route('screen-sales.create') }}">＋ New Sale</a>
        <form method="POST" action="{{ route('screen-sales.import') }}" enctype="multipart/form-data">
            @csrf
            <input class="sr-only" type="file" name="workbook" accept=".xls,.xlsx" required onchange="this.form.requestSubmit()">
            <button class="inv-button sales-outline" type="button" onclick="this.previousElementSibling.click()">Import Excel</button>
        </form>
        <a class="inv-button sales-outline" href="{{ route($currentRoute, request()->except(['page', 'export']) + ['export' => 'excel']) }}">Export Excel</a>
    </div>
</div>
<div class="inv-kpis sales-list-kpis">
    @foreach ($cards as [$label, $value, $color])
        <div class="inv-kpi inv-{{ $color }}" @if($color === 'pending') style="--inv-color:#b26300;--inv-tint:#fff4e2" @endif>
            <span class="inv-icon"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icons[$color] }}"/></svg></span>
            <span><strong>{{ $value }}</strong><small>{{ $label }}</small></span>
        </div>
    @endforeach
</div>
<nav class="sales-list-tabs" aria-label="Sales status">
    @foreach ($tabs as $key => $count)
        <a class="inv-button {{ request('tab', 'all') === $key ? 'inv-primary' : '' }}" href="{{ route($currentRoute, request()->except(['tab', 'page', 'payment', 'export']) + ['tab' => $key]) }}">{{ $key === 'all' ? 'All Sales' : ucfirst($key) }} ({{ number_format($count) }})</a>
    @endforeach
    <a class="inv-button {{ request('invoice') === 'yes' ? 'inv-primary' : '' }}" href="{{ route($currentRoute, request()->except(['invoice', 'page', 'export']) + (request('invoice') === 'yes' ? [] : ['invoice' => 'yes'])) }}">Invoices</a>
</nav>
<form method="GET" action="{{ route($currentRoute) }}" class="sales-list-filters" id="sales-list-filters">
    @if (request('invoice') === 'yes')<input type="hidden" name="invoice" value="yes">@endif
    <input class="inv-control sales-search" type="search" name="q" value="{{ request()->string('q') }}" placeholder="Search by order no., customer, product..." aria-label="Search sales">
    <label>Date Range
        <select name="period" class="inv-control" data-sales-filter>
            <option value="month" @selected(request('period', 'month') === 'month')>This Month ({{ $month->format('M j') }} – {{ $month->copy()->endOfMonth()->format('M j, Y') }})</option>
            <option value="previous" @selected(request('period') === 'previous')>Last Month</option>
            <option value="all" @selected(request('period') === 'all')>All Time</option>
        </select>
    </label>
    <label>Payment Status
        <select class="inv-control" name="payment" data-sales-filter>
            <option value="">All Status</option>
            @foreach (['paid' => 'Paid', 'partial' => 'Partial', 'pending' => 'Pending'] as $key => $label)
                <option value="{{ $key }}" @selected(request('payment', request('tab')) === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>Product
        <select class="inv-control" name="product" data-sales-filter>
            <option value="">All Products</option>
            @foreach ($products as $product)
                <option value="{{ $product->id }}" @selected(request()->integer('product') === $product->id)>{{ $product->name }}</option>
            @endforeach
        </select>
    </label>
    @if (request('tab') === 'cancelled')<input type="hidden" name="tab" value="cancelled">@endif
    <a class="inv-button sales-outline" href="{{ route($currentRoute) }}">Reset</a>
    <button type="submit" class="sr-only">Apply filters</button>
    <noscript><button class="inv-button">Apply filters</button></noscript>
</form>
<section class="inv-card inv-table-wrap">
    <table class="inv-table sales-list-table">
        <thead><tr>@foreach (['#', 'Order No.', 'Invoice Date', 'Sale Date', 'Customer Name', 'Contact Number', 'Address', 'Company Name', 'Product Description', 'Screen Size', 'Sale Type', 'Qty', 'Invoice Total', 'Paid Amount', 'Balance', 'Payment Status', 'Status', 'Salesman', 'Remarks', 'Actions'] as $heading)<th scope="col">{{ $heading }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse ($sales as $sale)
                @php
                    $payment = $sale->payment_status;
                    $orderStatus = $sale->order_status;
                @endphp
                <tr>
                    <td>{{ $sales->firstItem() + $loop->index }}</td>
                    <th scope="row">{{ $sale->order_number }}</th>
                    <td>{{ $sale->invoice_date?->format('d M Y') ?? '—' }}</td>
                    <td>{{ $sale->sale_date->format('d M Y') }}</td>
                    <td>{{ $sale->customer_name ?: $sale->customer }}</td>
                    <td>{{ $sale->contact_number ?? '—' }}</td>
                    <td>{{ $sale->address ?? '—' }}</td>
                    <td>{{ $sale->company_name ?? '—' }}</td>
                    <td>{{ $sale->product_description ?: $sale->product->name }}</td>
                    <td>{{ $sale->screen_size ?? '—' }}</td>
                    <td>{{ $sale->sale_type ?? '—' }}</td>
                    <td class="inv-number">{{ number_format($sale->quantity) }}</td>
                    <td>{{ \App\Models\ScreenSale::money($sale->total_paise) }}</td>
                    <td>{{ \App\Models\ScreenSale::money($sale->paid_paise) }}</td>
                    <td>{{ \App\Models\ScreenSale::money($sale->total_paise - $sale->paid_paise) }}</td>
                    <td><span class="inv-pill {{ $payment === 'Paid' ? 'inv-available' : 'inv-sold' }}" @if($payment === 'Partial') style="--inv-color:#b26300;--inv-tint:#fff4e2" @endif>{{ $payment }}</span></td>
                    <td><span class="inv-pill {{ ['Completed' => 'inv-available', 'Processing' => 'inv-rental', 'Cancelled' => 'inv-sold'][$orderStatus] }}">{{ $orderStatus }}</span></td>
                    <td>{{ $sale->salesman_display_name ?? '—' }}</td>
                    <td>{{ $sale->remarks ?? '—' }}</td>
                    <td><div class="sales-row-actions">
                        <a href="{{ route('screen-sales.show', $sale) }}" title="View order" aria-label="View {{ $sale->order_number }}"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></a>
                        <a href="{{ route('screen-sales.edit', $sale) }}" title="Edit order" aria-label="Edit {{ $sale->order_number }}"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 5 4 4M4 20l4-.8L20 7a2.8 2.8 0 0 0-4-4L4.8 15.2 4 20Z"/></svg></a>
                        <a class="sales-invoice" href="{{ route('screen-sales.download-invoice', $sale) }}" aria-label="Download invoice for {{ $sale->order_number }}" title="Download Invoice PDF">↓ PDF</a>
                        <form method="POST" action="{{ route('screen-sales.destroy', $sale) }}" onsubmit="return confirm('Delete this sale?')">@csrf @method('DELETE')<button type="submit" title="Delete sale" aria-label="Delete {{ $sale->order_number }}"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 15H6L5 6m4 4v7m6-7v7"/></svg></button></form>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="20" class="inv-empty">No sales orders found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="sales-mobile-cards">
        @forelse ($sales as $sale)
            <article class="sales-mobile-card">
                <div class="sales-mobile-card-head"><div><strong>{{ $sale->order_number }}</strong><span>{{ $sale->customer_name ?: $sale->customer }}</span></div><span class="inv-pill {{ $sale->payment_status === 'Paid' ? 'inv-available' : 'inv-sold' }}">{{ $sale->payment_status }}</span></div>
                <div class="sales-mobile-grid">
                    <div><small>COMPANY</small><span>{{ $sale->company_name ?: '—' }}</span></div>
                    <div><small>CONTACT</small><span>{{ $sale->contact_number ?: '—' }}</span></div>
                    <div><small>PRODUCT / SIZE</small><span>{{ $sale->product_description ?: $sale->product->name }}{{ $sale->screen_size ? ' / '.$sale->screen_size : '' }}</span></div>
                    <div><small>QTY</small><span>{{ number_format($sale->quantity) }}</span></div>
                    <div><small>INVOICE TOTAL</small><span>{{ \App\Models\ScreenSale::money($sale->total_paise) }}</span></div>
                    <div><small>SALE DATE</small><span>{{ $sale->sale_date->format('d M Y') }}</span></div>
                    <div><small>SALESMAN</small><span>{{ $sale->salesman_display_name ?: '—' }}</span></div>
                    <div><small>STATUS</small><span>{{ $sale->order_status }}</span></div>
                </div>
                <div class="sales-mobile-actions">
                    <a href="{{ route('screen-sales.show', $sale) }}">View</a>
                    <a href="{{ route('screen-sales.edit', $sale) }}">Edit</a>
                    <form method="POST" action="{{ route('screen-sales.destroy', $sale) }}" onsubmit="return confirm('Delete this sale?')">@csrf @method('DELETE')<button type="submit">Delete</button></form>
                </div>
            </article>
        @empty
            <p class="sales-mobile-empty">No sales orders found.</p>
        @endforelse
    </div>
</section>
<div class="inv-card sales-pages">
    @if ($sales->hasPages())
        {{ $sales->onEachSide(1)->links() }}
    @elseif ($sales->count())
        <span class="text-sm">Showing {{ $sales->firstItem() }} to {{ $sales->lastItem() }} of {{ $sales->total() }} sales</span>
    @else
        <span class="text-sm">0 sales</span>
    @endif
</div>
@endif
@endsection

@section('scripts')
<script>
    const salesFilters = document.getElementById('sales-list-filters');
    if (salesFilters) {
        salesFilters.querySelectorAll('[data-sales-filter]').forEach((field) => {
            field.addEventListener('change', () => {
                if (field.name === 'payment') salesFilters.querySelector('[name="tab"]')?.remove();
                salesFilters.requestSubmit();
            });
        });
    }
</script>
@endsection

