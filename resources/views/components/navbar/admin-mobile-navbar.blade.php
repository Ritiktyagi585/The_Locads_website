@php
    $licenseSlug = (string) request()->route('productSlug', '');
    $isLicenceActive = request()->routeIs('licence.index', 'products.index-g', 'products.show', 'products.show-b')
        || (request()->routeIs('products.detail') && str_contains(strtolower($licenseSlug), 'licen'));

    $mobileSidebarItems = [
        ['label' => 'Dashboard', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
        ['label' => 'Enquiry', 'url' => route('enquiries.index'), 'active' => request()->routeIs('enquiries.index') && request('type') !== 'ticket'],
        ['label' => 'Ticket Enquiry', 'url' => route('enquiries.index', ['type' => 'ticket']), 'active' => request()->routeIs('enquiries.index') && request('type') === 'ticket'],
        ['label' => 'Licence', 'url' => route('licence.index'), 'active' => $isLicenceActive],
        ['label' => 'Products', 'url' => route('products.create'), 'active' => request()->routeIs('products.create')],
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
