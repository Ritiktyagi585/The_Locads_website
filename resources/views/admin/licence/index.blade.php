<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  @include('components.seo.seo-meta', [
      'title' => 'Licence Leads | The Locads CRM',
      'description' => 'Internal The Locads licence enquiry management page.',
      'keywords' => 'licence leads, software licence enquiries, The Locads CRM',
      'robots' => 'noindex,nofollow'
  ])
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: { brand: { DEFAULT: '#f24848', soft: '#fef2f2' } },
          boxShadow: { soft: '0 1px 4px rgba(15, 23, 42, 0.06)' },
          fontFamily: { sans: ['Inter', 'sans-serif'] }
        }
      }
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  @php
    $sidebarActiveClass = 'bg-brand text-white transition hover:bg-red-500';
    $sidebarInactiveClass = 'text-[#4A5565] transition hover:bg-slate-50 hover:text-[#101828]';
  @endphp
  <style>
    .modal-overlay { backdrop-filter: blur(4px); }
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
</head>
<body class="bg-[#F9FAFB] font-sans text-[#364153]">
<div class="flex h-screen overflow-hidden bg-[#F9FAFB]">
  <aside class="hidden w-[234px] shrink-0 flex-col overflow-y-auto border-r border-slate-200 bg-white md:flex">
    <div class="border-b border-slate-100 px-4 pb-4 pt-5">
      <div class="admin-logo flex h-[66px] items-center justify-center" style="transform:none!important;transition:none!important;animation:none!important;">
        <img src="{{ asset('icons/thelocadslogo3.jpg') }}" alt="TheLocads Logo" class="pointer-events-none h-full w-full max-w-[173px] object-contain" style="transform:none!important;transition:none!important;animation:none!important;margin-top:0!important;top:auto!important;bottom:auto!important;">
      </div>
    </div>

    <nav class="mt-2 flex flex-1 flex-col gap-0.5 px-2.5 py-2.5">
      <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ $sidebarInactiveClass }}">
        <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/></svg>
        Dashboard
      </a>
      <a href="{{ route('enquiries.index') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ $sidebarInactiveClass }}">
        <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        Enquiry
      </a>
      <a href="{{ route('enquiries.index', ['type' => 'ticket']) }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ $sidebarInactiveClass }}">
        <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        Ticket Enquiry
      </a>
      <a href="{{ route('licence.index') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ $sidebarActiveClass }}">
        <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        Licence
      </a>
      <a href="{{ route('products.create') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ $sidebarInactiveClass }}">
        <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"><path d="M20 7l-8-4-8 4m16 0v10l-8 4m-8-4V7m16 3l-8 4M4 10l8 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Products
      </a>
      <a href="{{ route('products.rentals') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ $sidebarInactiveClass }}">
        <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"><path d="M3 7h18M3 12h18M3 17h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="7" cy="7" r="2" fill="currentColor"/><circle cx="7" cy="17" r="2" fill="currentColor"/></svg>
        Rental Products
      </a>
      <div class="mx-1 mt-2 h-px bg-slate-100"></div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium text-red-500 transition hover:bg-red-50 hover:text-red-600">
          <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          Logout
        </button>
      </form>
    </nav>
  </aside>

  <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
    <header class="flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">
      <div class="flex flex-1 items-center pr-4 max-w-[820px]">
        <div class="relative w-full">
          <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          <input id="licenceSearch" oninput="filterLicenceRows()" class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-[#4A5565] outline-none transition focus:border-brand focus:bg-white" placeholder="Search licence leads, email, phone, location or product..."/>
        </div>
      </div>
      <div class="flex items-center gap-2">
        <span class="hidden text-sm font-medium text-gray-700 sm:inline">{{ auth()->user()->name }}</span>
        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-brand text-[12px] font-semibold text-white">
          {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </div>
      </div>
    </header>
    @include('components.navbar.admin-mobile-navbar')

    <main class="flex-1 overflow-y-auto bg-[#F9FAFB] p-4 sm:p-6">
      <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
          <h1 class="text-[21px] font-medium tracking-[-0.02em] text-[#101828]">Licence</h1>
          <p class="mt-1 text-[12.5px] text-[#4A5565]">Software and licence form submissions from the website.</p>
        </div>
        <a href="{{ route('licence.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand px-4 py-2.5 text-[13.5px] font-semibold text-white shadow-sm transition hover:bg-red-500">
          <svg width="15" height="15" fill="none" viewBox="0 0 24 24"><path d="M21 12a9 9 0 10-2.64 6.36" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M21 3v6h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Refresh Data
        </a>
      </div>

      <div class="mb-5 grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-soft">
          <div class="text-[12px] font-semibold uppercase tracking-[0.08em] text-slate-400">Total Leads</div>
          <div class="mt-1 text-[24px] font-semibold text-[#101828]">{{ count($licenceEnquiries) }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-soft">
          <div class="text-[12px] font-semibold uppercase tracking-[0.08em] text-slate-400">Cloud CMS</div>
          <div class="mt-1 text-[24px] font-semibold text-[#155DFC]">{{ count(array_filter($licenceEnquiries, fn ($item) => $item['product_name'] === 'Cloud CMS License (Annual)')) }}</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-soft">
          <div class="text-[12px] font-semibold uppercase tracking-[0.08em] text-slate-400">Pen Drive</div>
          <div class="mt-1 text-[24px] font-semibold text-brand">{{ count(array_filter($licenceEnquiries, fn ($item) => $item['product_name'] === 'Pen Drive Software Licence')) }}</div>
        </div>
      </div>

      <div class="space-y-4">
        <div id="licenceMobileList" class="grid gap-3 md:hidden">
          @foreach ($licenceEnquiries as $item)
            @php
              $editPayload = [
                'action' => route('licence.update', $item['id']),
                'first_name' => $item['first_name'],
                'last_name' => $item['last_name'],
                'email' => $item['email'],
                'mobile' => $item['mobile'],
                'company_name' => $item['location'] === 'Not shared' ? '' : $item['location'],
                'product_name' => $item['product_name'],
                'message' => $item['message'],
                'feedback_remark' => $item['feedback_remark'] ?? '',
              ];
            @endphp
            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-soft" data-search="{{ strtolower($item['name'] . ' ' . $item['mobile'] . ' ' . $item['email'] . ' ' . $item['location'] . ' ' . $item['product_name']) }}">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="text-[14px] font-semibold leading-5 text-[#101828] break-words">{{ $item['name'] }}</div>
                  <div class="mt-1 text-[12px] leading-5 text-[#4A5565] break-words">{{ $item['location'] }}</div>
                </div>
                <span class="shrink-0 rounded-full bg-[#DBEAFE] px-3 py-1 text-[10.5px] font-semibold text-[#155DFC]">{{ $item['product_name'] }}</span>
              </div>

              <div class="mt-4 space-y-3 text-[12.5px] text-[#4A5565]">
                <div>
                  <div class="text-[10.5px] font-semibold uppercase tracking-wide text-slate-400">Phone</div>
                  <div class="mt-1 break-words">{{ $item['mobile'] ?: 'Not shared' }}</div>
                </div>
                <div>
                  <div class="text-[10.5px] font-semibold uppercase tracking-wide text-slate-400">Email</div>
                  <div class="mt-1 break-all">{{ $item['email'] }}</div>
                </div>
                <div>
                  <div class="text-[10.5px] font-semibold uppercase tracking-wide text-slate-400">Date</div>
                  <div class="mt-1 break-words">{{ $item['created_at'] }}</div>
                </div>
              </div>

              <div class="mt-4 flex gap-2">
                <button type="button" class="inline-flex h-9 flex-1 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-3 text-[11.5px] font-semibold text-[#101828] transition hover:border-brand hover:text-brand" onclick='openLicenceModal(@json($item))'>View</button>
                <button type="button" class="inline-flex h-9 flex-1 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-[11.5px] font-semibold text-[#4A5565] transition hover:border-amber-200 hover:bg-amber-50 hover:text-amber-600" onclick='openEditLicenceModal(@json($editPayload))'>Edit</button>
              </div>
            </div>
          @endforeach
        </div>

      <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-soft hidden md:block">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200 text-left">
            <thead class="bg-slate-50 text-[12px] font-semibold uppercase tracking-[0.08em] text-slate-500">
              <tr>
                <th class="px-4 py-3">Customer</th>
                <th class="px-4 py-3">Phone</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Location</th>
                <th class="px-4 py-3">Product</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3 text-right">Action</th>
              </tr>
            </thead>
            <tbody id="licenceTableBody" class="divide-y divide-slate-100 text-[13px]">
              @foreach ($licenceEnquiries as $item)
                @php
                  $editPayload = [
                    'action' => route('licence.update', $item['id']),
                    'first_name' => $item['first_name'],
                    'last_name' => $item['last_name'],
                    'email' => $item['email'],
                    'mobile' => $item['mobile'],
                    'company_name' => $item['location'] === 'Not shared' ? '' : $item['location'],
                    'product_name' => $item['product_name'],
                    'message' => $item['message'],
                    'feedback_remark' => $item['feedback_remark'] ?? '',
                  ];
                @endphp
                <tr class="transition hover:bg-slate-50" data-search="{{ strtolower($item['name'] . ' ' . $item['mobile'] . ' ' . $item['email'] . ' ' . $item['location'] . ' ' . $item['product_name']) }}">
                  <td class="px-4 py-3 align-top font-semibold text-[#101828]">{{ $item['name'] }}</td>
                  <td class="px-4 py-3 align-top text-[#4A5565]">{{ $item['mobile'] ?: 'Not shared' }}</td>
                  <td class="px-4 py-3 align-top text-[#4A5565]">{{ $item['email'] }}</td>
                  <td class="px-4 py-3 align-top text-[#4A5565]">{{ $item['location'] }}</td>
                  <td class="px-4 py-3 align-top">
                    <span class="rounded-full bg-[#DBEAFE] px-3 py-1 text-[12px] font-semibold text-[#155DFC]">{{ $item['product_name'] }}</span>
                  </td>
                  <td class="px-4 py-3 align-top text-[12px] text-[#4A5565]">{{ $item['created_at'] }}</td>
                  <td class="px-4 py-3 align-top text-right">
                    <div class="flex justify-end gap-2">
                      <button type="button" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-1.5 text-[12px] font-semibold text-[#101828] transition hover:border-brand hover:text-brand" onclick='openLicenceModal(@json($item))'>View</button>
                      <button type="button" class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-[12px] font-semibold text-[#4A5565] transition hover:border-amber-200 hover:bg-amber-50 hover:text-amber-600" onclick='openEditLicenceModal(@json($editPayload))'>Edit</button>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      </div>

      <div id="emptyState" class="{{ count($licenceEnquiries) > 0 ? 'hidden ' : '' }}mt-12 flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-soft text-brand">
          <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </div>
        <div class="mt-4 text-[15px] font-semibold text-[#101828]">No licence leads yet</div>
        <div class="mt-1 text-[12.5px] text-[#4A5565]">Software and licence form submissions will appear here automatically.</div>
      </div>
    </main>
  </div>
</div>

<div id="licenceEditModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 modal-overlay">
  <div class="max-h-[92vh] w-full max-w-2xl overflow-y-auto rounded-2xl bg-white shadow-2xl">
    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
      <div>
        <h2 class="text-[18px] font-semibold text-[#101828]">Edit Licence Lead</h2>
        <p class="text-[12.5px] text-[#4A5565]">Update customer and product details directly in the database.</p>
      </div>
      <button type="button" onclick="closeEditLicenceModal()" class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm text-[#4A5565] transition hover:bg-slate-50">Close</button>
    </div>
    <form id="licenceEditForm" method="POST" action="#" class="grid gap-4 p-6 sm:grid-cols-2">
      @csrf
      @method('PUT')
      <div>
        <label for="editLicenceFirstName" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">First Name</label>
        <input id="editLicenceFirstName" name="first_name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand" required maxlength="100">
      </div>
      <div>
        <label for="editLicenceLastName" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Last Name</label>
        <input id="editLicenceLastName" name="last_name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand" required maxlength="100">
      </div>
      <div>
        <label for="editLicenceEmail" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Email</label>
        <input id="editLicenceEmail" name="email" type="email" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand" required maxlength="255">
      </div>
      <div>
        <label for="editLicenceMobile" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Phone</label>
        <input id="editLicenceMobile" name="mobile" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand" maxlength="30">
      </div>
      <div>
        <label for="editLicenceCompany" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Location</label>
        <input id="editLicenceCompany" name="company_name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand" maxlength="255">
      </div>
      <div>
        <label for="editLicenceProduct" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Product</label>
        <input id="editLicenceProduct" name="product_name" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none focus:border-brand" maxlength="255">
      </div>
      <div class="sm:col-span-2">
        <label for="editLicenceMessage" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Message</label>
        <textarea id="editLicenceMessage" name="message" rows="5" class="mt-1 w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm leading-6 outline-none focus:border-brand" maxlength="5000"></textarea>
      </div>
      <div class="sm:col-span-2">
        <label for="editLicenceFeedbackRemark" class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Response / Solution</label>
        <textarea id="editLicenceFeedbackRemark" name="feedback_remark" rows="4" class="mt-1 w-full rounded-2xl border border-slate-200 px-3 py-2.5 text-sm leading-6 outline-none focus:border-brand" maxlength="2000" placeholder="Add the response or solution given for this licence lead"></textarea>
      </div>
      <div class="flex justify-end gap-2 sm:col-span-2">
        <button type="button" onclick="closeEditLicenceModal()" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-medium text-[#4A5565] transition hover:bg-slate-50">Cancel</button>
        <button type="submit" class="rounded-xl bg-brand px-4 py-2.5 text-[13px] font-semibold text-white transition hover:bg-red-500">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<div id="licenceViewModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 modal-overlay">
  <div class="w-full max-w-2xl overflow-hidden rounded-2xl bg-white shadow-2xl">
    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
      <div>
        <h2 class="text-[18px] font-semibold text-[#101828]">Licence Lead Details</h2>
        <p class="text-[12.5px] text-[#4A5565]">Full customer and product information.</p>
      </div>
      <button type="button" onclick="closeLicenceModal()" class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm text-[#4A5565] transition hover:bg-slate-50">Close</button>
    </div>
    <div class="grid gap-4 p-6 sm:grid-cols-2">
      <div><div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Customer</div><div id="modalName" class="mt-1 font-semibold text-[#101828]"></div></div>
      <div><div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Phone</div><div id="modalMobile" class="mt-1 text-[#4A5565]"></div></div>
      <div><div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Email</div><div id="modalEmail" class="mt-1 text-[#4A5565]"></div></div>
      <div><div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Location</div><div id="modalLocation" class="mt-1 text-[#4A5565]"></div></div>
      <div><div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Product</div><div id="modalProduct" class="mt-1 text-[#4A5565]"></div></div>
      <div><div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Received</div><div id="modalCreatedAt" class="mt-1 text-[#4A5565]"></div></div>
      <div class="sm:col-span-2"><div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Message</div><div id="modalMessage" class="mt-1 whitespace-pre-line rounded-xl bg-slate-50 p-3 text-[#4A5565]"></div></div>
      <div class="sm:col-span-2"><div class="text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-400">Response / Solution</div><div id="modalFeedbackRemark" class="mt-1 whitespace-pre-line rounded-xl bg-slate-50 p-3 text-[#4A5565]"></div></div>
    </div>
  </div>
</div>

<script>
  function filterLicenceRows() {
    const search = (document.getElementById('licenceSearch').value || '').trim().toLowerCase();
    const tableRows = document.querySelectorAll('#licenceTableBody > tr');
    const mobileCards = document.querySelectorAll('#licenceMobileList > div');
    let visibleCount = 0;

    const applyMatch = (item) => {
      const visible = (item.dataset.search || '').includes(search);
      item.classList.toggle('hidden', !visible);
      return visible;
    };

    tableRows.forEach((row) => {
      if (applyMatch(row)) visibleCount += 1;
    });

    mobileCards.forEach((card) => {
      applyMatch(card);
    });

    document.getElementById('emptyState').classList.toggle('hidden', visibleCount > 0);
  }

  function openLicenceModal(item) {
    document.getElementById('modalName').textContent = item.name || '-';
    document.getElementById('modalMobile').textContent = item.mobile || '-';
    document.getElementById('modalEmail').textContent = item.email || '-';
    document.getElementById('modalLocation').textContent = item.location || '-';
    document.getElementById('modalProduct').textContent = item.product_name || '-';
    document.getElementById('modalCreatedAt').textContent = item.created_at || '-';
    document.getElementById('modalMessage').textContent = item.message || '-';
    document.getElementById('modalFeedbackRemark').textContent = item.feedback_remark || '-';
    document.getElementById('licenceViewModal').classList.remove('hidden');
  }

  function openEditLicenceModal(item) {
    document.getElementById('licenceEditForm').action = item.action || '#';
    document.getElementById('editLicenceFirstName').value = item.first_name || '';
    document.getElementById('editLicenceLastName').value = item.last_name || '';
    document.getElementById('editLicenceEmail').value = item.email || '';
    document.getElementById('editLicenceMobile').value = item.mobile || '';
    document.getElementById('editLicenceCompany').value = item.company_name || '';
    document.getElementById('editLicenceProduct').value = item.product_name || '';
    document.getElementById('editLicenceMessage').value = item.message || '';
    document.getElementById('editLicenceFeedbackRemark').value = item.feedback_remark || '';
    document.getElementById('licenceEditModal').classList.remove('hidden');
  }

  function closeLicenceModal() {
    document.getElementById('licenceViewModal').classList.add('hidden');
  }

  function closeEditLicenceModal() {
    document.getElementById('licenceEditModal').classList.add('hidden');
  }

  document.getElementById('licenceViewModal').addEventListener('click', (event) => {
    if (event.target.id === 'licenceViewModal') {
      closeLicenceModal();
    }
  });

  document.getElementById('licenceEditModal').addEventListener('click', (event) => {
    if (event.target.id === 'licenceEditModal') {
      closeEditLicenceModal();
    }
  });
</script>
</body>
</html>
