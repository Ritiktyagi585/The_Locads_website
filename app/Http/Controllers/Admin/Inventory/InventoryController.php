<?php

namespace App\Http\Controllers\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Models\InventoryMovement;
use App\Models\InventoryScreen;
use App\Models\Product;
use App\Support\ExcelWorkbook;
use App\Support\ExcelRows;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class InventoryController extends Controller
{
    // Dashboard, screen list and filters.
    public function dashboard(Request $request)
    {
        $counts = array_replace(array_fill_keys(array_keys(InventoryScreen::STATUSES), 0), InventoryScreen::query()
            ->select('status')->selectRaw('COUNT(*) as units')->groupBy('status')->pluck('units', 'status')->all());
        $products = InventoryScreen::query()->with('product')->select('product_id', 'status')
            ->selectRaw('COUNT(*) as units')->groupBy('product_id', 'status')->get()->groupBy('product_id')
            ->map(fn ($rows) => ['name' => $rows->first()->product->name, 'counts' => $rows->pluck('units', 'status'), 'total' => $rows->sum('units')])
            ->sortByDesc('total')->take(5);

        return view('admin.inventory.dashboard', [
            'counts' => $counts,
            'total' => array_sum($counts),
            'products' => $products,
            'movements' => $this->movementQuery($request)->limit(5)->get(),
        ]);
    }

    // Show all screens with the selected filters.
    public function screens(Request $request)
    {
        $query = $this->filteredScreens($request);
        return view('admin.inventory.screens', [
            'mode' => 'list',
            'screens' => $query->orderBy('id')->paginate(10)->withQueryString(),
            'products' => Product::withTrashed()->orderBy('name')->get(['id', 'name']),
            'counts' => InventoryScreen::query()->select('status')->selectRaw('COUNT(*) as units')
                ->groupBy('status')->pluck('units', 'status'),
        ]);
    }

    // Build the screen search query from the user's filters.
    private function filteredScreens(Request $request)
    {
        $query = InventoryScreen::query()->with(['product', 'stockLine.receipt']);
        $search = trim($request->string('q')->limit(100, '')->value());
        if ($search !== '') {
            $query->where(function ($match) use ($search) {
                $match->where('serial_number', 'like', '%'.$search.'%')
                    ->orWhere('allocated_to', 'like', '%'.$search.'%')
                    ->orWhere('location', 'like', '%'.$search.'%')
                    ->orWhere('handling', 'like', '%'.$search.'%')
                    ->orWhere('remarks', 'like', '%'.$search.'%')
                    ->orWhereHas('product', fn ($product) => $product->where('name', 'like', '%'.$search.'%')->orWhere('sku', 'like', '%'.$search.'%'))
                    ->orWhereExists(function ($receipt) use ($search) {
                        $receipt->selectRaw('1')->from('inventory_stock_lines')
                            ->join('inventory_stock_receipts', 'inventory_stock_receipts.id', '=', 'inventory_stock_lines.receipt_id')
                            ->whereColumn('inventory_stock_lines.id', 'inventory_screens.stock_line_id')
                            ->where(fn ($field) => $field->where('invoice_number', 'like', '%'.$search.'%')->orWhere('supplier', 'like', '%'.$search.'%'));
                    });
                if (preg_match('/^SCR-0*(\d{1,18})$/i', $search, $id)) {
                    $match->orWhere('id', (int) $id[1]);
                }
            });
        }
        $status = $request->string('status')->value();
        if (array_key_exists($status, InventoryScreen::STATUSES)) {
            $query->where('status', $status);
        }

        $filters = $request->validate([
            'product' => ['nullable', 'integer', 'min:1'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', Rule::when($request->filled('from'), ['after_or_equal:from'])],
        ]);
        if (isset($filters['product'])) {
            $query->where('product_id', $filters['product']);
        }
        if (isset($filters['from'])) {
            $query->where('allocation_date', '>=', $filters['from']);
        }
        if (isset($filters['to'])) {
            $query->where('allocation_date', '<=', $filters['to']);
        }

        return $query;
    }

    // Download the current screen list as an Excel file.
    public function export(Request $request)
    {
        $screens = $this->filteredScreens($request)->orderBy('id')->lazy(200);
        $rows = (static function () use ($screens) {
            foreach ($screens as $screen) {
                $receipt = $screen->stockLine?->receipt;
                yield [$screen->code, $screen->product?->name, $screen->product_size, $screen->unit,
                    $receipt?->supplier, $receipt?->purchase_date?->toDateString(), $receipt?->received_date?->toDateString(),
                    $screen->location, $screen->updated_at?->timezone('Asia/Kolkata')->format('Y-m-d'), $screen->handling,
                    InventoryScreen::STATUSES[$screen->status] ?? $screen->status, $screen->remarks];
            }
        })();

        return ExcelWorkbook::download('inventory-screens-'.now('Asia/Kolkata')->format('Y-m-d'), 'Inventory',
            ['Screen No.', 'Product Name', 'Product Size', 'Unit', 'Supplier', 'Purchase Date', 'Received Date', 'Location', 'Last Updated', 'Handling', 'Status', 'Remarks'], $rows);
    }

    // Add new inventory screens from an exported Excel sheet. Existing screen numbers are skipped.
    public function import(Request $request)
    {
        $file = $request->validate(['workbook' => ['required', 'file', 'mimes:xls,xlsx', 'max:4096']])['workbook'];
        try {
            $rows = ExcelRows::read($file->getPathname());
        } catch (\RuntimeException $exception) {
            throw ValidationException::withMessages(['workbook' => $exception->getMessage()]);
        }

        $added = 0;
        $skipped = 0;
        DB::transaction(function () use ($rows, &$added, &$skipped) {
            foreach ($rows as $row) {
                $code = trim($row['screen no.'] ?? '');
                $productName = trim($row['product name'] ?? '');
                $purchaseDate = ExcelRows::date($row['purchase date'] ?? null) ?? now('Asia/Kolkata')->toDateString();
                $receivedDate = ExcelRows::date($row['received date'] ?? null) ?? $purchaseDate;
                if ($productName === '' || $receivedDate < $purchaseDate || $receivedDate > now('Asia/Kolkata')->toDateString()) {
                    $skipped++;
                    continue;
                }
                if (($code !== '' && DB::table('inventory_screens')->where('serial_number', $code)->exists())
                    || (preg_match('/^SCR-0*(\d+)$/i', $code, $match) && DB::table('inventory_screens')->where('id', (int) $match[1])->exists())) {
                    $skipped++;
                    continue;
                }

                $product = Product::withTrashed()->whereRaw('LOWER(name) = ?', [mb_strtolower($productName)])->first();
                $product ??= \App\Support\CustomProduct::findOrCreate($productName);
                $supplier = trim($row['supplier'] ?? '') ?: 'Excel Import';
                $invoice = 'IMPORT-'.strtoupper(substr(hash('sha256', $supplier.'|'.$code.'|'.$productName.'|'.$purchaseDate), 0, 24));
                $receiptId = DB::table('inventory_stock_receipts')->insertGetId([
                    'stock_type' => 'Inward', 'supplier' => mb_substr($supplier, 0, 160), 'invoice_number' => $invoice,
                    'purchase_date' => $purchaseDate, 'received_date' => $receivedDate,
                    'reference' => 'Excel import', 'created_at' => now(),
                ]);
                $lineId = DB::table('inventory_stock_lines')->insertGetId([
                    'receipt_id' => $receiptId, 'product_id' => $product->id,
                    'unit' => trim($row['unit'] ?? '') ?: 'Nos', 'quantity' => 1, 'unit_cost' => 0,
                ]);
                $status = array_search(trim($row['status'] ?? ''), InventoryScreen::STATUSES, true) ?: 'available';
                $screen = InventoryScreen::create([
                    'product_id' => $product->id, 'stock_line_id' => $lineId,
                    'serial_number' => $code !== '' ? $code : null,
                    'product_size' => $row['product size'] ?? null, 'unit' => trim($row['unit'] ?? '') ?: 'Nos',
                    'status' => $status, 'location' => $row['location'] ?? null,
                    'handling' => $row['handling'] ?? null, 'remarks' => $row['remarks'] ?? null,
                ]);
                $screen->movements()->create(['to_status' => $status, 'recorded_at' => now()]);
                $added++;
            }
        });

        return redirect()->route('inventory.screens')->with('status', "$added inventory screens imported; $skipped rows skipped.");
    }

    // View or edit one inventory screen.
    public function show(InventoryScreen $screen)
    {
        return view('admin.inventory.screens', [
            'mode' => 'view',
            'screen' => $screen->load(['product', 'stockLine.receipt']),
            'movements' => $screen->movements()->with('screen')->latest('recorded_at')->latest('id')->paginate(10),
        ]);
    }

    // Open the edit form for one screen.
    public function edit(InventoryScreen $screen)
    {
        return view('admin.inventory.screens', [
            'mode' => 'edit',
            'screen' => $screen->load(['product', 'stockLine.receipt']),
            'products' => Product::withTrashed()->where(fn ($query) => $query->whereNull('deleted_at')->orWhere('id', $screen->product_id))->orderBy('name')->get(['id', 'name']),
            'movements' => $screen->movements()->with('screen')->latest('recorded_at')->latest('id')->paginate(10),
        ]);
    }

    // Add stock and create inventory screen records.
    public function create()
    {
        return view('admin.inventory.screens', [
            'mode' => 'create',
            'products' => Product::query()->orderBy('name')->get(['id', 'name', 'sku']),
            'suppliers' => DB::table('inventory_stock_receipts')->distinct()->orderBy('supplier')->pluck('supplier'),
        ]);
    }

    // Validate and save a stock receipt or one screen.
    public function store(Request $request)
    {
        if (!$request->has('items') && $request->has('serial_number')) {
            return $this->storeSingleScreen($request);
        }

        $data = $request->validate([
            'stock_type' => ['required', Rule::in(['Purchase', 'Inward'])],
            'supplier' => ['required', 'string', 'max:160'],
            'invoice_number' => ['required', 'string', 'max:100'],
            'purchase_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:1900-01-01'],
            'received_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:purchase_date', 'before_or_equal:'.now('Asia/Kolkata')->toDateString()],
            'reference' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:3000'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*' => ['required', 'array:product_id,product_custom,unit,quantity,unit_cost'],
            'items.*.unit' => ['required', Rule::in(['Nos'])],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:500'],
            'items.*.unit_cost' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999.99'],
        ]);
        foreach ($request->input('items', []) as $index => $item) {
            $isCustom = ($item['product_id'] ?? null) === '__custom__';
            $productRules = [
                "items.$index.product_id" => ['required', Rule::when($isCustom, ['string', Rule::in(['__custom__'])], ['integer', Rule::exists('products', 'id')->whereNull('deleted_at')])],
                "items.$index.product_custom" => [Rule::requiredIf($isCustom), 'nullable', 'string', 'max:255'],
            ];
            $request->validate($productRules);
        }
        if (array_sum(array_column($data['items'], 'quantity')) > 500) {
            throw ValidationException::withMessages(['items' => 'Add up to 500 screens per receipt.']);
        }

        foreach ($data['items'] as &$item) {
            if ($item['product_id'] === '__custom__') {
                $item['product_id'] = \App\Support\CustomProduct::findOrCreate($item['product_custom'])->id;
            }
            unset($item['product_custom']);
        }
        unset($item);

        $document = $request->file('document')?->store('inventory/receipts', 'local');
        if ($document === false) {
            throw ValidationException::withMessages(['document' => 'The document could not be saved.']);
        }

        try {
            DB::transaction(function () use ($data, $document) {
                $receipt = DB::table('inventory_stock_receipts')->insertGetId([
                    'stock_type' => $data['stock_type'],
                    'supplier' => $data['supplier'],
                    'invoice_number' => $data['invoice_number'],
                    'purchase_date' => $data['purchase_date'],
                    'received_date' => $data['received_date'],
                    'reference' => $data['reference'] ?? null,
                    'remarks' => $data['remarks'] ?? null,
                    'document_path' => $document,
                    'created_at' => now(),
                ]);
                $receivedAt = \Illuminate\Support\Carbon::createFromFormat('!Y-m-d', $data['received_date'], 'Asia/Kolkata')->utc();
                foreach ($data['items'] as $item) {
                    $line = DB::table('inventory_stock_lines')->insertGetId($item + ['receipt_id' => $receipt]);
                    for ($unit = 0; $unit < $item['quantity']; $unit++) {
                        $screen = InventoryScreen::create([
                            'product_id' => $item['product_id'], 'stock_line_id' => $line, 'unit' => $item['unit'], 'status' => 'available',
                        ]);
                        $screen->movements()->create(['to_status' => 'available', 'recorded_at' => $receivedAt]);
                    }
                }
            });
        } catch (Throwable $exception) {
            if ($document) {
                Storage::disk('local')->delete($document);
            }
            if ($exception instanceof UniqueConstraintViolationException) {
                throw ValidationException::withMessages(['invoice_number' => 'This supplier invoice is already in inventory.']);
            }
            throw $exception;
        }

        return redirect()->route('inventory.screens')->with('status', 'Stock receipt saved.');
    }

    private function storeSingleScreen(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'serial_number' => ['required', 'string', 'max:100', 'unique:inventory_screens,serial_number'],
        ]);

        try {
            DB::transaction(function () use ($data) {
                $screen = InventoryScreen::create($data + ['status' => 'available']);
                $screen->movements()->create(['to_status' => 'available', 'recorded_at' => now()]);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['serial_number' => 'This serial number is already in inventory.']);
        }

        return redirect()->route('inventory.screens')->with('status', 'Stock added.');
    }

    // Update, remove and review inventory movements.
    // Save changes to an existing inventory screen.
    public function update(Request $request, InventoryScreen $screen)
    {
        $data = $request->validate([
            'product_id' => ['required', Rule::when($request->input('product_id') === '__custom__', ['string', Rule::in(['__custom__'])], ['integer', Rule::exists('products', 'id')->whereNull('deleted_at')])],
            'product_custom' => [Rule::requiredIf(fn () => $request->input('product_id') === '__custom__'), 'nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(InventoryScreen::STATUSES))],
            'unit' => ['required', 'string', 'max:30'],
            'product_size' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['sometimes', 'nullable', 'string', 'max:100', Rule::unique('inventory_screens')->ignore($screen)],
            'allocated_to' => ['sometimes', 'nullable', 'string', 'max:255'],
            'allocation_date' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after_or_equal:1900-01-01'],
            'release_date' => ['sometimes', 'nullable', 'date_format:Y-m-d', 'after_or_equal:1900-01-01'],
            'location' => ['sometimes', 'nullable', 'string', 'max:255'],
            'handling' => ['sometimes', 'nullable', 'string', 'max:255'],
            'remarks' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ]);
        if ($data['product_id'] === '__custom__') {
            $data['product_id'] = \App\Support\CustomProduct::findOrCreate($data['product_custom'])->id;
        }
        unset($data['product_custom']);
        try {
            DB::transaction(function () use ($screen, $data) {
                $current = InventoryScreen::query()->lockForUpdate()->findOrFail($screen->id);
                $previous = $current->status;
                $current->fill($data);
                if ($current->status === 'available') {
                    $current->fill(['allocated_to' => null, 'allocation_date' => null, 'release_date' => null]);
                } else {
                    $current->allocation_date ??= now('Asia/Kolkata')->toDateString();
                    if ($current->release_date !== null && $current->release_date->lt($current->allocation_date)) {
                        throw ValidationException::withMessages(['release_date' => 'Release date must be on or after allocation date.']);
                    }
                }
                if ($previous !== $current->status) {
                    $current->movements()->create(['from_status' => $previous, 'to_status' => $current->status, 'recorded_at' => now()]);
                }
                $current->save();
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['serial_number' => 'This serial number is already in inventory.']);
        }

        return back()->with('status', 'Screen status saved.');
    }

    // Remove one inventory screen.
    public function destroy(InventoryScreen $screen)
    {
        DB::transaction(function () use ($screen) {
            $current = InventoryScreen::query()->lockForUpdate()->findOrFail($screen->id);
            $current->movements()->delete();
            $current->delete();
        });

        return redirect()->route('inventory.screens')->with('status', 'Inventory screen deleted.');
    }

    // Show the stock movement history.
    public function movements(Request $request)
    {
        return view('admin.inventory.screens', [
            'mode' => 'movements',
            'movements' => $this->movementQuery($request)->paginate(25)->withQueryString(),
        ]);
    }

    private function movementQuery(Request $request)
    {
        $query = InventoryMovement::query()->with('screen')->latest('recorded_at')->latest('id');
        $month = now('Asia/Kolkata')->startOfMonth();
        $period = $request->query('period', 'month');

        // Keep only movements from the selected month.
        if ($period === 'month') {
            $query->where('recorded_at', '>=', $month->copy()->utc())
                ->where('recorded_at', '<', $month->copy()->addMonth()->utc());
        }

        // Or keep movements from the month before it.
        if ($period === 'previous') {
            $query->where('recorded_at', '>=', $month->copy()->subMonth()->utc())
                ->where('recorded_at', '<', $month->copy()->utc());
        }

        return $query;
    }
}
