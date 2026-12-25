@extends('layouts.admin')

@section('content')
@if ($page === 'form')
    {{-- Create or edit a lead --}}
@php
    $title = $lead->exists ? 'Edit Lead' : 'Add Lead';
    $creator = $lead->exists ? ($lead->creator?->name ?? '—') : auth()->user()->name;
    $sectionIcons = [
        'Lead Details' => 'M8 4h8l2 3h2v14H4V7h2l2-3Zm1 5h6',
        'Requirement' => 'm12 2 10 5-10 5L2 7l10-5Zm-10 10 10 5 10-5M2 17l10 5 10-5',
        'Location' => 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Zm-5 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
        'Source & Campaign' => 'm3 10 16-5v14L3 14v-4Zm4 5 2 6h4l-2-5m8-6h3m-3 4h3',
        'Assignment & Status' => 'M3 21v-3a4 4 0 0 1 4-4h5a4 4 0 0 1 4 4v3H3Zm10-14a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm4 7 2 2 3-3',
    ];
    $columns = [
        [
            'Lead Details' => [
                'name' => ['Lead Name', 'Enter full name', 'text', true],
                'company' => ['Company / Organization', 'Enter company name'],
                'phone' => ['Phone Number', 'Enter phone number', 'tel', true],
                'first_call' => ['First Call', 'Enter first call details'],
                'first_call_date' => ['First Call Date', '', 'date'],
                'email' => ['Email', 'Enter email address', 'email'],
            ],
            'Requirement' => [
                'product_interest' => ['Product / Interest', 'Select product', 'select', true, $products->concat(['Custom'])->unique()->values(), true],
                'requirement_details' => ['Requirement Details', 'Enter requirement (e.g., No. of screens, location, etc.)', 'textarea', false, [], true],
            ],
            'Location' => [
                'city' => ['City', 'Select city', 'text', false, $cities],
                'pincode' => ['Pincode', 'Enter pincode'],
                'address' => ['Location / Address', 'Enter address or area'],
            ],
        ],
        [
            'Source & Campaign' => [
                'source' => ['Lead Source', 'Select source', 'select', true, ['Digital', 'Website', 'Referral', 'Event', 'Outreach', 'Organic Search', 'Paid Search', 'Social Media', 'Email', 'Phone', 'In Person', 'Other']],
                'platform' => ['Platform', 'Select platform', 'select', true, ['Google Ads', 'Meta Ads', 'Website', 'LinkedIn', 'WhatsApp', 'Phone', 'Event', 'Other']],
                'lead_type' => ['Lead Type', 'Select lead type', 'select', true, ['Direct', 'Digital']],
                'campaign' => ['Campaign Name', 'Select or enter campaign', 'text', false, $campaigns],
                'referrer' => ['Referrer / UTM (Optional)', 'Enter referrer or UTM', 'text', false, [], true],
            ],
            'Assignment & Status' => [
                'created_by_display' => ['Created By', '', 'readonly'],
                'assigned_name' => ['Assign To (Worker Name)', 'Enter worker name', 'text', true],
                'priority' => ['Priority', 'Select priority', 'select', false, \App\Models\SalesLead::PRIORITIES],
                'stage' => ['Status', 'Select status', 'select', true, \App\Models\SalesLead::STAGES],
                'remarks' => ['Remarks', 'Enter lead remarks or call notes', 'textarea', false, [], true],
                'follow_up_date' => ['Next Follow-up Date', '', 'date'],
                'follow_up_time' => ['Follow-up Time', '', 'time'],
            ],
        ],
    ];

@endphp

<main class="lead-page lead-editor">
    
<nav class="editor-breadcrumb" aria-label="Breadcrumb">
        
<a href="{{ route('sales.dashboard') }}">Lead Management
</a>
<span aria-hidden="true">›
</span>
        
<a href="{{ route('sales.index') }}">All Leads
</a>
<span aria-hidden="true">›
</span>
<strong aria-current="page">{{ $title }}
</strong>
    
</nav>
    
<div class="editor-heading">
        
<span class="editor-mark">
<svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
<path d="M15 21H3v-2a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5m-2-11a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm6 4v8m-4-4h8"/>
</svg>
</span>
        
<div>
<h1>{{ $title }}
</h1>
            @unless ($lead->exists)
<p>Create a new lead with source, platform, campaign and assignment details.
</p>@endunless
        
</div>
    
</div>
    
<form method="POST" action="{{ $lead->exists ? route('sales.update', $lead) : route('sales.store') }}">
        
