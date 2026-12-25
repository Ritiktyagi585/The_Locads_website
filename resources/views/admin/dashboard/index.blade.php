@extends('layouts.admin')

@section('seo')
  @include('components.seo.seo-meta', [
      'title' => 'Dashboard | The Locads CRM',
      'description' => 'Internal The Locads dashboard for products, enquiries, analytics, and CRM operations.',
      'keywords' => 'The Locads dashboard, CRM dashboard, admin panel',
      'robots' => 'noindex,nofollow'
  ])
@endsection

  @php
    $dashboardUser = auth()->user();
    $dashboardDisplayName = trim((string) ($dashboardUser->name ?? ''));
    if ($dashboardDisplayName === '') {
        $dashboardDisplayName = (string) ($dashboardUser->email ?? 'User');
    }
    $dashboardInitialParts = preg_split('/\s+/', trim($dashboardDisplayName)) ?: [];
    $dashboardInitials = collect($dashboardInitialParts)
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
    if ($dashboardInitials === '') {
        $dashboardInitials = strtoupper(substr($dashboardDisplayName, 0, 2));
    }
    $sidebarActiveClass = 'bg-brand text-white shadow-brand transition hover:bg-red-500';
    $sidebarInactiveClass = 'text-[#4A5565] transition hover:bg-slate-50 hover:text-[#101828]';
    $licenseSlug = (string) request()->route('productSlug', '');
    $isLicenceSidebarActive = request()->routeIs('licence.index', 'products.index-g', 'products.show', 'products.show-b')
        || (request()->routeIs('products.detail') && str_contains(strtolower($licenseSlug), 'licen'));
    $quickNavigationCards = [
        ['title' => 'Dashboard', 'description' => 'Return to the main admin dashboard overview and analytics.', 'cta' => 'Go to Dashboard', 'url' => route('dashboard'), 'tone' => 'slate'],
        ['title' => 'Home Page', 'description' => 'Open the public landing page and main website entry point.', 'cta' => 'Go to Home', 'url' => route('home'), 'tone' => 'brand'],
        ['title' => 'About Page', 'description' => 'Review company background, mission, and business overview.', 'cta' => 'Go to About', 'url' => route('about'), 'tone' => 'sky'],
        ['title' => 'Services Page', 'description' => 'View all services, packages and support plans.', 'cta' => 'Go to Services', 'url' => route('services'), 'tone' => 'amber'],
        ['title' => 'Industries Page', 'description' => 'Explore use-cases and industry-specific signage solutions.', 'cta' => 'Go to Industries', 'url' => route('industries'), 'tone' => 'green'],
        ['title' => 'Franchise Page', 'description' => 'Check the franchise program, business models, and partner flow.', 'cta' => 'Go to Franchise', 'url' => route('signage'), 'tone' => 'violet'],
        ['title' => 'FAQ Page', 'description' => 'Open frequently asked questions for products, services, and pricing.', 'cta' => 'Go to FAQ', 'url' => route('faq'), 'tone' => 'slate'],
        ['title' => 'Contact Page', 'description' => 'Open the main contact page for support and sales enquiries.', 'cta' => 'Go to Contact', 'url' => route('contact'), 'tone' => 'brand'],
        ['title' => 'Book Demo Page', 'description' => 'Open the alternate contact page used for demo bookings.', 'cta' => 'Go to Demo', 'url' => route('contact.alt'), 'tone' => 'sky'],
        ['title' => 'Product Page', 'description' => 'Browse and manage your full product catalogue.', 'cta' => 'Go to Products', 'url' => route('products.index'), 'tone' => 'brand'],
        ['title' => 'Software Platform', 'description' => 'Open the software platform overview and feature-led product page.', 'cta' => 'Go to Platform', 'url' => route('products.index-b'), 'tone' => 'sky'],
        ['title' => 'Indoor Displays', 'description' => 'Open the indoor display listing and related product details.', 'cta' => 'Go to Indoor', 'url' => route('products.index-d'), 'tone' => 'amber'],
        ['title' => 'Outdoor Displays', 'description' => 'Open outdoor and window display product listings.', 'cta' => 'Go to Outdoor', 'url' => route('products.index-e'), 'tone' => 'sky'],
        ['title' => 'Media Players', 'description' => 'Open the media player product section and related items.', 'cta' => 'Go to Players', 'url' => route('products.index-f'), 'tone' => 'violet'],
        ['title' => 'Software Licenses', 'description' => 'Open the software and licensing product page.', 'cta' => 'Go to Licenses', 'url' => route('products.index-g'), 'tone' => 'slate'],
        ['title' => 'Cloud CMS Detail', 'description' => 'Review the cloud CMS license details and CTA section.', 'cta' => 'Go to CMS', 'url' => route('products.show'), 'tone' => 'brand'],
        ['title' => 'USB License Detail', 'description' => 'Review the pen drive software license detail page.', 'cta' => 'Go to USB License', 'url' => route('products.show-b'), 'tone' => 'green'],
        ['title' => 'Blog Listing', 'description' => 'Open the latest articles and public insights feed.', 'cta' => 'Go to Blog', 'url' => route('blog.index'), 'tone' => 'amber'],
        ['title' => 'Blog Detail', 'description' => 'Open the featured blog detail article page.', 'cta' => 'Go to Article', 'url' => route('blog.show', 'retail-digital-signage-guide'), 'tone' => 'sky'],
        ['title' => 'Enquiries Page', 'description' => 'Manage sell, rent, and ticket enquiries from one place.', 'cta' => 'Go to Enquiries', 'url' => route('enquiries.index'), 'tone' => 'brand'],
        ['title' => 'Rental Queries', 'description' => 'Open rental enquiries directly with the rent filter applied.', 'cta' => 'Go to Rentals', 'url' => route('enquiries.index', ['type' => 'rent']), 'tone' => 'green'],
        ['title' => 'Create Product', 'description' => 'Add, edit, and manage products and rental inventory.', 'cta' => 'Go to Create', 'url' => route('products.create'), 'tone' => 'violet'],
    ];
    $dashboardSearchPages = [
      ['label' => 'Dashboard', 'url' => route('dashboard')],
      ['label' => 'Home', 'url' => route('home')],
      ['label' => 'About', 'url' => route('about')],
      ['label' => 'Services', 'url' => route('services')],
      ['label' => 'Enquiries', 'url' => route('enquiries.index')],
      ['label' => 'Rental Queries', 'url' => route('enquiries.index', ['type' => 'rent'])],
      ['label' => 'Rental Enquiry', 'url' => route('enquiries.index', ['type' => 'rent'])],
      ['label' => 'Rent Enquiry', 'url' => route('enquiries.index', ['type' => 'rent'])],
      ['label' => 'Sell Enquiry', 'url' => route('enquiries.index', ['type' => 'sell'])],
      ['label' => 'Ticket Enquiry', 'url' => route('enquiries.index', ['type' => 'ticket'])],
      ['label' => 'Create Product', 'url' => route('products.create')],
      ['label' => 'Software Platform', 'url' => route('products.index-b')],
      ['label' => 'Industries', 'url' => route('industries')],
      ['label' => 'Franchise', 'url' => route('signage')],
      ['label' => 'Contact', 'url' => route('contact')],
      ['label' => 'All Products', 'url' => route('products.index-c')],
      ['label' => 'Indoor Displays', 'url' => route('products.index-d')],
      ['label' => 'Outdoor Displays', 'url' => route('products.index-e')],
      ['label' => 'Media Players', 'url' => route('products.index-f')],
      ['label' => 'Software Licenses', 'url' => route('products.index-g')],
      ['label' => 'Cloud CMS License', 'url' => route('products.show')],
      ['label' => 'Pen Drive Software Licence', 'url' => route('products.show-b')],
      ['label' => 'Blog Listing', 'url' => route('blog.index')],
      ['label' => 'Blog Detail', 'url' => route('blog.show', 'retail-digital-signage-guide')],
      ['label' => 'FAQ', 'url' => route('faq')],
      ['label' => 'Book Demo', 'url' => route('contact.alt')],
    ];
  @endphp
