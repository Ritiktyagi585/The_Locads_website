<details class="admin-lead-menu" @if (request()->routeIs('outreach-dashboard.*')) open @endif>
    <summary class="flex cursor-pointer items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ request()->routeIs('outreach-dashboard.*') ? $adminSidebarActive : $adminSidebarInactive }}">
        <svg width="17" height="17" class="shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
        <span>Outreach</span>
        <svg class="admin-lead-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </summary>
    @foreach (['overview' => 'Outreach Dashboard', 'screens' => 'Screens'] as $section => $label)
        @php
            $active = $section === 'overview'
                ? request()->routeIs('outreach-dashboard.index')
                : (request()->route('section') ?? request()->route('kind')) === $section;
        @endphp
        <a href="{{ $section === 'overview' ? route('outreach-dashboard.index') : route('outreach-dashboard.section', $section) }}" @if($active) aria-current="page" @endif
            class="admin-lead-child rounded-lg text-[13.5px] {{ $active ? 'bg-red-50 font-semibold text-red-700' : $adminSidebarInactive }}">{{ $label }}</a>
    @endforeach
</details>