@csrf
        
@if ($lead->exists) 
@method('PUT') 
@endif
        
<div class="editor-columns">
            
@foreach ($columns as $sections)
                
<div class="editor-stack">
                    
@foreach ($sections as $section => $fields)
                        
<section class="editor-card">
                            
<h2>
<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
<path d="{{ $sectionIcons[$section] }}"/>
</svg>{{ $section }}
</h2>
                            
<div @class(['editor-fields', 'editor-location' => $section === 'Location'])>
                                
@foreach ($fields as $field => $definition)
                                    
@php
    [$label, $placeholder] = $definition;
    $type = $definition[2] ?? 'text';
    $required = ($definition[3] ?? false) && (!$lead->exists || in_array($field, ['name', 'stage'], true));
    $choices = $definition[4] ?? [];
    $value = old($field, $field === 'follow_up_time' ? substr($lead->$field ?? '', 0, 5) : $lead->$field);
    $wide = $definition[5] ?? false;
    $suggestions = $type === 'text' && count($choices) > 0;

@endphp

<div @class(['editor-field', 'editor-wide' => $wide])>
    
<label for="{{ $field }}">{{ $label }} 
@if ($required)
<span class="editor-required" aria-hidden="true">*
</span>
@endif
</label>
    
@if ($type === 'readonly')
        
<input id="{{ $field }}" class="editor-readonly" value="{{ $creator }}" readonly>
    
@elseif ($type === 'select')
        
<select id="{{ $field }}" name="{{ $field }}" @required($required)>
            
<option value="">{{ $placeholder }}
</option>
            
@foreach ($choices as $key => $choice)
                
@php $option = $field === 'assigned_to' ? (string) $key : $choice; 
@endphp
                
<option value="{{ $option }}" @selected((string) $value === (string) $option)>{{ $choice }}
</option>
            
@endforeach
            
@if ($field !== 'assigned_to' && $value && !in_array($value, is_array($choices) ? $choices : $choices->all(), true))
                
<option value="{{ $value }}" selected>{{ $value }}
</option>
            
@endif
        
</select>
    
@elseif ($type === 'textarea')
        
<textarea id="{{ $field }}" name="{{ $field }}" maxlength="5000" placeholder="{{ $placeholder }}">{{ $value }}
</textarea>
    
@elseif ($field === 'phone')
        
@php
            $codes = ['+91' => '🇮🇳 +91', '+1' => '+1', '+44' => '+44', '+61' => '+61', '+65' => '+65', '+971' => '+971'];
            $code = old('phone_country_code', $lead->phone_country_code);
        
@endphp
        
<div class="editor-phone">
            
<select name="phone_country_code" aria-label="Country calling code">
                
<option value="">Code
</option>
                
@foreach ($codes as $key => $text)
                    
<option value="{{ $key }}" @selected($code === $key)>{{ $text }}
</option>
                
@endforeach
                
@if ($code && !isset($codes[$code])) 
<option value="{{ $code }}" selected>{{ $code }}
</option> 
@endif
            
</select>
            
<input id="{{ $field }}" name="{{ $field }}" type="tel" maxlength="40" value="{{ $value }}" placeholder="{{ $placeholder }}" @required($required)>
        
</div>
        @error('phone_country_code') 
<p class="editor-error" role="alert">{{ $message }}
</p> @enderror
    
@else
        
<input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ $value }}" placeholder="{{ $placeholder }}" 
@if ($suggestions) list="{{ $field }}-options" 
@endif @required($required)>
        
@if ($suggestions)
            
<datalist id="{{ $field }}-options">
@foreach ($choices as $choice)
<option value="{{ $choice }}">
</option>
@endforeach
</datalist>
        
@endif
    
@endif
    @error($field) 
<p class="editor-error" role="alert">{{ $message }}
</p> @enderror

</div>
                                
@endforeach
                            
</div>
                        
</section>
                    
@endforeach
                
</div>
            
@endforeach
        
</div>
        
<div class="editor-actions">
            
<a class="editor-cancel" href="{{ route('sales.index') }}">Cancel
</a>
            
<button class="lead-create inline-flex items-center justify-center gap-2" type="submit">
                
<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
<path d="M4 3h13l4 4v14H3V3h1Zm3 0v6h10V3M7 21v-7h10v7"/>
</svg>
                Save Lead
            
</button>
        
</div>
    
</form>

</main>