@section('content')
  <div class="flex h-full overflow-hidden bg-[#F9FAFB]">
<div class="flex min-h-0 min-w-0 flex-1 flex-col">
<main class="flex-1 overflow-y-auto bg-[#F9FAFB] p-4 sm:p-6">
        @if (session('success'))
          <div class="mb-4 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
          </div>
        @endif

        @if (session('error'))
          <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
          </div>
        @endif

        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
          <div>
            <h1 class="text-[21px] font-medium tracking-[-0.02em] text-[#101828]">Dashboard</h1>
            <p class="mt-1 text-[12.5px] font-normal text-[#4A5565]">Welcome back - here's what's happening today.</p>
          </div>
          <button type="button" onclick="window.location.reload()" class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 text-[13px] font-semibold text-[#4A5565] transition hover:bg-slate-50 hover:text-[#101828]">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6v5h-5M4 18v-5h5M18.5 10A7 7 0 006.1 7.1L4 11m2 3a7 7 0 0011.9 2.9L20 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Refresh
          </button>
        </div>

        <div class="mb-4 grid grid-cols-1 gap-3.5 xl:grid-cols-3">
          <a href="{{ route('enquiries.index', ['type' => 'sell']) }}" class="block rounded-2xl border border-slate-200 bg-white p-[22px] shadow-soft transition hover:border-brand-border hover:shadow-md">
            <div class="mb-3.5 flex items-start justify-between">
              <div class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-brand-soft">
                <svg width="19" height="19" fill="none" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/></svg>
              </div>
              <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2.5 py-1 text-[11.5px] font-semibold text-green-600">
                <svg width="10" height="10" viewBox="0 0 16 16" fill="none"><path d="M3.333 11.333L11.333 3.333M11.333 3.333H5.333M11.333 3.333V9.333" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                {{ $sellPercentage ?? 0 }}%
              </span>
            </div>
            <div class="text-[27px] font-semibold leading-none tracking-[-0.02em] text-[#101828]">{{ $sellCount ?? 0 }}</div>
            <div class="mt-1.5 text-[12.5px] font-medium text-[#364153]">Sell Enquiry</div>
            <div class="mt-0.5 text-[11.5px] text-[#4A5565]">Total selling enquiries</div>
          </a>

          <a href="{{ route('enquiries.index', ['type' => 'rent']) }}" class="block rounded-2xl border border-slate-200 bg-white p-[22px] shadow-soft transition hover:border-brand-border hover:shadow-md">
            <div class="mb-3.5 flex items-start justify-between">
              <div class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-green-50">
                <svg width="19" height="19" fill="none" viewBox="0 0 24 24"><path d="M3 7h18M3 12h18M3 17h18" stroke="#22C55E" stroke-width="2" stroke-linecap="round"/><circle cx="7" cy="7" r="2" fill="#22C55E"/><circle cx="7" cy="12" r="2" fill="#22C55E"/><circle cx="7" cy="17" r="2" fill="#22C55E"/></svg>
              </div>
              <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2.5 py-1 text-[11.5px] font-semibold text-green-600">
                <svg width="10" height="10" viewBox="0 0 16 16" fill="none"><path d="M3.333 11.333L11.333 3.333M11.333 3.333H5.333M11.333 3.333V9.333" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                {{ $rentPercentage ?? 0 }}%
              </span>
            </div>
            <div class="text-[27px] font-semibold leading-none tracking-[-0.02em] text-[#101828]">{{ $rentCount ?? 0 }}</div>
            <div class="mt-1.5 text-[12.5px] font-medium text-[#364153]">Rental Enquiry</div>
            <div class="mt-0.5 text-[11.5px] text-[#4A5565]">Total rental enquiries</div>
          </a>

          <a href="{{ route('enquiries.index', ['type' => 'ticket']) }}" class="block rounded-2xl border border-slate-200 bg-white p-[22px] shadow-soft transition hover:border-brand-border hover:shadow-md">
            <div class="mb-3.5 flex items-start justify-between">
              <div class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-amber-50">
                <svg width="19" height="19" fill="none" viewBox="0 0 24 24"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" stroke="#F59E0B" stroke-width="2" stroke-linecap="round"/></svg>
              </div>
              <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-[11.5px] font-semibold text-amber-700">
                <svg width="10" height="10" viewBox="0 0 16 16" fill="none"><path d="M3.333 11.333L11.333 3.333M11.333 3.333H5.333M11.333 3.333V9.333" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                {{ $ticketPercentage ?? 0 }}%
              </span>
            </div>
            <div class="text-[27px] font-semibold leading-none tracking-[-0.02em] text-[#101828]">{{ $ticketCount ?? 0 }}</div>
            <div class="mt-1.5 text-[12.5px] font-medium text-[#364153]">Tickets</div>
            <div class="mt-0.5 text-[11.5px] text-[#4A5565]">Post-sale enquiries</div>
          </a>
        </div>

        <div class="mb-4 grid grid-cols-1 gap-3.5 xl:grid-cols-2">
          <div class="rounded-2xl border border-slate-200 bg-white p-[22px] shadow-soft">
            <div class="mb-[18px] flex items-start justify-between">
              <div>
                <div class="text-sm font-medium text-[#101828]">Enquiry Overview</div>
                <div class="mt-0.5 text-[11.5px] text-[#4A5565]">Sell vs Rental distribution</div>
              </div>
              <a href="{{ route('enquiries.index') }}" class="text-xs font-semibold text-brand no-underline">View All -></a>
            </div>

            <div class="mb-5 flex justify-center">
              <div class="relative h-[162px] w-[162px]">
                <canvas id="enquiryDonut"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                  <div class="text-[23px] font-bold tracking-[-0.02em] text-[#101828]">{{ $chartTotal ?? 0 }}</div>
                  <div class="mt-0.5 text-[10.5px] font-medium text-[#4A5565]">Total</div>
                </div>
              </div>
            </div>

            <div class="flex flex-col gap-[9px]">
              <a href="{{ route('enquiries.index', ['type' => 'sell']) }}" class="flex items-center justify-between rounded-[9px] border border-slate-100 bg-slate-50 px-3 py-2.5 transition hover:border-brand-border hover:bg-white">
                <div class="flex items-center gap-[9px]">
                  <span class="inline-block h-2 w-2 shrink-0 rounded-full bg-brand"></span>
                  <span class="text-[13px] font-medium text-[#364153]">Sell Enquiry</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-[13.5px] font-bold text-[#101828]">{{ $sellCount ?? 0 }}</span>
                  <span class="rounded-md bg-brand-soft px-2 py-0.5 text-[10.5px] font-semibold text-brand">{{ $sellPercentage ?? 0 }}%</span>
                </div>
              </a>
              <a href="{{ route('enquiries.index', ['type' => 'rent']) }}" class="flex items-center justify-between rounded-[9px] border border-slate-100 bg-slate-50 px-3 py-2.5 transition hover:border-brand-border hover:bg-white">
                <div class="flex items-center gap-[9px]">
                  <span class="inline-block h-2 w-2 shrink-0 rounded-full bg-sky-400"></span>
                  <span class="text-[13px] font-medium text-[#364153]">Rental Enquiry</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-[13.5px] font-bold text-[#101828]">{{ $rentCount ?? 0 }}</span>
                  <span class="rounded-md bg-green-50 px-2 py-0.5 text-[10.5px] font-semibold text-green-600">{{ $rentPercentage ?? 0 }}%</span>
                </div>
              </a>
            </div>
          </div>

          <div class="rounded-2xl border border-slate-200 bg-white p-[22px] shadow-soft">
            <div class="mb-[18px] flex items-start justify-between">
              <div>
                <div class="text-sm font-medium text-[#101828]">Ticket Enquiry Overview</div>
                <div class="mt-0.5 text-[11.5px] text-[#4A5565]">Ticket vs other enquiry distribution</div>
              </div>
              <a href="{{ route('enquiries.index') }}" class="text-xs font-semibold text-brand no-underline">Manage -></a>
            </div>

            <div class="mb-5 flex justify-center">
              <div class="relative h-[162px] w-[162px]">
                <canvas id="ticketDonut"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                  <div class="text-[23px] font-bold tracking-[-0.02em] text-[#101828]">{{ $ticketCount ?? 0 }}</div>
                  <div class="mt-0.5 text-[10.5px] font-medium text-[#4A5565]">Tickets</div>
                </div>
              </div>
            </div>

            <div class="flex flex-col gap-[9px]">
              <a href="{{ route('enquiries.index', ['type' => 'ticket']) }}" class="flex items-center justify-between rounded-[9px] border border-slate-100 bg-slate-50 px-3 py-2.5 transition hover:border-brand-border hover:bg-white">
                <div class="flex items-center gap-3">
                  <span class="inline-block h-2 w-2 shrink-0 rounded-full bg-amber-400"></span>
                  <span class="text-[13px] font-medium text-[#364153]">Ticket Enquiry</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-[13.5px] font-bold text-[#101828]">{{ $ticketCount ?? 0 }}</span>
                  <span class="rounded-md bg-amber-50 px-2 py-0.5 text-[10.5px] font-semibold text-amber-700">{{ $ticketPercentage ?? 0 }}%</span>
                </div>
              </a>
              <div class="flex items-center justify-between rounded-[9px] border border-slate-100 bg-slate-50 px-3 py-2.5">
                <div class="flex items-center gap-[9px]">
                  <span class="inline-block h-2 w-2 shrink-0 rounded-full bg-slate-300"></span>
                  <span class="text-[13px] font-medium text-[#364153]">Other Enquiries</span>
                </div>
                <div class="flex items-center gap-2">
                  <span class="text-[13.5px] font-bold text-[#101828]">{{ max(($allEnquiryTotal ?? 0) - ($ticketCount ?? 0), 0) }}</span>
                  <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[10.5px] font-semibold text-slate-600">{{ max(100 - ($ticketPercentage ?? 0), 0) }}%</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-[22px] shadow-soft">
          <div class="mb-4 flex items-center gap-[11px]">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] border border-brand-border bg-brand-soft">
              <svg width="17" height="17" fill="none" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <div>
              <div class="text-sm font-medium text-[#101828]">Quick Navigation</div>
              <div class="mt-0.5 text-[11.5px] text-[#4A5565]">Jump to key pages instantly</div>
            </div>
          </div>

          <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-3">
            <div class="flex flex-col gap-2.5 rounded-xl border border-slate-200 bg-white p-[18px] transition hover:border-brand-border hover:shadow-softlg">
              <div class="flex items-start gap-3">
                <div class="flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-[9px] bg-sky-50">
                  <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M3 10.5L12 3l9 7.5V21a1 1 0 01-1 1h-5.5v-7h-5v7H4a1 1 0 01-1-1V10.5z" stroke="#0EA5E9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <div class="flex-1">
                  <div class="mb-1 text-[13px] font-medium text-[#101828]">Home Page</div>
                  <div class="text-[11.5px] leading-6 text-[#4A5565]">Open the public landing page and website home screen.</div>
                </div>
              </div>
              <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-brand no-underline">
                Go to Home
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
            </div>

            <div class="flex flex-col gap-2.5 rounded-xl border border-slate-200 bg-white p-[18px] transition hover:border-brand-border hover:shadow-softlg">
              <div class="flex items-start gap-3">
                <div class="flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-[9px] bg-brand-soft">
                  <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0v10l-8 4m-8-4V7m16 3l-8 4M4 10l8 4" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </div>
                <div class="flex-1">
                  <div class="mb-1 text-[13px] font-medium text-[#101828]">Product Page</div>
                  <div class="text-[11.5px] leading-6 text-[#4A5565]">Browse and manage your full product catalogue.</div>
                </div>
              </div>
              <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-brand no-underline">
                Go to Products
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
            </div>

            <div class="flex flex-col gap-2.5 rounded-xl border border-slate-200 bg-white p-[18px] transition hover:border-brand-border hover:shadow-softlg">
              <div class="flex items-start gap-3">
                <div class="flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-[9px] bg-amber-50">
                  <svg width="16" height="16" fill="none" viewBox="0 0 24 24"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke="#F59E0B" stroke-width="2"/><circle cx="12" cy="12" r="3" stroke="#F59E0B" stroke-width="2"/></svg>
                </div>
                <div class="flex-1">
                  <div class="mb-1 text-[13px] font-medium text-[#101828]">Services Page</div>
                  <div class="text-[11.5px] leading-6 text-[#4A5565]">View all services, packages and support plans.</div>
                </div>
              </div>
              <a href="{{ route('services') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-brand no-underline">
                Go to Services
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </a>
            </div>

          </div>
        </div>
      </main>
    </div>
  </div>

  <div id="password-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
    <div class="w-full max-w-md rounded-2xl bg-white shadow-2xl">
      <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
        <div>
          <div class="text-[15px] font-semibold text-[#101828]">Update Password</div>
          <div class="text-[11.5px] text-[#4A5565]">Keep your dashboard access secure.</div>
        </div>
        <button type="button" id="close-password-modal" class="flex h-8 w-8 items-center justify-center rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-50">
          <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>
      </div>
      <form method="POST" action="{{ route('update.password') }}" class="p-6">
        @csrf
        <div class="space-y-4">
          <div>
            <label class="mb-1.5 block text-[12px] font-medium text-[#364153]">Current Password</label>
            <input type="password" name="old_password" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-[#101828] outline-none transition focus:border-brand focus:bg-white" required>
          </div>
          <div>
            <label class="mb-1.5 block text-[12px] font-medium text-[#364153]">New Password</label>
            <input type="password" name="new_password" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-[#101828] outline-none transition focus:border-brand focus:bg-white" required>
          </div>
          <div>
            <label class="mb-1.5 block text-[12px] font-medium text-[#364153]">Confirm New Password</label>
            <input type="password" name="new_password_confirmation" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-[#101828] outline-none transition focus:border-brand focus:bg-white" required>
          </div>
        </div>
        <div class="mt-6 flex items-center justify-end gap-3">
          <button type="button" id="cancel-password-modal" class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-[13px] font-medium text-[#4A5565] transition hover:bg-slate-50">Cancel</button>
          <button type="submit" class="rounded-xl bg-brand px-5 py-2.5 text-[13px] font-semibold text-white transition hover:bg-red-500">Update Password</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    (() => {
      const pageSearchInput = document.getElementById('dashboard-page-search');
      const pageSearchButton = document.getElementById('dashboard-page-search-button');
      const pageMap = @json($dashboardSearchPages);

      if (!pageSearchInput || !pageSearchButton || !Array.isArray(pageMap)) return;

      const normalize = (value) => value.trim().toLowerCase();

      const goToMatchedPage = () => {
        const inputValue = normalize(pageSearchInput.value);
        if (!inputValue) return;

        const exactMatch = pageMap.find((page) => normalize(page.label) === inputValue);
        const partialMatch = pageMap.find((page) => normalize(page.label).includes(inputValue));
        const targetPage = exactMatch || partialMatch;

        if (targetPage?.url) {
          window.location.href = targetPage.url;
          return;
        }

        pageSearchInput.classList.add('border-red-300', 'bg-red-50', 'text-red-600');
        window.setTimeout(() => {
          pageSearchInput.classList.remove('border-red-300', 'bg-red-50', 'text-red-600');
        }, 1200);
      };

      pageSearchButton.addEventListener('click', goToMatchedPage);
      pageSearchInput.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
          event.preventDefault();
          goToMatchedPage();
        }
      });
    })();

    (() => {
      const userMenuButton = document.getElementById('dashboard-user-menu-button');
      const userMenu = document.getElementById('dashboard-user-menu');
      const passwordModal = document.getElementById('password-modal');
      const openPasswordModalButton = document.getElementById('open-password-modal');
      const closePasswordModalButton = document.getElementById('close-password-modal');
      const cancelPasswordModalButton = document.getElementById('cancel-password-modal');

      if (!userMenuButton || !userMenu) return;

      const hideUserMenu = () => {
        userMenu.classList.add('hidden');
        userMenuButton.setAttribute('aria-expanded', 'false');
      };

      const showUserMenu = () => {
        userMenu.classList.remove('hidden');
        userMenuButton.setAttribute('aria-expanded', 'true');
      };

      userMenuButton.addEventListener('click', () => {
        if (userMenu.classList.contains('hidden')) {
          showUserMenu();
        } else {
          hideUserMenu();
        }
      });

      document.addEventListener('click', (event) => {
        if (!userMenu.contains(event.target) && !userMenuButton.contains(event.target)) {
          hideUserMenu();
        }
      });

      const openPasswordModal = () => {
        if (!passwordModal) return;
        passwordModal.classList.remove('hidden');
        hideUserMenu();
        document.body.classList.add('overflow-hidden');
      };

      const closePasswordModal = () => {
        if (!passwordModal) return;
        passwordModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
      };

      openPasswordModalButton?.addEventListener('click', openPasswordModal);
      closePasswordModalButton?.addEventListener('click', closePasswordModal);
      cancelPasswordModalButton?.addEventListener('click', closePasswordModal);

      passwordModal?.addEventListener('click', (event) => {
        if (event.target === passwordModal) {
          closePasswordModal();
        }
      });
    })();

    window.addEventListener('load', function () {
      const enquiryCanvas = document.getElementById('enquiryDonut');
      const ticketCanvas = document.getElementById('ticketDonut');

      if (enquiryCanvas) {
        new Chart(enquiryCanvas.getContext('2d'), {
          type: 'doughnut',
          data: {
            labels: ['Sell Enquiry', 'Rental Enquiry'],
            datasets: [{
              data: [{{ $sellCount ?? 0 }}, {{ $rentCount ?? 0 }}],
              backgroundColor: ['#f24848', '#7dd3fc'],
              borderWidth: 0,
              hoverOffset: 5
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '72%',
            plugins: {
              legend: { display: false },
              tooltip: {
                bodyFont: { family: 'Inter', size: 12 },
                titleFont: { family: 'Inter', size: 12 },
                callbacks: {
                  label: c => {
                    const total = {{ $chartTotal ?? 0 }};
                    const percentage = total > 0 ? Math.round((c.parsed / total) * 100) : 0;
                    return ` ${c.label}: ${c.parsed} (${percentage}%)`;
                  }
                }
              }
            }
          }
        });
      }

      if (ticketCanvas) {
        new Chart(ticketCanvas.getContext('2d'), {
          type: 'doughnut',
          data: {
            labels: ['Ticket Enquiry', 'Other Enquiries'],
            datasets: [{
              data: [{{ $ticketCount ?? 0 }}, {{ max(($allEnquiryTotal ?? 0) - ($ticketCount ?? 0), 0) }}],
              backgroundColor: ['#f59e0b', '#cbd5e1'],
              borderWidth: 0,
              hoverOffset: 5
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '72%',
            plugins: {
              legend: { display: false },
              tooltip: {
                bodyFont: { family: 'Inter', size: 12 },
                titleFont: { family: 'Inter', size: 12 },
                callbacks: {
                  label: c => {
                    const total = {{ $allEnquiryTotal ?? 0 }};
                    const percentage = total > 0 ? Math.round((c.parsed / total) * 100) : 0;
                    return ` ${c.label}: ${c.parsed} (${percentage}%)`;
                  }
                }
              }
            }
          }
        });
      }
    });
  </script>
@endsection
