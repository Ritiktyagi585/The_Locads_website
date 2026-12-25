<details class="admin-lead-menu" @if (request()->routeIs('rentals.*')) open @endif>
    <summary class="flex cursor-pointer items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ request()->routeIs('rentals.*') ? $adminSidebarActive : $adminSidebarInactive }}">
        <svg width="17" height="17" class="shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="M3 5h18v16H3zM3 10h18M8 2v6m8-6v6"/></svg>
        <span>Rental</span>
        <svg class="admin-lead-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </summary>
    @foreach (['dashboard' => 'Rental Dashboard', 'orders' => 'Rental Orders', 'calendar' => 'Rentals Calendar', 'overdue' => 'Overdue Rentals'] as $page => $label)
        @php
            $standalone = in_array($page, ['dashboard', 'calendar'], true);
            $active = $standalone ? request()->routeIs('rentals.'.$page)
                : request()->route('section') === $page && request()->routeIs('rentals.section');
            $active = $active || ($page === 'orders' && request()->routeIs('rentals.create', 'rentals.edit'));
        @endphp
        <a href="{{ $standalone ? route('rentals.'.$page) : route('rentals.section', $page) }}" @if($active) aria-current="page" @endif
            class="admin-lead-child rounded-lg text-[13.5px] {{ $active ? 'bg-red-50 font-semibold text-red-700' : $adminSidebarInactive }}">{{ $label }}</a>
    @endforeach
</details>
