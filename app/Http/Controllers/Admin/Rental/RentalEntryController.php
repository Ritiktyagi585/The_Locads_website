<?php

namespace App\Http\Controllers\Admin\Rental;

use App\Http\Controllers\Controller;
use App\Models\RentalEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentalEntryController extends Controller
{
    public function index(): View
    {
        return view('admin.legacy.outreach.index', [
            'rental' => true,
            'entries' => RentalEntry::query()->orderByDesc('date')->orderByDesc('id')->paginate(25),
        ]);
    }

    public function create(): View
    {
        return view('admin.legacy.outreach.form', ['rental' => true, 'editing' => null]);
    }

    public function edit(RentalEntry $entry): View
    {
        return view('admin.legacy.outreach.form', ['rental' => true, 'editing' => $entry]);
    }

    public function store(Request $request): RedirectResponse
    {
        RentalEntry::create($this->validatedEntry($request));

        return redirect()->route('rental-model.index')->with('outreach_status', 'Rental entry added.');
    }

    public function update(Request $request, RentalEntry $entry): RedirectResponse
    {
        $entry->update($this->validatedEntry($request));

        return redirect()->route('rental-model.index')->with('outreach_status', 'Rental entry updated.');
    }

    public function destroy(RentalEntry $entry): RedirectResponse
    {
        $entry->delete();

        return redirect()->route('rental-model.index')->with('outreach_status', 'Rental entry deleted.');
    }

    private function validatedEntry(Request $request): array
    {
        return $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:1000-01-01', 'before_or_equal:9999-12-31'],
            'name' => ['required', 'string', 'max:255'],
            'shop_name' => ['nullable', 'string', 'max:255'],
            'number' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:500'],
            'product' => ['nullable', 'string', 'max:255'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:2147483647'],
            'status' => ['nullable', 'in:Active,Inactive'],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'rent' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
        ]);
    }
}