<script>
    (() => {
        const select = document.getElementById('product_interest');
        if (!select) return;
        const custom = document.createElement('input');
        custom.id = 'product_interest_custom';
        custom.name = 'product_interest_custom';
        custom.type = 'text';
        custom.maxLength = 255;
        custom.placeholder = 'Enter custom product or interest';
        custom.value = @json(old('product_interest_custom', ''));
        custom.hidden = select.value !== 'Custom';
        custom.style.marginTop = '8px';
        select.insertAdjacentElement('afterend', custom);

        select.addEventListener('change', () => {
            custom.hidden = select.value !== 'Custom';
            if (!custom.hidden) custom.focus();
        });
        select.form.addEventListener('submit', event => {
            if (select.value !== 'Custom') return;
            const value = custom.value.trim();
            if (!value) {
                event.preventDefault();
                custom.focus();
                custom.setCustomValidity('Enter a custom product or interest.');
                custom.reportValidity();
                return;
            }
            custom.setCustomValidity('');
            const option = new Option(value, value, true, true);
            select.add(option);
            select.value = value;
        });
    })();

</script>
@elseif ($page === 'preview')
    {{-- Check imported lead rows before saving --}}
<main class="h-full overflow-y-auto p-4 sm:p-6">
    
<h1 class="mb-4 text-[21px] font-medium">Sales Import Preview
</h1>
    
<p class="mb-3 text-sm">{{ count($rows) }} valid rows, {{ $duplicates }} duplicate workbook rows, {{ count($issues) }} rows with errors.
</p>
    
<p class="mb-4 text-sm text-slate-600">Previously imported matches will be skipped. Leads with no create date appear in the lead list and are excluded from quarterly totals.
</p>
    
@if ($issues)
        
<ul class="mb-4 list-disc rounded-xl border border-red-200 bg-white p-4 pl-8 text-sm text-red-700">
            
@foreach (array_slice($issues, 0, 20, true) as $line => $issue)
                
<li>Excel row {{ $line }} · {{ $issue }}
</li>
            
@endforeach
            
@if (count($issues) > 20)
<li>{{ count($issues) - 20 }} additional rows have errors.
</li>
@endif
        
</ul>
    
@endif
    
@if ($rows)
        
<div class="mb-4 overflow-x-auto rounded-xl border border-slate-200 bg-white">
            
<table class="w-full text-left text-sm">
                
<caption class="p-3 text-left">First {{ min(10, count($rows)) }} valid rows
</caption>
                
<thead class="bg-slate-50">
<tr>
@foreach (['Name', 'Phone', 'City', 'Date', 'Priority', 'Stage'] as $heading)
<th scope="col" class="p-3">{{ $heading }}
</th>
@endforeach
</tr>
</thead>
                
<tbody>
@foreach (array_slice($rows, 0, 10) as $row)
                    
<tr class="border-t border-slate-100">
@foreach (['name','phone','city','lead_date','priority','stage'] as $field)
<td class="p-3">{{ $row[$field] ?? '—' }}
</td>
@endforeach
</tr>
                
@endforeach
</tbody>
            
</table>
        
</div>
        
<form method="POST" action="{{ route('sales.import') }}" class="mb-4">
            
@csrf
            
<input type="hidden" name="token" value="{{ $token }}">
            
<button class="rounded-xl bg-brand px-4 py-2.5 text-sm font-semibold text-white">Import Valid Leads
</button>
        
</form>
    
@endif
    
<a href="{{ route('sales.index') }}" class="text-sm text-blue-700">Back to Sales Management
</a>

</main>
@else
    {{-- All Leads list, filters and actions --}}
<main class="lead-page">
    {{-- All leads, filters and actions --}}
    
<div class="lead-heading">
        
<div>
<p>Lead Management 
<span>›
</span> All Leads
</p>
<h1>All Leads
</h1>
</div>
        
<div class="flex items-center gap-2">
        
<form method="POST" action="{{ route('sales.upload-import') }}" enctype="multipart/form-data">
            
@csrf
            
<input id="lead-import-file-index" type="file" name="workbook" accept=".xlsx" class="sr-only" required onchange="this.form.requestSubmit()">
            
<label for="lead-import-file-index" class="cursor-pointer rounded-lg border border-red-200 bg-white px-4 py-2.5 font-semibold text-red-700">Import Excel
</label>
        
</form>
        
<a class="lead-create" href="{{ route('sales.create') }}">＋ Create Lead
</a>
        
</div>
    
</div>
    
@if (session('status')) 
<p role="status">{{ session('status') }}
</p> 
@endif
    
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
@endif
@endsection