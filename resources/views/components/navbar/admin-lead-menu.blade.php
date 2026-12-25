@php
    $leadMenuActive = request()->routeIs('sales.*');
    $leadMenuItems = [
        ['route' => 'sales.dashboard', 'label' => 'Lead Dashboard', 'active' => request()->routeIs('sales.dashboard')],
        ['route' => 'sales.index', 'label' => 'All Leads', 'active' => request()->routeIs('sales.index', 'sales.create', 'sales.edit', 'sales.preview')],
    ];
@endphp
<details class="admin-lead-menu" @if ($leadMenuActive) open @endif>
    <summary class="flex cursor-pointer items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ $leadMenuActive ? $adminSidebarActive : $adminSidebarInactive }}">
        <svg class="h-[17px] w-[17px] shrink-0" width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="2"/>
            <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span>Lead Management</span>
        <svg class="admin-lead-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </summary>
    @foreach ($leadMenuItems as $item)
        <a href="{{ route($item['route']) }}" @if ($item['active']) aria-current="page" @endif
            class="admin-lead-child rounded-lg text-[13.5px] {{ $item['active'] ? 'bg-red-50 font-semibold text-red-700' : $adminSidebarInactive }}">
            {{ $item['label'] }}
        </a>
    @endforeach
</details>
