@extends('layouts.admin')

@section('seo')
  @include('components.seo.seo-meta', [
      'title' => 'Enquiries | The Locads CRM',
      'description' => 'Internal The Locads enquiry management page for sell, rent, and ticket enquiries.',
      'keywords' => 'enquiry management, The Locads CRM, sell enquiry, rental enquiry, ticket enquiry',
      'robots' => 'noindex,nofollow'
  ])
@endsection

  @php
    $currentType = request('type');
    $sidebarActiveClass = 'bg-brand text-white transition hover:bg-red-500';
    $sidebarInactiveClass = 'text-[#4A5565] transition hover:bg-slate-50 hover:text-[#101828]';
    $isTicketActive = $currentType === 'ticket';
    $licenseSlug = (string) request()->route('productSlug', '');
    $isLicenceSidebarActive = request()->routeIs('licence.index', 'products.index-g', 'products.show', 'products.show-b')
        || (request()->routeIs('products.detail') && str_contains(strtolower($licenseSlug), 'licen'));
    $pageTitle = $isTicketActive ? 'Ticket Enquiry' : 'Enquiries';
  @endphp
@section('styles')
  <style>
    .enquiry-card { transition: box-shadow 0.18s, border-color 0.18s, transform 0.18s; }
    .enquiry-card:hover { box-shadow: 0 8px 28px rgba(242,72,72,0.10); border-color: #fecaca; transform: translateY(-2px); }
    .badge-sell { background: #dbeafe; color: #1d4ed8; }
    .badge-rent { background: #fee2e2; color: #b91c1c; }
    .badge-ticket { background: #fef3c7; color: #b45309; }
    .modal-overlay { backdrop-filter: blur(4px); }
    .enquiry-export-menu { position: relative; z-index: 10; }
    .enquiry-export-menu summary { cursor: pointer; list-style: none; }
    .enquiry-export-menu summary::-webkit-details-marker { display: none; }
    .enquiry-export-options { position: absolute; top: calc(100% + 6px); left: 0; min-width: 140px; }
    .admin-logo,
    .admin-logo:hover,
    .admin-logo img,
    .admin-logo img:hover {
      animation: none !important;
      bottom: auto !important;
      top: auto !important;
      margin-top: 0 !important;
      transform: none !important;
      transition: none !important;
    }
  </style>
@endsection

@section('content')
<div class="flex h-full overflow-hidden bg-[#F9FAFB]">
<div class="flex min-w-0 flex-1 flex-col overflow-hidden">
<main class="flex-1 overflow-y-auto bg-[#F9FAFB] p-4 sm:p-6">
      <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
          <h1 class="text-[21px] font-medium tracking-[-0.02em] text-[#101828]">{{ $pageTitle }}</h1>
          <p class="mt-1 text-[12.5px] text-[#4A5565]">Track sell, rent, and ticket enquiries live from the contact forms.</p>
          @if (session('enquiry_updated'))
            <p class="mt-2 text-[12.5px] font-semibold text-green-600">Enquiry updated and synced with database.</p>
          @endif
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <details id="enquiriesExportMenu" class="enquiry-export-menu">
            <summary class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[13.5px] font-semibold text-[#364153] transition hover:bg-slate-50">
              <svg width="15" height="15" fill="none" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M5 16v4h14v-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              Export
              <svg width="12" height="12" fill="none" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </summary>
            <div class="enquiry-export-options overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
              @foreach (['pdf' => 'PDF', 'xlsx' => 'Excel (.xlsx)'] as $format => $label)
                <a data-enquiries-export href="{{ route('enquiries.index', ['export' => $format] + request()->only(['type', 'source'])) }}" class="block px-4 py-2.5 text-sm font-medium text-[#364153] hover:bg-slate-50">{{ $label }}</a>
              @endforeach
            </div>
          </details>
          <a href="{{ route('enquiries.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand px-4 py-2.5 text-[13.5px] font-semibold text-white shadow-sm transition hover:bg-red-500">
            <svg width="15" height="15" fill="none" viewBox="0 0 24 24"><path d="M21 12a9 9 0 10-2.64 6.36" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M21 3v6h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Refresh Data
          </a>
        </div>
      </div>

      <div class="mb-5 grid grid-cols-2 gap-3 xl:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-soft">
          <div class="text-[11px] font-medium uppercase tracking-wide text-[#4A5565]">Total</div>
          <div class="mt-1 text-[22px] font-bold text-[#101828]">{{ $stats['total'] }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-soft">
          <div class="text-[11px] font-medium uppercase tracking-wide text-[#4A5565]">Sell</div>
          <div class="mt-1 text-[22px] font-bold text-blue-600">{{ $stats['sell'] }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-soft">
          <div class="text-[11px] font-medium uppercase tracking-wide text-[#4A5565]">Rent</div>
          <div class="mt-1 text-[22px] font-bold text-red-500">{{ $stats['rent'] }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-soft">
          <div class="text-[11px] font-medium uppercase tracking-wide text-[#4A5565]">Ticket</div>
          <div class="mt-1 text-[22px] font-bold text-amber-600">{{ $stats['ticket'] }}</div>
        </div>
      </div>

      <div class="mb-5 flex flex-wrap items-center gap-3">
        <select id="typeFilter" onchange="filterEnquiries()" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-[#4A5565] outline-none focus:border-brand">
          <option value="">All Types</option>
          <option value="product">Product Enquiry</option>
          <option value="retail">Retail Enquiry</option>
          <option value="franchise">Franchise Enquiry</option>
          <option value="reseller">Reseller Enquiry</option>
          <option value="demo">Demo Enquiry</option>
          <option value="sell">Sell Enquiry</option>
          <option value="rent">Rental Enquiry</option>
          <option value="ticket">Ticket Enquiry</option>
        </select>
        <select id="sourceFilter" onchange="filterEnquiries()" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-[#4A5565] outline-none focus:border-brand">
          <option value="">All Sources</option>
          @foreach ($sources as $source)
            <option value="{{ $source }}">{{ ucfirst(str_replace('-', ' ', $source)) }}</option>
          @endforeach
        </select>
      </div>

      <div class="space-y-4">
        <div id="enquiriesMobileList" class="grid gap-3 md:hidden">
          @foreach ($enquiries as $enquiry)
            @php
              $fullName = trim($enquiry['first_name'] . ' ' . $enquiry['last_name']);
              $typeLabel = match ($enquiry['enquiry_type']) {
                'product' => 'Product Enquiry',
                'retail' => 'Retail Enquiry',
                'franchise' => 'Franchise Enquiry', 'reseller' => 'Reseller Enquiry',
                'demo' => 'Demo Enquiry',
                'rent' => 'Rental Enquiry',
                'ticket' => 'Ticket Enquiry',
                default => 'Sell Enquiry',
              };
              $typeClass = $enquiry['enquiry_type'] === 'rent' ? 'badge-rent' : ($enquiry['enquiry_type'] === 'ticket' ? 'badge-ticket' : 'badge-sell');
              $viewPayload = [
                'id' => $enquiry['id'],
                'name' => $fullName,
                'email' => $enquiry['email'],
                'company_name' => $enquiry['company_name'] ?: 'Not shared',
                'source_page' => ucfirst(str_replace('-', ' ', $enquiry['source_page'])),
                'product_category' => $enquiry['product_category'] ?: 'Not shared',
                'product_name' => $enquiry['product_name'] ?: 'Not shared',
                'type' => $typeLabel,
                'message' => $enquiry['message'],
                'feedback_remark' => $enquiry['feedback_remark'] ?? '',
                'created_at' => $enquiry['created_at'] ?: 'Not available',
              ];
              $editPayload = [
                'action' => route('enquiries.update', $enquiry['id']),
                'first_name' => $enquiry['first_name'],
                'last_name' => $enquiry['last_name'],
                'email' => $enquiry['email'],
                'company_name' => $enquiry['company_name'] ?? '',
                'source_page' => $enquiry['source_page'],
                'product_category' => $enquiry['product_category'] ?? '',
                'product_name' => $enquiry['product_name'] ?? '',
                'enquiry_type' => $enquiry['enquiry_type'],
                'message' => $enquiry['message'],
                'feedback_remark' => $enquiry['feedback_remark'] ?? '',
              ];
            @endphp
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-soft"
              data-name="{{ strtolower($fullName) }}"
              data-email="{{ strtolower($enquiry['email']) }}"
              data-company="{{ strtolower($enquiry['company_name'] ?? '') }}"
              data-source="{{ strtolower($enquiry['source_page']) }}"
              data-type="{{ $enquiry['enquiry_type'] }}">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="text-[14px] font-semibold leading-5 text-[#101828] break-words">{{ $fullName }}</div>
                  <div class="mt-1 text-[12px] leading-5 text-[#4A5565] break-words">{{ $enquiry['company_name'] ?: 'Not shared' }}</div>
                </div>
                <span class="shrink-0 rounded-full px-2.5 py-1 text-[10.5px] font-semibold {{ $typeClass }}">{{ $typeLabel }}</span>
              </div>

              <div class="mt-4 space-y-3 text-[12.5px] text-[#4A5565]">
                <div>
                  <div class="text-[10.5px] font-semibold uppercase tracking-wide text-slate-400">Contact</div>
                  <div class="mt-1 break-all">{{ $enquiry['email'] }}</div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                  <div class="min-w-0">
                    <div class="text-[10.5px] font-semibold uppercase tracking-wide text-slate-400">Source</div>
                    <div class="mt-1 break-words">{{ ucfirst(str_replace('-', ' ', $enquiry['source_page'])) }}</div>
                  </div>
                  <div class="min-w-0">
                    <div class="text-[10.5px] font-semibold uppercase tracking-wide text-slate-400">Received</div>
                    <div class="mt-1 break-words">{{ $enquiry['created_at'] }}</div>
                  </div>
                </div>
                <div>
                  <div class="text-[10.5px] font-semibold uppercase tracking-wide text-slate-400">Product / Section</div>
                  <div class="mt-1 font-medium text-[#101828] break-words">{{ $enquiry['product_name'] ?: 'Not shared' }}</div>
                  <div class="mt-1 break-words">{{ $enquiry['product_category'] ?: 'Not shared' }}</div>
                </div>
              </div>

              <div class="mt-4 flex gap-2">
                <button type="button" onclick="openEnquiryModal(@js($viewPayload))" class="inline-flex h-9 flex-1 items-center justify-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 text-[11.5px] font-medium text-slate-600 transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-600">
                  <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg>
                  View
                </button>
                <button type="button" onclick="openEditEnquiryModal(@js($editPayload))" class="inline-flex h-9 flex-1 items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-[11.5px] font-medium text-slate-600 transition hover:border-amber-200 hover:bg-amber-50 hover:text-amber-600">
                  <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4 4 0 01-1.897 1.13L6 18l.8-2.685a4 4 0 011.13-1.897l8.932-8.931z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                  Edit
                </button>
              </div>
            </div>
          @endforeach
        </div>

      <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-soft hidden md:block">
        <div class="overflow-x-auto">
          <table class="min-w-[1040px] w-full text-left">
            <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-wide text-slate-500">
              <tr>
                <th class="px-4 py-3">Customer</th>
                <th class="px-4 py-3">Contact</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Source</th>
                <th class="px-4 py-3">Product / Section</th>
                <th class="px-4 py-3">Received</th>
                <th class="px-4 py-3 text-right">Actions</th>
              </tr>
            </thead>
            <tbody id="enquiriesTableBody" class="divide-y divide-slate-100 text-[13px]">
              @foreach ($enquiries as $enquiry)
                @php
                  $fullName = trim($enquiry['first_name'] . ' ' . $enquiry['last_name']);
                  $typeLabel = match ($enquiry['enquiry_type']) {
                    'product' => 'Product Enquiry',
                    'retail' => 'Retail Enquiry',
                    'franchise' => 'Franchise Enquiry', 'reseller' => 'Reseller Enquiry',
                    'demo' => 'Demo Enquiry',
                    'rent' => 'Rental Enquiry',
                    'ticket' => 'Ticket Enquiry',
                    default => 'Sell Enquiry',
                  };
                  $typeClass = $enquiry['enquiry_type'] === 'rent' ? 'badge-rent' : ($enquiry['enquiry_type'] === 'ticket' ? 'badge-ticket' : 'badge-sell');
                  $viewPayload = [
                    'id' => $enquiry['id'],
                    'name' => $fullName,
                    'email' => $enquiry['email'],
                    'company_name' => $enquiry['company_name'] ?: 'Not shared',
                    'source_page' => ucfirst(str_replace('-', ' ', $enquiry['source_page'])),
                    'product_category' => $enquiry['product_category'] ?: 'Not shared',
                    'product_name' => $enquiry['product_name'] ?: 'Not shared',
                    'type' => $typeLabel,
                    'message' => $enquiry['message'],
                    'feedback_remark' => $enquiry['feedback_remark'] ?? '',
                    'created_at' => $enquiry['created_at'] ?: 'Not available',
                  ];
                  $editPayload = [
                    'action' => route('enquiries.update', $enquiry['id']),
                    'first_name' => $enquiry['first_name'],
                    'last_name' => $enquiry['last_name'],
                    'email' => $enquiry['email'],
                    'company_name' => $enquiry['company_name'] ?? '',
                    'source_page' => $enquiry['source_page'],
                    'product_category' => $enquiry['product_category'] ?? '',
                    'product_name' => $enquiry['product_name'] ?? '',
                    'enquiry_type' => $enquiry['enquiry_type'],
                    'message' => $enquiry['message'],
                    'feedback_remark' => $enquiry['feedback_remark'] ?? '',
                  ];
                @endphp
                <tr class="transition hover:bg-slate-50" data-name="{{ strtolower($fullName) }}" data-email="{{ strtolower($enquiry['email']) }}" data-company="{{ strtolower($enquiry['company_name'] ?? '') }}" data-source="{{ strtolower($enquiry['source_page']) }}" data-type="{{ $enquiry['enquiry_type'] }}">
                  <td class="px-4 py-3 align-top">
                    <div class="font-semibold text-[#101828]">{{ $fullName }}</div>
                    <div class="mt-1 text-[12px] text-[#4A5565]">{{ $enquiry['company_name'] ?: 'Not shared' }}</div>
                  </td>
                  <td class="px-4 py-3 align-top text-[#4A5565]">{{ $enquiry['email'] }}</td>
                  <td class="px-4 py-3 align-top">
                    <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $typeClass }}">{{ $typeLabel }}</span>
                  </td>
                  <td class="px-4 py-3 align-top text-[#4A5565]">{{ ucfirst(str_replace('-', ' ', $enquiry['source_page'])) }}</td>
                  <td class="px-4 py-3 align-top">
                    <div class="font-medium text-[#101828]">{{ $enquiry['product_name'] ?: 'Not shared' }}</div>
                    <div class="mt-1 text-[12px] text-[#4A5565]">{{ $enquiry['product_category'] ?: 'Not shared' }}</div>
                  </td>
                  <td class="px-4 py-3 align-top text-[12px] text-[#4A5565]">{{ $enquiry['created_at'] }}</td>
                  <td class="px-4 py-3 align-top">
                    <div class="flex justify-end gap-2">
                      <button type="button" onclick="openEnquiryModal(@js($viewPayload))" class="inline-flex h-8 items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 text-[11.5px] font-medium text-slate-600 transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-600">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg>
                        View
                      </button>
                      <button type="button" onclick="openEditEnquiryModal(@js($editPayload))" class="inline-flex h-8 items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 text-[11.5px] font-medium text-slate-600 transition hover:border-amber-200 hover:bg-amber-50 hover:text-amber-600">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4 4 0 01-1.897 1.13L6 18l.8-2.685a4 4 0 011.13-1.897l8.932-8.931z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Edit
                      </button>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      </div>

      <div id="emptyState" class="{{ count($enquiries) > 0 ? 'hidden ' : '' }}mt-12 flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-soft">
          <svg width="28" height="28" fill="none" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="#ef4444" stroke-width="1.5" stroke-linecap="round"/></svg>
        </div>
        <div class="mt-4 text-[15px] font-semibold text-[#101828]">No enquiries yet</div>
        <div class="mt-1 text-[12.5px] text-[#4A5565]">New sell, rental, and ticket enquiries from the contact forms will appear here automatically.</div>
      </div>
    </main>
  </div>
</div>

<div id="enquiryEditModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 modal-overlay">
  <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
      <div>
        <div class="text-[15px] font-semibold text-[#101828]">Edit Enquiry</div>
        <div class="text-[11.5px] text-[#4A5565]">Changes are saved directly to the database.</div>
      </div>
      <button type="button" onclick="closeEditEnquiryModal()" class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      </button>
    </div>
    <form id="enquiryEditForm" method="POST" action="#" class="grid gap-4 p-6 md:grid-cols-2">
      @csrf
      @method('PUT')
      <input type="hidden" name="type" value="{{ request('type') }}">
      <input type="hidden" name="source" value="{{ request('source') }}">
      <div>
        <label for="editFirstName" class="text-[11px] font-medium uppercase tracking-wide text-slate-400">First Name</label>
        <input id="editFirstName" name="first_name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand" required maxlength="100">
      </div>
      <div>
        <label for="editLastName" class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Last Name</label>
        <input id="editLastName" name="last_name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand" required maxlength="100">
      </div>
      <div>
        <label for="editEmail" class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Email</label>
        <input id="editEmail" name="email" type="email" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand" required maxlength="255">
      </div>
      <div>
        <label for="editCompany" class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Company</label>
        <input id="editCompany" name="company_name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand" maxlength="255">
      </div>
      <div>
        <label for="editSource" class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Source</label>
        <input id="editSource" name="source_page" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand" required maxlength="50">
      </div>
      <div>
        <label for="editType" class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Type</label>
        <select id="editType" name="enquiry_type" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-brand" required>
          <option value="sell">Sell Enquiry</option>
          <option value="product">Product Enquiry</option>
          <option value="retail">Retail Enquiry</option>
          <option value="franchise">Franchise Enquiry</option>
          <option value="reseller">Reseller Enquiry</option>
          <option value="demo">Demo Enquiry</option>
          <option value="rent">Rental Enquiry</option>
          <option value="ticket">Ticket Enquiry</option>
        </select>
      </div>
      <div class="md:col-span-2">
        <label for="editMessage" class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Original Query</label>
        <textarea id="editMessage" rows="5" class="mt-1 w-full rounded-2xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm leading-6 text-[#4A5565] outline-none" readonly></textarea>
      </div>
      <div class="md:col-span-2">
        <label for="editFeedbackRemark" class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Response / Solution</label>
        <textarea id="editFeedbackRemark" name="feedback_remark" rows="4" class="mt-1 w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm leading-6 outline-none focus:border-brand" maxlength="2000" placeholder="Add the response or solution given for this query"></textarea>
      </div>
      <div class="flex justify-end gap-2 md:col-span-2">
        <button type="button" onclick="closeEditEnquiryModal()" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-medium text-[#4A5565] transition hover:bg-slate-50">Cancel</button>
        <button type="submit" class="rounded-xl bg-brand px-4 py-2.5 text-[13px] font-semibold text-white transition hover:bg-red-500">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<div id="enquiryViewModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 modal-overlay">
  <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
      <div>
        <div class="text-[15px] font-semibold text-[#101828]">Enquiry Details</div>
        <div class="text-[11.5px] text-[#4A5565]">Read the full message and metadata from the contact form.</div>
      </div>
      <button type="button" onclick="closeEnquiryModal()" class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50">
        <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      </button>
    </div>
    <div class="grid gap-4 p-6 md:grid-cols-2">
      <div>
        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Name</div>
        <div id="modalName" class="mt-1 text-[14px] font-semibold text-[#101828]">-</div>
      </div>
      <div>
        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Email</div>
        <div id="modalEmail" class="mt-1 text-[14px] font-semibold text-[#101828]">-</div>
      </div>
      <div>
        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Company</div>
        <div id="modalCompany" class="mt-1 text-[13px] text-[#4A5565]">-</div>
      </div>
      <div>
        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Type</div>
        <div id="modalType" class="mt-1 text-[13px] text-[#4A5565]">-</div>
      </div>
      <div>
        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Section</div>
        <div id="modalProductCategory" class="mt-1 text-[13px] text-[#4A5565]">-</div>
      </div>
      <div>
        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Product Name</div>
        <div id="modalProductName" class="mt-1 text-[13px] text-[#4A5565]">-</div>
      </div>
      <div>
        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Source</div>
        <div id="modalSource" class="mt-1 text-[13px] text-[#4A5565]">-</div>
      </div>
      <div>
        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Received</div>
        <div id="modalCreatedAt" class="mt-1 text-[13px] text-[#4A5565]">-</div>
      </div>
      <div class="md:col-span-2">
        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Message</div>
        <div id="modalMessage" class="mt-1 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-[13px] leading-6 text-[#4A5565]">-</div>
      </div>
      <div class="md:col-span-2">
        <div class="text-[11px] font-medium uppercase tracking-wide text-slate-400">Response / Solution</div>
        <div id="modalFeedbackRemark" class="mt-1 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-[13px] leading-6 text-[#4A5565]">-</div>
      </div>
      <div class="md:col-span-2">
        <a id="downloadEnquiryPdf" href="{{ route('enquiries.index', ['export' => 'pdf']) }}" class="inline-flex rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-semibold text-[#364153] hover:bg-slate-50">Download Enquiry PDF</a>
      </div>
    </div>
  </div>
</div>

<script>
  function filterEnquiries() {
    const search = (document.getElementById('enquirySearch').value || '').trim().toLowerCase();
    const type = document.getElementById('typeFilter').value;
    const source = document.getElementById('sourceFilter').value.toLowerCase();
    document.querySelectorAll('[data-enquiries-export]').forEach((link) => {
      const url = new URL(link.href);
      for (const [key, value] of Object.entries({ q: search, type, source })) {
        if (value) {
          url.searchParams.set(key, value);
        } else {
          url.searchParams.delete(key);
        }
      }
      link.href = url.href;
    });
    const rows = document.querySelectorAll('#enquiriesTableBody > tr');
    const mobileCards = document.querySelectorAll('#enquiriesMobileList > div');
    let visibleCount = 0;

    const applyMatch = (item) => {
      const haystack = [
        item.dataset.name || '',
        item.dataset.email || '',
        item.dataset.company || '',
        item.dataset.source || ''
      ].join(' ');
      const matchesSearch = !search || haystack.includes(search);
      const matchesType = !type || item.dataset.type === type;
      const matchesSource = !source || item.dataset.source === source;
      const shouldShow = matchesSearch && matchesType && matchesSource;

      item.classList.toggle('hidden', !shouldShow);
      return shouldShow;
    };

    rows.forEach((row) => {
      if (applyMatch(row)) visibleCount++;
    });

    mobileCards.forEach((card) => {
      applyMatch(card);
    });

    document.getElementById('emptyState').classList.toggle('hidden', visibleCount > 0);
  }

  function applyUrlFilters() {
    const params = new URLSearchParams(window.location.search);
    const type = params.get('type');
    const source = params.get('source');
    const allowedTypes = ['product', 'retail', 'franchise', 'reseller', 'demo', 'sell', 'rent', 'ticket'];

    if (type && allowedTypes.includes(type)) {
      document.getElementById('typeFilter').value = type;
    }

    if (source) {
      document.getElementById('sourceFilter').value = source.toLowerCase();
    }

    filterEnquiries();
  }

  function openEnquiryModal(enquiry) {
    const download = document.getElementById('downloadEnquiryPdf');
    const url = new URL(download.href);
    url.searchParams.set('enquiry', enquiry.id);
    download.href = url.href;
    document.getElementById('modalName').textContent = enquiry.name || '-';
    document.getElementById('modalEmail').textContent = enquiry.email || '-';
    document.getElementById('modalCompany').textContent = enquiry.company_name || '-';
    document.getElementById('modalType').textContent = enquiry.type || '-';
    document.getElementById('modalProductCategory').textContent = enquiry.product_category || '-';
    document.getElementById('modalProductName').textContent = enquiry.product_name || '-';
    document.getElementById('modalSource').textContent = enquiry.source_page || '-';
    document.getElementById('modalCreatedAt').textContent = enquiry.created_at || '-';
    document.getElementById('modalMessage').textContent = enquiry.message || '-';
    document.getElementById('modalFeedbackRemark').textContent = enquiry.feedback_remark || 'No response added yet.';
    document.getElementById('enquiryViewModal').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  }

  function closeEnquiryModal() {
    document.getElementById('enquiryViewModal').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }

  function openEditEnquiryModal(enquiry) {
    document.getElementById('enquiryEditForm').action = enquiry.action;
    document.getElementById('editFirstName').value = enquiry.first_name || '';
    document.getElementById('editLastName').value = enquiry.last_name || '';
    document.getElementById('editEmail').value = enquiry.email || '';
    document.getElementById('editCompany').value = enquiry.company_name || '';
    document.getElementById('editSource').value = enquiry.source_page || '';
    document.getElementById('editType').value = enquiry.enquiry_type || 'sell';
    document.getElementById('editMessage').value = enquiry.message || '';
    document.getElementById('editFeedbackRemark').value = enquiry.feedback_remark || '';
    document.getElementById('enquiryEditModal').classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
  }

  function closeEditEnquiryModal() {
    document.getElementById('enquiryEditModal').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
  }

  document.getElementById('enquiryViewModal').addEventListener('click', (event) => {
    if (event.target.id === 'enquiryViewModal') {
      closeEnquiryModal();
    }
  });

  document.getElementById('enquiryEditModal').addEventListener('click', (event) => {
    if (event.target.id === 'enquiryEditModal') {
      closeEditEnquiryModal();
    }
  });

  const exportMenu = document.getElementById('enquiriesExportMenu');
  document.addEventListener('click', (event) => {
    if (!exportMenu.contains(event.target) || event.target.closest('[data-enquiries-export]')) {
      exportMenu.open = false;
    }
  });
  exportMenu.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && exportMenu.open) {
      exportMenu.open = false;
      exportMenu.querySelector('summary').focus();
    }
  });
  applyUrlFilters();
</script>
@endsection
