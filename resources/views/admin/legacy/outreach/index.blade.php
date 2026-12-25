@extends('layouts.admin')

@section('seo')
    <title>{{ !empty($rental) ? 'Rental Model' : 'Outreach' }} | TheLocAds CRM</title>
    <meta name="robots" content="noindex, nofollow">
@endsection

@section('content')
    @php
        $rental = $rental ?? false;
        $module = $rental ? 'rental-model' : 'outreach';
        $columns = $rental ? ['date' => 'Date'] : [];
        $columns += [
            'name' => 'Name',
            'shop_name' => 'Shop Name',
            'number' => 'Number',
            'address' => 'Address',
            'product' => 'Product',
            'quantity' => 'Quantity',
            'status' => 'Status',
        ];
        $columns += $rental
            ? ['remarks' => 'Remarks', 'rent' => 'Rent']
            : ['follow_up' => 'Follow Up', 'follow_up_status' => 'Follow-up Status'];
    @endphp
    <main class="h-full overflow-y-auto p-4 sm:p-6">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-[21px] font-medium text-[#101828]">{{ $rental ? 'Rental Model' : 'Outreach' }}</h1>
            <a href="{{ route($module . '.create') }}" class="rounded-xl bg-brand px-4 py-2.5 text-sm font-semibold text-white">Add Entry</a>
        </div>

        @if (session('outreach_status'))
            <p role="status" class="mb-4 text-sm font-semibold text-green-700">{{ session('outreach_status') }}</p>
        @endif

        <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
            <table class="w-full border-collapse text-left text-sm" style="min-width: 960px">
                <thead class="uppercase" style="white-space: nowrap">
                    <tr class="bg-slate-50">
                        @unless ($rental)
                            <th scope="col" class="border border-slate-200 px-3 py-2">S.NO</th>
                        @endunless
                        @foreach ($columns as $label)
                            <th scope="col" class="border border-slate-200 px-3 py-2">{{ $label }}</th>
                        @endforeach
                        <th scope="col" class="border border-slate-200 px-3 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($entries as $entry)
                        <tr>
                            @unless ($rental)
                                <td class="border border-slate-200 px-3 py-2">{{ $entries->firstItem() + $loop->index }}</td>
                            @endunless
                            @foreach ($columns as $field => $label)
                                <td class="border border-slate-200 px-3 py-2">
                                    {{ $entry->{$field} ?? '—' }}
                                </td>
                            @endforeach
                            <td class="border border-slate-200 px-3 py-2">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route($module . '.edit', $entry) }}" aria-label="Edit" title="Edit" class="inline-flex items-center justify-center rounded-lg border border-slate-200 px-3 py-2 text-[#155DFC] hover:bg-slate-50">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="m16 4 4 4M4 20l4-.8L20 7.2a2.8 2.8 0 0 0-4-4L4.8 15.2 4 20Z"/>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route($module . '.destroy', $entry) }}" onsubmit="return confirm('Delete this entry?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Delete" title="Delete" class="inline-flex items-center justify-center rounded-lg border border-red-200 px-3 py-2 text-red-700 hover:bg-red-50">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 6h18M9 6V3h6v3m4 0-1 14H6L5 6m5 4v6m4-6v6"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($columns) + ($rental ? 1 : 2) }}" class="px-4 py-6 text-center text-slate-500">{{ $rental ? 'No rental entries yet.' : 'No outreach entries yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($entries->hasPages())
            <div class="mt-4">{{ $entries->links() }}</div>
        @endif

    </main>
@endsection
