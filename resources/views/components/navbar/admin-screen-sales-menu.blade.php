<details class="admin-lead-menu" @if (request()->routeIs('screen-sales.*')) open @endif>
    <summary class="flex cursor-pointer items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ request()->routeIs('screen-sales.*') ? $adminSidebarActive : $adminSidebarInactive }}">
        <svg width="17" height="17" class="shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h3l3 13h11l3-9H6m3 13h.01m9 0h.01"/></svg>
        <span>Sales</span>
        <svg class="admin-lead-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </summary>
    @foreach (['dashboard' => 'Sales Dashboard', 'index' => 'All Sales', 'payments' => 'Payments'] as $page => $label)
        @php $active = request()->routeIs('screen-sales.'.$page); @endphp
        <a href="{{ route('screen-sales.'.$page) }}" @if($active) aria-current="page" @endif
            class="admin-lead-child rounded-lg text-[13.5px] {{ $active ? 'bg-red-50 font-semibold text-red-700' : $adminSidebarInactive }}">{{ $label }}</a>
    @endforeach
</details>
