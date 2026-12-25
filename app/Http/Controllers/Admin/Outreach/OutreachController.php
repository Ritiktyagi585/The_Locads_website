<?php

namespace App\Http\Controllers\Admin\Outreach;

use App\Http\Controllers\Controller;
use App\Models\OutreachEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OutreachController extends Controller
{
    public function index(): View
    {
        return view('admin.legacy.outreach.index', [
            'entries' => OutreachEntry::query()->orderBy('id')->paginate(25),
        ]);
    }

    public function create(): View
    {
        return view('admin.legacy.outreach.form', ['editing' => null]);
    }

    public function edit(OutreachEntry $entry): View
    {
        return view('admin.legacy.outreach.form', ['editing' => $entry]);
    }

    public function store(Request $request): RedirectResponse
    {
        OutreachEntry::create($this->validatedEntry($request));

        return redirect()->route('outreach.index')->with('outreach_status', 'Outreach entry added.');
    }

    public function update(Request $request, OutreachEntry $entry): RedirectResponse
    {
        $entry->update($this->validatedEntry($request, $entry->status));

        return redirect()->route('outreach.index')->with('outreach_status', 'Outreach entry updated.');
    }

    public function destroy(OutreachEntry $entry): RedirectResponse
    {
        $entry->delete();

        return redirect()->route('outreach.index')->with('outreach_status', 'Outreach entry deleted.');
    }

    private function validatedEntry(Request $request, ?string $existingStatus = null): array
    {
        $statuses = ['Active', 'Inactive'];
        if ($existingStatus !== null) {
            $statuses[] = $existingStatus;
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'shop_name' => ['nullable', 'string', 'max:255'],
            'number' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:500'],
            'product' => ['nullable', 'string', 'max:255'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:2147483647'],
            'status' => ['nullable', 'string', 'max:100', Rule::in($statuses)],
            'follow_up' => ['nullable', 'string', 'max:255'],
            'follow_up_status' => ['nullable', 'string', 'max:100'],
        ]);
    }
}
