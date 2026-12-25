@extends('layouts.admin-panel')

@section('inventory')
<style>
.return-form-page{max-width:1420px;margin:0 auto}.return-breadcrumb{font-size:13px;color:#66748b;margin:0 0 10px}.return-breadcrumb a{color:#33435d;text-decoration:none}.return-breadcrumb span{padding:0 8px;color:#9aa4b4}.return-form-heading{display:flex;align-items:center;gap:13px;margin-bottom:18px}.return-form-icon{width:56px;height:56px;display:grid;place-items:center;border-radius:15px;background:#fff0f1;color:#ef202b}.return-form-icon svg{width:29px;height:29px}.return-form-heading h1{font-size:25px;font-weight:800;line-height:1.2;margin:0}.return-form-heading p{font-size:14px;color:#536078;margin:4px 0 0}.return-form-grid{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(310px,1fr);gap:14px;align-items:start}.return-form-card{padding:0;overflow:hidden}.return-form-card h2{margin:0;padding:13px 16px;background:linear-gradient(90deg,#fff0f1,#fff8f8);color:#d71924;font-size:16px;font-weight:800}.return-form-body{padding:17px;display:grid;grid-template-columns:1fr 1fr;gap:14px}.return-form-field{display:grid;gap:6px;font-size:13px;font-weight:700;color:#334155}.return-form-field.full{grid-column:1/-1}.return-form-field input,.return-form-field select{width:100%;min-height:42px;padding:9px 11px;border:1px solid #dce4f1;border-radius:10px;background:#fff;color:#17243b;font-size:14px}.return-info{padding:12px 16px}.return-info-row{display:grid;grid-template-columns:minmax(105px,.7fr) minmax(0,1.3fr);align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #edf1f7;font-size:13px}.return-info-row:last-child{border:0}.return-info-row span{color:#64748b}.return-info-row strong{display:block;min-height:34px;padding:8px 9px;border:1px solid #dce4f1;border-radius:8px;background:#f8fafd;color:#17243b;overflow-wrap:anywhere}.return-form-actions{display:flex;justify-content:flex-end;gap:10px;padding:0 17px 17px}.return-form-actions .inv-button{min-width:110px;min-height:42px}.return-status-note{grid-column:1/-1;padding:11px;border-radius:9px;background:#fff8e9;color:#8b5800;font-size:12px}.return-info-empty{padding:14px;border:1px dashed #cbd5e1;border-radius:9px;color:#64748b;font-size:13px}
@media(max-width:780px){.return-form-grid{grid-template-columns:1fr}.return-form-heading h1{font-size:22px}}
@media(max-width:520px){.return-form-body{grid-template-columns:1fr}.return-form-field.full,.return-status-note{grid-column:auto}.return-form-actions{flex-direction:column-reverse}.return-form-actions .inv-button{width:100%}}
</style>
<div class="return-form-page">
    <p class="return-breadcrumb"><a href="{{ route('rentals.dashboard') }}">Rental</a><span>›</span><a href="{{ route('rentals.section', 'returns') }}">Rental Returns</a><span>›</span>{{ $rental ? 'Edit Return' : 'New Return' }}</p>
    <div class="return-form-heading"><span class="return-form-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11a9 9 0 1 1 2.6 6.4M3 4v7h7"/></svg></span><div><h1>{{ $rental ? 'Edit Rental Return' : 'New Return' }}</h1><p>Choose a rental, record its return condition and update its return status.</p></div></div>
    <form method="POST" action="{{ $rental ? route('rentals.returns.update', $rental) : route('rentals.returns.store') }}">
        @csrf
        @if ($rental) @method('PUT') @endif
        <div class="return-form-grid">
            <section class="inv-card return-form-card">
                <h2>Return Details</h2>
                <div class="return-form-body">
                    @if (!$rental)
                        <label class="return-form-field full">Rental Order <span style="color:#e11d2a">*</span><select name="rental_id" id="returnRentalSelect" required><option value="">Select rental order</option>@foreach ($orders as $order)<option value="{{ $order->id }}" data-rental-no="{{ $order->rental_number }}" data-customer="{{ $order->customer }}" data-product="{{ $order->product?->name ?? 'Product' }}" data-qty="{{ $order->quantity ?? 1 }}" data-due="{{ $order->due_on->format('d M Y') }}" @selected((string)old('rental_id') === (string)$order->id)>{{ $order->rental_number }} · {{ $order->customer }} · {{ $order->product?->name ?? 'Product' }}</option>@endforeach</select></label>
                    @else
                        <div class="return-form-field full">Rental Order<div class="inv-control" style="display:flex;align-items:center">{{ $rental->rental_number }} · {{ $rental->customer }}</div></div>
                    @endif
                    <label class="return-form-field">Return Status <span style="color:#e11d2a">*</span><select name="return_status" id="returnStatusSelect" required>@foreach (\App\Models\RentalOrder::RETURN_STATUS_LABELS as $key=>$label)<option value="{{ $key }}" @selected(old('return_status', $rental?->return_status ?? ($rental?->returned_on ? 'returned' : 'in_progress')) === $key)>{{ $label }}</option>@endforeach</select></label>
                    <label class="return-form-field">Item Condition <span style="color:#e11d2a">*</span><select name="return_condition" id="returnConditionSelect" required>@foreach (\App\Models\RentalOrder::RETURN_CONDITION_LABELS as $key=>$label)<option value="{{ $key }}" @selected(old('return_condition', $rental?->return_condition ?? 'ok') === $key)>{{ $label }}</option>@endforeach</select></label>
                    <label class="return-form-field full">Return Date <input type="date" name="returned_on" id="returnDateInput" value="{{ old('returned_on', $rental?->returned_on?->toDateString() ?? now('Asia/Kolkata')->toDateString()) }}" max="{{ now('Asia/Kolkata')->toDateString() }}"></label>
                    <div class="return-status-note" id="returnStatusHelp">Choose “Returned” to close the rental. “In Progress” and “Inspection” keep the return open.</div>
                </div>
                <div class="return-form-actions"><a class="inv-button" href="{{ route('rentals.section', 'returns') }}">Cancel</a><button class="inv-button inv-primary">Save Return</button></div>
            </section>
            <aside class="inv-card return-form-card"><h2>Return Entry Preview</h2><div class="return-info">
                <div class="return-info-row"><span>#</span><strong>{{ $rental?->id ?? 'Auto after save' }}</strong></div>
                <div class="return-info-row"><span>Return No.</span><strong>{{ $rental?->return_number ?? 'Assigned after save' }}</strong></div>
                <div class="return-info-row"><span>Rental No.</span><strong id="previewRentalNo">{{ $rental?->rental_number ?? 'Select rental order' }}</strong></div>
                <div class="return-info-row"><span>Customer / Company</span><strong id="previewCustomer">{{ $rental?->customer ?? '—' }}</strong></div>
                <div class="return-info-row"><span>Product</span><strong id="previewProduct">{{ $rental?->product?->name ?? '—' }}</strong></div>
                <div class="return-info-row"><span>Qty</span><strong id="previewQty">{{ $rental?->quantity ?? '—' }}</strong></div>
                <div class="return-info-row"><span>Return Date</span><strong id="previewDate">{{ old('returned_on', $rental?->returned_on?->format('d M Y') ?? now('Asia/Kolkata')->format('d M Y')) }}</strong></div>
                <div class="return-info-row"><span>Condition</span><strong id="previewCondition">{{ \App\Models\RentalOrder::RETURN_CONDITION_LABELS[old('return_condition', $rental?->return_condition ?? 'ok')] }}</strong></div>
                <div class="return-info-row"><span>Return Status</span><strong id="previewStatus">{{ \App\Models\RentalOrder::RETURN_STATUS_LABELS[old('return_status', $rental?->return_status ?? ($rental?->returned_on ? 'returned' : 'in_progress'))] }}</strong></div>
                <div class="return-info-row"><span>Actions</span><strong>Save Return</strong></div>
                @if (!$rental && $orders->isEmpty())<p class="return-info-empty">No unreturned rentals are available for a new return entry.</p>@endif
            </div></aside>
        </div>
    </form>
</div>
<script>
(() => {
    const status = document.getElementById('returnStatusSelect');
    const date = document.getElementById('returnDateInput');
    const condition = document.getElementById('returnConditionSelect');
    const rentalSelect = document.getElementById('returnRentalSelect');
    const statusLabels = { returned: 'Returned', in_progress: 'In Progress', inspection: 'Inspection' };
    const conditionLabels = { ok: 'OK', minor_issue: 'With Minor Issue', defective: 'Defective' };
    const update = () => {
        if (date) date.required = status?.value === 'returned';
        const selected = rentalSelect?.selectedOptions?.[0];
        const setText = (id, value) => { const el = document.getElementById(id); if (el && value) el.textContent = value; };
        if (selected?.value) {
            setText('previewRentalNo', selected.dataset.rentalNo);
            setText('previewCustomer', selected.dataset.customer);
            setText('previewProduct', selected.dataset.product);
            setText('previewQty', selected.dataset.qty);
        }
        const dateText = date?.value ? new Intl.DateTimeFormat('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }).format(new Date(`${date.value}T00:00:00`)) : '';
        setText('previewDate', dateText);
        setText('previewStatus', statusLabels[status?.value]);
        setText('previewCondition', conditionLabels[condition?.value]);
    };
    [status, condition, rentalSelect, date].forEach((field) => { field?.addEventListener('change', update); field?.addEventListener('input', update); });
    update();
})();
</script>
@endsection
