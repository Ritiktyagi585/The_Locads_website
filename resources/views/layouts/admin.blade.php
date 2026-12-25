<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  @yield('seo')

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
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

  <style>
    .admin-lead-menu > summary { list-style: none; }
    .admin-lead-menu > summary::-webkit-details-marker { display: none; }
    .admin-lead-chevron { margin-left: auto; flex-shrink: 0; }
    .admin-lead-menu[open] .admin-lead-chevron { transform: rotate(180deg); }
    .admin-lead-child { display: block; margin-top: 3px; padding: 8px 12px 8px 43px; }
  </style>
  @yield('styles')
</head>
<body class="@yield('bodyClass', 'bg-[#F9FAFB] font-sans text-[#364153]')">
  <div class="flex h-screen overflow-hidden bg-[#F9FAFB]">
    @php
      $adminSidebarActive = 'bg-brand text-white shadow-brand transition hover:bg-red-500';
      $adminSidebarInactive = 'text-[#4A5565] transition hover:bg-slate-50 hover:text-[#101828]';
      $isEnquiryPage = request()->routeIs('enquiries.index');
      $isTicketPage = $isEnquiryPage && request('type') === 'ticket';
      $licenseSlug = (string) request()->route('productSlug', '');
      $isLicencePage = request()->routeIs('licence.index', 'products.index-g', 'products.show', 'products.show-b')
          || (request()->routeIs('products.detail') && str_contains(strtolower($licenseSlug), 'licen'));
    @endphp
    
    <aside class="hidden w-[234px] shrink-0 flex-col overflow-y-auto border-r border-slate-200 bg-white md:flex">
      <div class="border-b border-slate-100 px-4 pb-4 pt-5">
        <div class="admin-logo flex h-[66px] items-center justify-center">
          <img src="{{ asset('icons/thelocadslogo3.webp') }}" alt="TheLocads Logo" class="pointer-events-none h-full w-full max-w-[173px] object-contain" loading="eager" decoding="async">
        </div>
      </div>
    
      <nav class="mt-2 flex flex-1 flex-col gap-0.5 px-2.5 py-2.5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ request()->routeIs('dashboard') ? $adminSidebarActive : $adminSidebarInactive }}">
          <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="14" y="3" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="3" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/><rect x="14" y="14" width="7" height="7" rx="1.5" stroke="currentColor" stroke-width="2"/></svg>
          Dashboard
        </a>
    
        <a href="{{ route('enquiries.index') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ $isEnquiryPage && ! $isTicketPage ? $adminSidebarActive : $adminSidebarInactive }}">
          <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          Enquiry
        </a>

        @include('components.navbar.admin-inventory-menu')
        @include('components.navbar.admin-lead-menu')
        @include('components.navbar.admin-screen-sales-menu')
        @include('components.navbar.admin-rental-dashboard-menu')
        @include('components.navbar.admin-outreach-dashboard-menu')
    
        <a href="{{ route('enquiries.index', ['type' => 'ticket']) }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ $isTicketPage ? $adminSidebarActive : $adminSidebarInactive }}">
          <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"><path d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          Ticket Enquiry
        </a>
    
        <a href="{{ route('licence.index') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ $isLicencePage ? $adminSidebarActive : $adminSidebarInactive }}">
          <svg class="h-[17px] w-[17px] shrink-0" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          Licence
        </a>
    
        <a href="{{ route('products.rentals') }}" class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ request()->routeIs('products.rentals') ? $adminSidebarActive : $adminSidebarInactive }}">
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
      @php
        $adminUser = auth()->user();
        $adminDisplayName = trim((string) ($adminUser->name ?? '')) ?: (string) ($adminUser->email ?? 'User');
        $adminNameParts = preg_split('/\s+/', $adminDisplayName) ?: [];
        $adminInitials = collect($adminNameParts)->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('');
        $adminInitials = $adminInitials ?: strtoupper(substr($adminDisplayName, 0, 2));
      
        $isDashboardHeader = request()->routeIs('dashboard');
        $searchId = 'adminSearch';
        $searchHandler = '';
        $searchPlaceholder = 'Search...';
        $isLeadHeader = request()->routeIs('sales.*');
        $isInventoryHeader = request()->routeIs('inventory.*');
        $isScreenSalesHeader = request()->routeIs('screen-sales.*');
        $isOutreachHeader = request()->routeIs('outreach-dashboard.*');
        $isRentalDashboardHeader = request()->routeIs('rentals.*');
        $headerSearchRoute = match (true) {
            $isLeadHeader => 'sales.index',
            $isInventoryHeader => 'inventory.screens',
            request()->routeIs('screen-sales.payments') => 'screen-sales.payments',
            $isScreenSalesHeader => 'screen-sales.index',
            $isOutreachHeader => request()->route('section') ? 'outreach-dashboard.section' : 'outreach-dashboard.index',
            $isRentalDashboardHeader => 'rentals.section',
            default => null,
        };
      
        if ($isDashboardHeader) {
            $searchId = 'dashboard-page-search';
            $searchPlaceholder = 'Search pages and jump instantly...';
        } elseif ($isLeadHeader) {
            $searchId = 'lead-header-search';
            $searchPlaceholder = 'Search leads by name, phone, company, campaign...';
        } elseif ($isInventoryHeader) {
            $searchId = 'inventory-header-search';
            $searchPlaceholder = request()->routeIs('inventory.create')
                ? 'Search product, SKU, invoice, supplier...'
                : 'Search screen ID, serial number, customer, campaign...';
        } elseif ($isScreenSalesHeader) {
            $searchId = 'screen-sales-header-search';
            $searchPlaceholder = request()->routeIs('screen-sales.payments')
                ? 'Search by receipt no., invoice no., order no., customer...'
                : 'Search by order no., customer, product...';
        } elseif ($isRentalDashboardHeader) {
            $searchId = 'rental-header-search';
            $searchPlaceholder = 'Search by rental no., customer, product, IMEI/serial no...';
        } elseif ($isOutreachHeader) {
            $searchId = 'outreach-header-search';
            $searchPlaceholder = request()->route('section') === 'screens'
                ? 'Search by Screen ID, Location, Screen Type...'
                : 'Search screens, campaigns, locations...';
        } elseif (request()->routeIs('enquiries.index')) {
            $searchId = 'enquirySearch';
            $searchHandler = 'filterEnquiries()';
            $searchPlaceholder = 'Search enquiries, email, company or source...';
        } elseif (request()->routeIs('licence.index')) {
            $searchId = 'licenceSearch';
            $searchHandler = 'filterLicenceRows()';
            $searchPlaceholder = 'Search licence leads, email, phone, location or product...';
        } elseif (request()->routeIs('products.rentals')) {
            $searchId = 'productSearch';
            $searchHandler = 'filterProducts()';
            $searchPlaceholder = 'Search rental products, SKU or categories...';
        } elseif (request()->routeIs('products.create', 'products.edit')) {
            $searchId = 'productSearch';
            $searchHandler = 'filterProducts()';
            $searchPlaceholder = 'Search products, SKU or categories...';
        }
      @endphp
      
      <header class="relative z-40 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4 sm:px-6">
        <div class="flex max-w-[820px] flex-1 items-center pr-4">
          <div class="relative w-full">
            <svg class="absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4.35-4.35" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            @if ($headerSearchRoute)<form id="admin-header-query" action="{{ route($headerSearchRoute, match ($headerSearchRoute) { 'outreach-dashboard.section' => request()->route('section'), 'rentals.section' => 'orders', default => [] }) }}" method="GET"></form>@endif
            <input id="{{ $searchId }}" @if ($headerSearchRoute) form="admin-header-query" name="q" aria-label="{{ $searchPlaceholder }}" value="{{ request()->string('q') }}" @endif @if ($searchHandler) oninput="{{ $searchHandler }}" @endif class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-11 {{ $isDashboardHeader ? 'pr-12' : 'pr-4' }} text-sm text-[#4A5565] outline-none transition focus:border-brand focus:bg-white" placeholder="{{ $searchPlaceholder }}">
      
            @if ($isDashboardHeader)
              <button id="dashboard-page-search-button" type="button" class="absolute right-2 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-full bg-brand text-white transition hover:bg-red-500" aria-label="Go to page">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </button>
            @endif
          </div>
        </div>
      
        @if ($isDashboardHeader)
          <div class="relative shrink-0">
            <button id="dashboard-user-menu-button" type="button" class="flex items-center gap-2 rounded-full border border-slate-200 bg-white px-2 py-1.5 transition hover:bg-slate-50" aria-haspopup="true" aria-expanded="false">
              <span class="hidden text-[12.5px] font-semibold text-[#101828] sm:inline">{{ $adminDisplayName }}</span>
              <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand text-[12px] font-semibold text-white">{{ $adminInitials }}</span>
              <svg class="h-3.5 w-3.5 text-slate-500" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 011.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
            </button>
            <div id="dashboard-user-menu" class="hidden absolute right-0 top-full z-50 mt-2 w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-[0_18px_40px_rgba(15,23,42,0.14)]">
              <button type="button" id="open-password-modal" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-[13px] font-medium text-[#364153] transition hover:bg-slate-50">Update Password</button>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-[13px] font-medium text-red-500 transition hover:bg-red-50">Logout</button>
              </form>
            </div>
          </div>
        @else
          <div class="flex shrink-0 items-center gap-2">
            <span class="hidden text-sm font-medium text-gray-700 sm:inline">{{ $adminDisplayName }}</span>
            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-brand text-[12px] font-semibold text-white">{{ $adminInitials }}</div>
          </div>
        @endif
      </header>
      @php
          $licenseSlug = (string) request()->route('productSlug', '');
          $isLicenceActive = request()->routeIs('licence.index', 'products.index-g', 'products.show', 'products.show-b')
              || (request()->routeIs('products.detail') && str_contains(strtolower($licenseSlug), 'licen'));
      
          $mobileSidebarItems = [
              ['label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
              ['label' => 'Enquiry', 'url' => route('enquiries.index'), 'active' => request()->routeIs('enquiries.index') && request('type') !== 'ticket'],
              ['label' => 'Ticket Enquiry', 'url' => route('enquiries.index', ['type' => 'ticket']), 'active' => request()->routeIs('enquiries.index') && request('type') === 'ticket'],
              ['label' => 'Licence', 'url' => route('licence.index'), 'active' => $isLicenceActive],
              ['label' => 'Rental Products', 'url' => route('products.rentals'), 'active' => request()->routeIs('products.rentals')],
          ];
      @endphp
      
      <div class="border-b border-slate-200 bg-white px-4 py-3 md:hidden">
          <button
              type="button"
              data-admin-mobile-sidebar-open
              class="inline-flex h-10 items-center gap-2 rounded-xl border border-slate-200 bg-white px-3.5 text-[13px] font-semibold text-[#364153] transition hover:bg-slate-50 hover:text-[#101828]">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              </svg>
              Menu
          </button>
      </div>
      
      <div data-admin-mobile-sidebar-overlay class="fixed inset-0 z-50 hidden bg-black/40 md:hidden"></div>
      
      <aside
          data-admin-mobile-sidebar
          class="fixed inset-y-0 left-0 z-[60] flex w-[272px] max-w-[85vw] -translate-x-full flex-col border-r border-slate-200 bg-white shadow-[0_20px_60px_rgba(15,23,42,0.18)] transition-transform duration-200 ease-out md:hidden">
          <div class="flex items-center justify-between border-b border-slate-100 px-4 py-4">
              <div class="text-[15px] font-semibold text-[#101828]">Menu</div>
              <button
                  type="button"
                  data-admin-mobile-sidebar-close
                  class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-500 transition hover:bg-slate-50">
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                  </svg>
              </button>
          </div>
      
          <nav class="flex flex-1 flex-col gap-1 overflow-y-auto px-3 py-3">
              @foreach ($mobileSidebarItems as $item)
                  <a
                      href="{{ $item['url'] }}"
                      class="rounded-lg px-3.5 py-3 text-[13.5px] font-medium transition {{ $item['active'] ? 'bg-[#f24848] text-white' : 'text-[#4A5565] hover:bg-slate-50 hover:text-[#101828]' }}">
                      {{ $item['label'] }}
                  </a>
              @endforeach
              @include('components.navbar.admin-lead-menu')
              @include('components.navbar.admin-inventory-menu')
              @include('components.navbar.admin-screen-sales-menu')
              @include('components.navbar.admin-rental-dashboard-menu')
              @include('components.navbar.admin-outreach-dashboard-menu')
      
              <div class="mx-1 my-2 h-px bg-slate-100"></div>
      
              <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button
                      type="submit"
                      class="flex w-full rounded-lg px-3.5 py-3 text-left text-[13.5px] font-medium text-red-500 transition hover:bg-red-50 hover:text-red-600">
                      Logout
                  </button>
              </form>
          </nav>
      </aside>
      
      <script>
          (() => {
              if (window.adminMobileSidebarReady) return;
              window.adminMobileSidebarReady = true;
      
              const sidebar = document.querySelector('[data-admin-mobile-sidebar]');
              const overlay = document.querySelector('[data-admin-mobile-sidebar-overlay]');
              const openButton = document.querySelector('[data-admin-mobile-sidebar-open]');
              const closeButton = document.querySelector('[data-admin-mobile-sidebar-close]');
      
              if (!sidebar || !overlay || !openButton || !closeButton) return;
      
              const openSidebar = () => {
                  sidebar.classList.remove('-translate-x-full');
                  overlay.classList.remove('hidden');
                  document.body.classList.add('overflow-hidden');
              };
      
              const closeSidebar = () => {
                  sidebar.classList.add('-translate-x-full');
                  overlay.classList.add('hidden');
                  document.body.classList.remove('overflow-hidden');
              };
      
              openButton.addEventListener('click', openSidebar);
              closeButton.addEventListener('click', closeSidebar);
              overlay.addEventListener('click', closeSidebar);
      
              sidebar.querySelectorAll('a').forEach((link) => {
                  link.addEventListener('click', closeSidebar);
              });
      
              document.addEventListener('keydown', (event) => {
                  if (event.key === 'Escape') {
                      closeSidebar();
                  }
              });
          })();
      </script>
      <div class="min-h-0 flex-1 overflow-hidden">
        @yield('content')
      </div>
    </div>
  </div>
  @yield('scripts')
</body>
</html>
