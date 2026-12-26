@extends('layouts.admin-panel')

@section('inventory')
<style>
.rental-form-page{max-width:1360px;margin:0 auto}.rental-breadcrumb{font-size:13px;color:#617087;margin:0 0 9px}.rental-breadcrumb a{color:#33435d;text-decoration:none}.rental-breadcrumb span{margin:0 8px;color:#a0aabb}.rental-form-heading{display:flex;align-items:center;gap:13px;margin-bottom:18px}.rental-heading-icon{width:56px;height:56px;display:grid;place-items:center;border-radius:15px;background:#fff0f1;color:#f21e2a;flex:none}.rental-heading-icon svg{width:29px;height:29px}.rental-form-heading h1{font-size:25px;line-height:1.2;font-weight:800;margin:0}.rental-form-heading p{font-size:14px;color:#526079;margin:4px 0 0}.rental-form-layout{display:grid;grid-template-columns:minmax(0,1.75fr) minmax(260px,.8fr);gap:14px;align-items:start}.rental-form-main{display:grid;gap:14px}.rental-form-card{overflow:hidden;padding:0}.rental-form-card-title{display:flex;align-items:center;gap:9px;background:linear-gradient(90deg,#fff0f1,#fff7f8);color:#d71924;padding:12px 16px;font-size:16px;font-weight:800;margin:0}.rental-form-card-title svg{width:20px;height:20px}.rental-form-card-body{padding:16px}.rental-field-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px 15px}.rental-field-grid.three{grid-template-columns:repeat(3,minmax(0,1fr))}.rental-field{display:grid;gap:6px;min-width:0;font-size:13px;font-weight:700;color:#334155}.rental-field.full{grid-column:1/-1}.rental-field input,.rental-field select,.rental-field textarea{width:100%;min-height:42px;border:1px solid #dce4f1;border-radius:10px;background:#fff;padding:9px 11px;color:#152137;font-size:14px;outline:none}.rental-field input:focus,.rental-field select:focus{border-color:#f34c55;box-shadow:0 0 0 3px #fa20291a}.rental-required{color:#e11d2a}.rental-field small{font-weight:500;color:#758197}.rental-summary{position:sticky;top:12px}.rental-summary-list{display:grid;gap:0}.rental-summary-row{display:flex;justify-content:space-between;gap:10px;padding:12px 0;border-bottom:1px solid #edf1f7;font-size:13px}.rental-summary-row:last-child{border:0}.rental-summary-row span{color:#64748b}.rental-summary-row strong{text-align:right;color:#152137}.rental-summary-total{background:#fff0f1;color:#cb1721;border-radius:9px;padding:13px;margin-top:12px;display:flex;justify-content:space-between;font-weight:800}.rental-form-actions{display:flex;justify-content:flex-end;gap:10px;margin-top:16px}.rental-form-actions .inv-button{min-width:112px;min-height:42px}.rental-return-card{margin-top:14px}.rental-return-card p{color:#4b5870;font-size:14px}.rental-help{font-size:12px;color:#738198;margin:9px 0 0}
@media(max-width:900px){.rental-form-layout{grid-template-columns:1fr}.rental-summary{position:static}.rental-field-grid.three{grid-template-columns:repeat(2,minmax(0,1fr))}}
.rental-summary-box{display:block;width:100%;min-height:40px;margin-top:6px;padding:10px;border:1px solid #dce4f1;border-radius:9px;background:#f7f9fc;color:#26334a;font-size:13px;font-weight:700}
@media(max-width:560px){.rental-field-grid,.rental-field-grid.three{grid-template-columns:1fr}.rental-form-heading h1{font-size:21px}.rental-form-actions{flex-direction:column-reverse}.rental-form-actions .inv-button{width:100%}}
</style>
<div class="rental-form-page">
    <p class="rental-breadcrumb"><a href="{{ route('rentals.dashboard') }}">Rental</a><span>›</span><a href="{{ route('rentals.section', 'orders') }}">Rental Orders</a><span>›</span>{{ $rental->exists ? 'Edit Rental' : 'New Rental' }}</p>
    <div class="rental-form-heading">
        <span class="rental-heading-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 9h18"/><path d="M8 14h3m-3 3h7"/></svg></span>
        <div><h1>{{ $rental->exists ? 'Edit Rental '.$rental->rental_number : 'New Rental' }}</h1><p>{{ $rental->exists ? 'Update the customer, product, rental schedule and assignment details.' : 'Create a rental order and record its customer, product, schedule and salesperson.' }}</p></div>
    </div>

    <form method="POST" action="{{ $rental->exists ? route('rentals.update', $rental) : route('rentals.store') }}" id="rentalOrderForm">
        @csrf
        @if ($rental->exists) @method('PUT') @endif
        <div class="rental-form-layout">
            <div class="rental-form-main">
                <section class="inv-card rental-form-card">
                    <h2 class="rental-form-card-title">Customer Details</h2>
                    <div class="rental-form-card-body rental-field-grid">
                        <label class="rental-field">Date <span class="rental-required">*</span><input type="date" id="rentalStartsOn" name="starts_on" value="{{ old('starts_on', $rental->starts_on?->toDateString() ?? now('Asia/Kolkata')->toDateString()) }}" required></label>
                        <input type="hidden" id="rentalDueOn" name="due_on" value="{{ old('due_on', $rental->due_on?->toDateString() ?? $rental->starts_on?->toDateString() ?? now('Asia/Kolkata')->toDateString()) }}">
                        <label class="rental-field">Name <span class="rental-required">*</span><input name="customer" value="{{ old('customer', $rental->customer) }}" maxlength="255" placeholder="Enter customer name" required></label>
                        <label class="rental-field">Shop Name<input name="shop_name" value="{{ old('shop_name', $rental->shop_name) }}" maxlength="255" placeholder="Enter shop name"></label>
                        <label class="rental-field">Number<input type="tel" name="phone_number" value="{{ old('phone_number', \App\Support\ExcelRows::plainNumber($rental->phone_number)) }}" maxlength="40" placeholder="Enter contact number"></label>
                        <label class="rental-field">Salesman<input type="text" name="salesman_name" value="{{ old('salesman_name', $rental->salesman_name) }}" maxlength="255" placeholder="Enter salesman name"></label>
                        <label class="rental-field full">Address<textarea name="address" rows="2" maxlength="2000" placeholder="Enter address">{{ old('address', $rental->address) }}</textarea></label>
                    </div>
                </section>
                <section class="inv-card rental-form-card">
                    <h2 class="rental-form-card-title">Rental Items</h2>
                    <div class="rental-form-card-body rental-field-grid three">
                        <label class="rental-field">Product Name <span class="rental-required">*</span><select name="product_id" id="rental-product-select" required><option value="">Select product name</option><option value="__custom__" @selected(old('product_id') === '__custom__')>Custom</option>@foreach ($products as $product)<option value="{{ $product->id }}" @selected((string) old('product_id', $rental->product_id) === (string) $product->id)>{{ $product->name }}</option>@endforeach</select><input name="product_custom" id="rental-product-custom" maxlength="255" placeholder="Enter custom product name" value="{{ old('product_custom') }}" @if(old('product_id') !== '__custom__') hidden @endif></label>
                        <label class="rental-field">Product Size<input name="product_size" value="{{ old('product_size', $rental->product_size) }}" maxlength="100" placeholder="Enter product size"></label>
                        <label class="rental-field">Quantity <span class="rental-required">*</span><input type="number" name="quantity" min="1" max="1000000" value="{{ old('quantity', $rental->quantity ?? 1) }}" required></label>
                        <label class="rental-field">Status <span class="rental-required">*</span><select name="status" id="rentalStatus" required>@foreach (\App\Models\RentalOrder::STATUS_LABELS as $statusKey => $statusLabel)<option value="{{ $statusKey }}" @selected(old('status', $rental->exists ? $rental->rental_status : 'active') === $statusKey)>{{ $statusLabel }}</option>@endforeach</select></label>
                        <label class="rental-field full">Remarks<textarea name="remarks" rows="2" maxlength="2000" placeholder="Add rental remarks">{{ old('remarks', $rental->remarks) }}</textarea></label>
                        <label class="rental-field">Rent (&#8377;) <span class="rental-required">*</span><input type="number" name="amount" min="0" max="999999999.99" step="0.01" value="{{ old('amount', $rental->amount_paise !== null ? number_format($rental->amount_paise / 100, 2, '.', '') : '') }}" placeholder="Enter rent" required></label>
                    </div>
                </section>
            </div>

            <aside class="inv-card rental-form-card rental-summary">
                <h2 class="rental-form-card-title"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 4h16v16H4zM8 8h8m-8 4h8m-8 4h5"/></svg>Rental Summary</h2>
                <div class="rental-form-card-body">
                    <div class="rental-summary-list">
                        <div class="rental-summary-row"><span>#</span><strong>{{ $rental->exists ? $rental->id : 'Auto after save' }}</strong></div>
                        <div class="rental-summary-row"><span>Rental No.</span><strong>{{ $rental->exists ? $rental->rental_number : 'Assigned after save' }}</strong></div>
                        <div class="rental-summary-row"><span>Rental Period</span><strong id="rentalPeriodPreview" class="rental-summary-box">—</strong></div>
                        <div class="rental-summary-row"><span>Status</span><strong id="rentalStatusPreview" class="rental-summary-box" @if($rental->exists) data-saved="true" @endif>{{ $rental->exists ? \App\Models\RentalOrder::STATUS_LABELS[$rental->rental_status] : 'New' }}</strong></div>
                    </div>
                    <div class="rental-summary-total"><span>Total Amount</span><span id="rentalAmountPreview">&#8377;0.00</span></div>
                    <p class="rental-help">Rental status updates automatically based on the start, end and return dates.</p>
                    <div class="rental-form-actions"><a class="inv-button" href="{{ route('rentals.section', 'orders') }}">Cancel</a><button type="submit" class="inv-button inv-primary">{{ $rental->exists ? 'Update Rental' : 'Save Rental' }}</button></div>
                </div>
            </aside>
        </div>
    </form>

    <script>
        const rentalProduct = document.getElementById('rental-product-select');
        const rentalCustomProduct = document.getElementById('rental-product-custom');
        rentalProduct.addEventListener('change', () => {
            rentalCustomProduct.hidden = rentalProduct.value !== '__custom__';
            if (!rentalCustomProduct.hidden) rentalCustomProduct.focus();
        });
    </script>

    @if ($rental->exists)
        <section class="inv-card rental-return-card">
            <h2>Rental Return</h2>
            @if ($rental->returned_on)
                <p>Returned on {{ $rental->returned_on->format('d M Y') }}.</p>
            @elseif ($rental->rental_status === 'scheduled')
                <p>Returns can be recorded from the rental start date.</p>
            @else
                <form method="POST" action="{{ route('rentals.return', $rental) }}" class="inv-actions" style="justify-content:flex-start">
                    @csrf
                    <label class="inv-field" style="margin:0">Returned On<input class="inv-control" type="date" name="returned_on" min="{{ $rental->starts_on->toDateString() }}" max="{{ now('Asia/Kolkata')->toDateString() }}" value="{{ old('returned_on', now('Asia/Kolkata')->toDateString()) }}" required></label>
                    <button class="inv-button inv-primary">Record Return</button>
                </form>
            @endif
        </section>
    @endif
</div>
<script>
(() => {
    const amount = document.querySelector('[name="amount"]');
    const starts = document.getElementById('rentalStartsOn');
    const due = document.getElementById('rentalDueOn');
    const statusField = document.getElementById('rentalStatus');
    const amountPreview = document.getElementById('rentalAmountPreview');
    const periodPreview = document.getElementById('rentalPeriodPreview');
    const statusPreview = document.getElementById('rentalStatusPreview');
    const statusLabels = { active: 'Active', scheduled: 'Scheduled', due: 'Due for Return', overdue: 'Overdue', completed: 'Return', closed: 'Close' };
    statusField?.addEventListener('change', () => { statusField.dataset.manual = 'true'; update(); });
    const update = () => {
        const value = Number(amount?.value || 0);
        amountPreview.textContent = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', minimumFractionDigits: 2 }).format(value);
        const startDate = starts?.value ? new Date(`${starts.value}T00:00:00`) : null;
        const endDate = due?.value ? new Date(`${due.value}T00:00:00`) : null;
        const days = startDate && endDate ? Math.round((endDate - startDate) / 86400000) : 0;
        periodPreview.textContent = days >= 0 ? `${days} ${days === 1 ? 'Day' : 'Days'}` : 'Check dates';
        if (statusField && !statusField.dataset.manual && !statusField.dataset.saved) {
            const today = new Date(); today.setHours(0, 0, 0, 0);
            let status = 'active';
            if (startDate && endDate && startDate > today) status = 'scheduled';
            else if (endDate && endDate < today) status = 'overdue';
            else if (endDate && endDate <= new Date(today.getTime() + 7 * 86400000)) status = 'due';
            statusField.value = status;
        }
        if (statusPreview && statusField) statusPreview.textContent = statusLabels[statusField.value] || 'New';
    };
    [amount, starts, due].forEach((field) => field?.addEventListener('input', update));
    starts?.addEventListener('change', () => { if (due) due.value = starts.value; update(); });
    if (statusField && {{ $rental->exists ? 'true' : 'false' }}) statusField.dataset.saved = 'true';
    update();
})();
</script>
@endsection
