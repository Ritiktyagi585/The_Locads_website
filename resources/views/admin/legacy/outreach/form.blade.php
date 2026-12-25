@extends('layouts.admin')

@section('seo')
    <title>{{ $editing ? 'Edit' : 'Add' }} {{ !empty($rental) ? 'Rental' : 'Outreach' }} Entry | TheLocAds CRM</title>
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
    @php
        $rental = $rental ?? false;
        $module = $rental ? 'rental-model' : 'outreach';
        $fields = $rental ? ['date' => 'Date'] : [];
        $fields += [
            'name' => 'Name', 'shop_name' => 'Shop Name', 'number' => 'Number',
            'address' => 'Address', 'product' => 'Product', 'quantity' => 'Quantity',
            'status' => 'Status',
        ];
        $fields += $rental
            ? ['remarks' => 'Remarks', 'rent' => 'Rent']
            : ['follow_up' => 'Follow Up', 'follow_up_status' => 'Follow-up Status'];
    @endphp
    <main class="h-full overflow-y-auto p-4 sm:p-6">
        <h1 class="mb-5 text-[21px] font-medium text-[#101828]">{{ $editing ? 'Edit' : 'Add' }} {{ $rental ? 'Rental' : 'Outreach' }} Entry</h1>
        @if ($errors->any())
            <ul role="alert" class="mb-4 list-disc rounded-lg bg-red-50 p-4 pl-8 text-sm text-red-800">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <form id="outreach-form" method="POST" action="{{ $editing ? route($module . '.update', $editing) : route($module . '.store') }}" class="rounded-xl border border-slate-200 bg-white p-5">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($fields as $field => $label)
                    <div>
                        <label for="outreach-{{ $field }}" class="block text-sm font-medium">{{ $label }}</label>
                        @if ($field === 'status')
                            @php
                                $status = old('status', $editing?->status);
                                $statusOptions = ['Active', 'Inactive'];
                                if ($editing?->status && !in_array($editing->status, $statusOptions, true)) {
                                    $statusOptions[] = $editing->status;
                                }
                            @endphp
                            <select id="outreach-status" name="status" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm">
                                <option value="">Select status</option>
                                @foreach ($statusOptions as $option)
                                    <option value="{{ $option }}" @selected($status === $option)>{{ $option }}</option>
                                @endforeach
                            </select>
                        @elseif ($field === 'remarks')
                            <textarea id="outreach-remarks" name="remarks" rows="3" maxlength="2000" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">{{ old($field, $editing?->{$field}) }}</textarea>
                        @else
                            <input id="outreach-{{ $field }}" name="{{ $field }}"
                                type="{{ match ($field) { 'date' => 'date', 'quantity', 'rent' => 'number', 'number' => 'tel', default => 'text' } }}"
                                @if ($field === 'quantity') min="1" @endif
                                @if ($field === 'rent') min="0" max="9999999999.99" step="0.01" @endif
                                @if (in_array($field, ['name', 'date'], true)) required @endif
                                value="{{ old($field, $editing?->{$field}) }}"
                                class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="mt-4 flex items-center gap-3">
                <button type="submit" class="rounded-xl bg-brand px-4 py-2.5 text-sm font-semibold text-white">{{ $editing ? 'Save Changes' : 'Add Entry' }}</button>
                <a href="{{ route($module . '.index') }}" class="text-sm font-medium text-[#4A5565]">Cancel</a>
            </div>
        </form>
    </main>
@endsection
