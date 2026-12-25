@php
    $inventoryMenuActive = request()->routeIs('inventory.*', 'products.create', 'products.edit');
@endphp
<details class="admin-lead-menu" @if ($inventoryMenuActive) open @endif>
    <summary class="flex cursor-pointer items-center gap-3 rounded-lg px-3.5 py-2.5 text-[13.5px] font-medium {{ $inventoryMenuActive ? $adminSidebarActive : $adminSidebarInactive }}">
        <svg width="17" height="17" class="shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 9 5v10l-9 5-9-5V7l9-5Zm-9 5 9 5 9-5m-9 5v10"/></svg>
        <span>Inventory</span>
        <svg class="admin-lead-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m6 9 6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </summary>
    @foreach (['dashboard' => 'Inventory Dashboard', 'screens' => 'All Screens'] as $page => $label)
        @php $active = request()->routeIs('inventory.'.$page) || ($page === 'screens' && request()->routeIs('inventory.show')); @endphp
        <a href="{{ route('inventory.'.$page) }}" @if($active) aria-current="page" @endif
            class="admin-lead-child rounded-lg text-[13.5px] {{ $active ? 'bg-red-50 font-semibold text-red-700' : $adminSidebarInactive }}">{{ $label }}</a>
    @endforeach
    @php $productsActive = request()->routeIs('products.create', 'products.edit'); @endphp
    <a href="{{ route('products.create') }}" @if($productsActive) aria-current="page" @endif
        class="admin-lead-child rounded-lg text-[13.5px] {{ $productsActive ? 'bg-red-50 font-semibold text-red-700' : $adminSidebarInactive }}">Products</a>
</details>
