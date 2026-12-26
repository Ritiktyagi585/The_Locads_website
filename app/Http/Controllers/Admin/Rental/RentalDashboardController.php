<?php

namespace App\Http\Controllers\Admin\Rental;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\RentalOrder;
use App\Support\ExcelWorkbook;
use App\Support\ExcelRows;
use App\Models\SalesLead;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RentalDashboardController extends Controller
{
    // Rental dashboard and order lists.
    public function dashboard(Request $request)
    {
        $month = now('Asia/Kolkata')->startOfMonth();
        $period = $request->string('period', 'month')->value();
        $base = $this->forPeriod(RentalOrder::query(), $period);

        $counts = ['all' => (clone $base)->count()];
        foreach (array_keys(RentalOrder::STATUS_LABELS) as $status) {
            $counts[$status] = (clone $base)->forStatus($status)->count();
        }
        $top = (clone $base)->with('product')->select('product_id')->selectRaw('COUNT(*) AS rentals')
            ->groupBy('product_id')->orderByDesc('rentals')->orderBy('product_id')->limit(5)->get();

        return view('admin.rental.rental-dashboard.index', [
            'counts' => $counts, 'month' => $month, 'period' => $period, 'top' => $top,
            'returns' => RentalOrder::query()->forStatus('due')->orderBy('due_on')->orderBy('id')->limit(5)->get(),
            'recent' => $base->with('product')->latest('id')->limit(5)->get(),
        ]);
    }

    public function listing(Request $request, string $section = 'orders')
    {
        if ($section === 'overdue') {
            $base = RentalOrder::query()->with('product')->forStatus('overdue');
            $this->applyOverdueFilters($base, $request, false);
            $allOverdue = (clone $base)->get();
            $today = now('Asia/Kolkata')->startOfDay();
            $aging = ['1-7' => 0, '8-14' => 0, '15-30' => 0, '30plus' => 0];
            $averageDays = 0;
            foreach ($allOverdue as $overdueOrder) {
                $daysLate = (int) Carbon::parse($overdueOrder->due_on->toDateString(), 'Asia/Kolkata')->diffInDays($today);
                $key = match (true) { $daysLate <= 7 => '1-7', $daysLate <= 14 => '8-14', $daysLate <= 30 => '15-30', default => '30plus' };
                $aging[$key]++;
                $averageDays += $daysLate;
            }
            $query = RentalOrder::query()->with('product')->forStatus('overdue');
            $this->applyOverdueFilters($query, $request, true);
            $orders = $query->orderBy('due_on')->orderBy('id')->paginate(10)->withQueryString();

            return view('admin.rental.rental-dashboard.overdue', [
                'orders' => $orders,
                'aging' => $aging,
                'overdueCount' => $allOverdue->count(),
                'averageDays' => $allOverdue->isEmpty() ? 0 : (int) round($averageDays / $allOverdue->count()),
                'overdueAmount' => $allOverdue->sum('amount_paise'),
                'products' => Product::orderBy('name')->get(['id', 'name']),
                'customers' => (clone $base)->select('customer')->distinct()->orderBy('customer')->pluck('customer'),
            ]);
        }

        if ($section === 'returns') {
            $orders = $this->filteredReturns($request, true);
            $rentalMetrics = RentalOrder::query();
            $this->forPeriod($rentalMetrics, $request->string('period', 'month')->value());
            if ($request->filled('product')) {
                $rentalMetrics->where('product_id', $request->integer('product'));
            }
            $counts = [
                'all' => (clone $rentalMetrics)->count(),
                'returned' => (clone $rentalMetrics)->whereNotNull('returned_on')->count(),
                'due' => (clone $rentalMetrics)->forStatus('due')->count(),
                'overdue' => (clone $rentalMetrics)->forStatus('overdue')->count(),
                'in_progress' => (clone $rentalMetrics)->whereIn('return_status', ['in_progress', 'inspection'])->count(),
            ];

            return view('admin.rental.rental-dashboard.returns', [
                'orders' => $orders->latest('id')->paginate(10)->withQueryString(),
                'counts' => $counts,
                'products' => Product::orderBy('name')->get(['id', 'name']),
            ]);
        }

        $orders = $this->filteredOrders($request, $section, true);
        $title = match ($section) {
            'returns' => 'Rental Returns',
            'overdue' => 'Overdue Rentals',
            default => 'Rental Orders',
        };
        $base = $this->filteredOrders($request, $section, false);
        $counts = ['all' => (clone $base)->count()];
        foreach (array_keys(RentalOrder::STATUS_LABELS) as $status) {
            $counts[$status] = (clone $base)->forStatus($status)->count();
        }

        return view('admin.rental.rental-dashboard.orders', [
            'orders' => $orders->latest('id')->paginate(10)->withQueryString(), 'title' => $title, 'section' => $section,
            'counts' => $counts, 'products' => Product::orderBy('name')->get(['id', 'name']),
        ]);
    }

    // Apply filters to the overdue rental list.
    private function applyOverdueFilters(Builder $query, Request $request, bool $applyDuration): void
    {
        $search = trim($request->string('q')->limit(100, '')->value());
        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('customer', 'like', '%'.$search.'%')
                    ->orWhere('serial_number', 'like', '%'.$search.'%')
                    ->orWhereHas('product', fn ($product) => $product->where('name', 'like', '%'.$search.'%'));
                if (preg_match('/^RN-0*(\d{1,18})$/i', $search, $id)) {
                    $builder->orWhere('id', (int) $id[1]);
                }
            });
        }
        if ($request->filled('product')) {
            $query->where('product_id', $request->integer('product'));
        }
        if ($request->filled('customer')) {
            $query->where('customer', $request->string('customer')->value());
        }
        if ($applyDuration && $request->filled('duration')) {
            $today = now('Asia/Kolkata')->toDateString();
            $duration = $request->string('duration')->value();
            match ($duration) {
                '1-7' => $query->whereBetween('due_on', [now('Asia/Kolkata')->subDays(7)->toDateString(), now('Asia/Kolkata')->subDay()->toDateString()]),
                '8-14' => $query->whereBetween('due_on', [now('Asia/Kolkata')->subDays(14)->toDateString(), now('Asia/Kolkata')->subDays(8)->toDateString()]),
                '15-30' => $query->whereBetween('due_on', [now('Asia/Kolkata')->subDays(30)->toDateString(), now('Asia/Kolkata')->subDays(15)->toDateString()]),
                '30plus' => $query->where('due_on', '<', now('Asia/Kolkata')->subDays(30)->toDateString()),
                default => abort(404),
            };
        }
    }

    private function filteredOrders(Request $request, string $section, bool $applyStatus): Builder
    {
        $orders = RentalOrder::query()->with('product');
        if ($section === 'overdue') {
            $orders->forStatus('overdue');
        } else {
            $this->forPeriod($orders, $request->string('period', 'month')->value());
            if ($applyStatus && $request->filled('status')) {
                $orders->forStatus($request->string('status')->value());
            }
        }

        $search = trim($request->string('q')->limit(100, '')->value());
        if ($search !== '') {
            $orders->where(function ($query) use ($search) {
                $query->where('customer', 'like', '%'.$search.'%')->orWhere('shop_name', 'like', '%'.$search.'%')->orWhere('phone_number', 'like', '%'.$search.'%')->orWhere('address', 'like', '%'.$search.'%')->orWhere('serial_number', 'like', '%'.$search.'%')
                    ->orWhereHas('product', fn ($product) => $product->where('name', 'like', '%'.$search.'%'));
                if (preg_match('/^RN-0*(\d{1,18})$/i', $search, $id)) {
                    $query->orWhere('id', (int) $id[1]);
                }
            });
        }
        if ($request->filled('product')) {
            $orders->where('product_id', $request->integer('product'));
        }
        if ($section === 'orders' && $applyStatus && $request->filled('status') && !array_key_exists($request->string('status')->value(), RentalOrder::STATUS_LABELS)) {
            abort(404);
        }

        return $orders;
    }

    private function filteredReturns(Request $request, bool $applyStatus): Builder
    {
        $orders = RentalOrder::query()->with('product')
            ->where(fn ($query) => $query->whereNotNull('returned_on')->orWhereNotNull('return_status'));
        $period = $request->string('period', 'month')->value();
        if ($period !== 'all') {
            $month = now('Asia/Kolkata')->startOfMonth();
            if ($period === 'previous') {
                $month->subMonth();
            }
            $start = $month->toDateString();
            $end = $month->copy()->endOfMonth()->toDateString();
            $orders->where(fn ($query) => $query->whereBetween('returned_on', [$start, $end])
                ->orWhere(fn ($pending) => $pending->whereNull('returned_on')->whereDate('updated_at', '>=', $start)->whereDate('updated_at', '<=', $end)));
        }
        if ($applyStatus && $request->filled('status')) {
            $status = $request->string('status')->value();
            if (!array_key_exists($status, RentalOrder::RETURN_STATUS_LABELS)) {
                abort(404);
            }
            if ($status === 'returned') {
                $orders->where(fn ($query) => $query->whereNotNull('returned_on')->orWhere('return_status', 'returned'));
            } else {
                $orders->where('return_status', $status)->whereNull('returned_on');
            }
        }
        if ($request->filled('product')) {
            $orders->where('product_id', $request->integer('product'));
        }
        $search = trim($request->string('q')->limit(100, '')->value());
        if ($search !== '') {
            $orders->where(function ($query) use ($search) {
                $query->where('customer', 'like', '%'.$search.'%')->orWhere('serial_number', 'like', '%'.$search.'%')
                    ->orWhereHas('product', fn ($product) => $product->where('name', 'like', '%'.$search.'%'));
                if (preg_match('/^(?:RN|RT)-0*(\d{1,18})$/i', $search, $id)) {
                    $query->orWhere('id', (int) $id[1]);
                }
            });
        }

        return $orders;
    }

    // Download filtered rental data.
    public function export(Request $request)
    {
        $orders = $this->filteredOrders($request, 'orders', true)->latest('id')->lazy(200);
        $rows = (static function () use ($orders) {
            foreach ($orders as $order) {
                yield [$order->date_source_blank ? '' : $order->starts_on?->toDateString(), $order->customer, $order->shop_name, $order->phone_number, $order->address,
                    $order->product?->name, $order->product_size, $order->quantity_source ?? ($order->quantity ?? 1), $order->salesman_name,
                    RentalOrder::STATUS_LABELS[$order->rental_status] ?? $order->rental_status, $order->remarks,
                    $order->rent_source ?? ($order->amount_paise === null ? '' : number_format($order->amount_paise / 100, 2, '.', ''))];
            }
        })();

        return ExcelWorkbook::download('rental-orders-'.now('Asia/Kolkata')->format('Y-m-d'), 'Rentals',
            ['Date', 'Name', 'Shop Name', 'Number', 'Address', 'Product Name', 'Product Size', 'Quantity', 'Salesman', 'Status', 'Remarks', 'Rent (INR)'], $rows);
    }

    // Add rental orders from the exported Excel columns. Matching orders are skipped.
    public function import(Request $request)
    {
        $file = $request->validate(['workbook' => ['required', 'file', 'mimes:xls,xlsx', 'max:4096']])['workbook'];
        try {
            $rows = ExcelRows::read($file->getPathname());
        } catch (\RuntimeException $exception) {
            throw ValidationException::withMessages(['workbook' => $exception->getMessage()]);
        }

        $added = 0;
        $updated = 0;
        $skipped = 0;
        DB::transaction(function () use ($rows, &$added, &$updated, &$skipped) {
            foreach ($rows as $index => $row) {
                $customer = trim($row['name'] ?? '') ?: 'Imported Customer '.($index + 1);
                $productName = trim($row['product name'] ?? $row['product'] ?? $row['item name'] ?? '') ?: 'Unspecified Product';
                $dateIsBlank = trim((string) ($row['date'] ?? '')) === '';
                $startsOn = ExcelRows::date($row['date'] ?? null) ?? now('Asia/Kolkata')->toDateString();
                $quantitySource = trim((string) ($row['quantity'] ?? ''));
                $quantity = max(1, (int) $quantitySource);
                $rentValue = $row['rent (inr)'] ?? $row['rent'] ?? $row['rent amount'] ?? $row['rent (₹)']
                    ?? $row['rental amount'] ?? $row['amount (inr)'] ?? $row['amount'] ?? $row['price'] ?? null;
                $rentSource = trim((string) $rentValue) ?: null;
                $amount = $rentSource === null ? null : max(0, ExcelRows::rentalPaise($rentSource) ?? 0);
                $product = Product::withTrashed()->whereRaw('LOWER(name) = ?', [mb_strtolower($productName)])->first();
                $product ??= \App\Support\CustomProduct::findOrCreate($productName);
                $shop = trim($row['shop name'] ?? '') ?: null;
                $rawPhone = trim((string) ($row['number'] ?? $row['phone'] ?? ''));
                $phone = ExcelRows::plainNumber($rawPhone);
                $salesman = trim($row['salesman'] ?? $row['salesman name'] ?? '') ?: null;
                $productSize = trim($row['product size'] ?? $row['size'] ?? '') ?: null;
                $address = trim($row['address'] ?? '') ?: null;
                $remarks = trim($row['remarks'] ?? '') ?: null;
                $statusText = strtolower(trim($row['status'] ?? 'active'));
                $status = match ($statusText) {
                    'scheduled' => 'scheduled', 'due', 'due for return' => 'due',
                    'overdue' => 'overdue', 'return', 'returned', 'completed' => 'completed',
                    'close', 'closed' => 'closed', default => 'active',
                };
                $existing = RentalOrder::with('product')->where('customer', $customer)
                    ->when(!$dateIsBlank, fn ($query) => $query->whereDate('starts_on', $startsOn))
                    ->where('quantity', $quantity)
                    ->when($shop !== null, fn ($query) => $query->where('shop_name', $shop))
                    ->when($phone !== null, fn ($query) => $query->whereIn('phone_number', array_unique([$phone, $rawPhone])))
                    ->when($address !== null, fn ($query) => $query->where('address', $address))
                    ->where(fn ($query) => $query->where('product_id', $product->id)
                        ->orWhereHas('product', fn ($item) => $item->where('name', 'like', 'Unspecified Product%')))
                    ->first();
                if ($existing) {
                    $existing->update([
                        'product_id' => $product->id, 'product_size' => $productSize, 'date_source_blank' => $dateIsBlank,
                        'quantity_source' => $quantitySource, 'amount_paise' => $amount, 'rent_source' => $rentSource, 'phone_number' => $phone,
                        'salesman_name' => $salesman, 'shop_name' => $shop,
                        'address' => $address, 'remarks' => $remarks, 'status' => $status,
                    ]);
                    $updated++;
                    continue;
                }
                RentalOrder::create([
                    'product_id' => $product->id, 'product_size' => $productSize,
                    'customer' => $customer, 'shop_name' => $shop, 'phone_number' => $phone,
                    'salesman_name' => $salesman,
                    'address' => $address, 'starts_on' => $startsOn, 'date_source_blank' => $dateIsBlank, 'due_on' => $startsOn,
                    'quantity' => $quantity, 'quantity_source' => $quantitySource,
                    'amount_paise' => $amount, 'rent_source' => $rentSource, 'status' => $status,
                    'remarks' => $remarks,
                ]);
                $added++;
            }
        });

        return redirect()->route('rentals.section', 'orders')->with('status', "$added rentals imported; $updated existing rentals updated; $skipped duplicate rows skipped.");
    }

    private function forPeriod(Builder $query, string $period): Builder
    {
        if ($period === 'all') {
            return $query;
        }
        $month = now('Asia/Kolkata')->startOfMonth();
        if ($period === 'previous') {
            $month->subMonth();
        }

        return $query->where('starts_on', '<=', $month->copy()->endOfMonth()->toDateString())
            ->where(fn ($order) => $order->whereNull('returned_on')->orWhere('returned_on', '>=', $month->toDateString()));
    }

    // Calendar and rental forms.
    public function calendar(Request $request)
    {
        $value = $request->validate(['month' => ['nullable', 'date_format:Y-m']])['month'] ?? null;
        $month = $value ? Carbon::createFromFormat('!Y-m', $value, 'Asia/Kolkata') : now('Asia/Kolkata')->startOfMonth();
        $range = [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()];
        $orders = RentalOrder::query()->with('product')->where('starts_on', '<=', $range[1])
            ->where(fn ($query) => $query->where(fn ($active) => $active->whereNull('returned_on')->where('due_on', '>=', $range[0]))
                ->orWhere(fn ($returned) => $returned->whereNotNull('returned_on')->where('returned_on', '>=', $range[0])))
            ->orderBy('starts_on')->orderBy('id')->get();
        $events = [];
        foreach ($orders as $order) {
            $first = Carbon::parse(max($range[0], $order->starts_on->toDateString()), 'Asia/Kolkata');
            $lastDate = $order->returned_on?->toDateString() ?? $order->due_on->toDateString();
            $last = Carbon::parse(min($range[1], $lastDate), 'Asia/Kolkata');
            for ($date = $first->copy(); $date->lte($last); $date->addDay()) {
                $events[$date->toDateString()][] = $order;
            }
        }
        $counts = ['all' => $orders->count()];
        foreach (array_keys(RentalOrder::STATUS_LABELS) as $status) {
            $counts[$status] = $orders->filter(fn (RentalOrder $order) => $order->rental_status === $status)->count();
        }
        $upcoming = $orders->filter(fn (RentalOrder $order) => !in_array($order->rental_status, ['completed', 'closed'], true) && $order->due_on->toDateString() >= now('Asia/Kolkata')->toDateString())
            ->sortBy(fn (RentalOrder $order) => $order->starts_on->toDateString())->take(5);

        return view('admin.rental.rental-dashboard.calendar', [
            'month' => $month, 'events' => $events, 'counts' => $counts, 'upcoming' => $upcoming,
        ]);
    }

    public function form(?RentalOrder $rental = null)
    {
        $rental ??= new RentalOrder;
        $products = Product::withTrashed()->where(fn ($query) => $query->whereNull('deleted_at')->orWhere('id', $rental->product_id))
            ->orderBy('name')->get(['id', 'name']);

        $leads = $rental->exists ? collect() : SalesLead::query()->whereNotIn('stage', ['Close', 'Closed-Lost'])
            ->whereDoesntHave('sales', fn (Builder $sales) => $sales->active())
            ->whereDoesntHave('rentals')
            ->orderByDesc('lead_date')->orderByDesc('id')->get(['id', 'name', 'company', 'phone']);

        return view('admin.rental.rental-dashboard.form', compact('rental', 'products', 'leads'));
    }

    public function returnForm(Request $request, ?RentalOrder $rental = null)
    {
        $rental ??= $request->filled('rental_id') ? RentalOrder::query()->with('product')->findOrFail($request->integer('rental_id')) : null;
        $orders = RentalOrder::query()->with('product')->whereNull('returned_on')
            ->when($rental, fn ($query) => $query->orWhereKey($rental->id))
            ->orderBy('due_on')->orderBy('id')->get();

        return view('admin.rental.rental-dashboard.return-form', compact('rental', 'orders'));
    }

    // Save rental orders and returns.
    public function saveReturn(Request $request, ?RentalOrder $rental = null)
    {
        $values = $request->validate([
            'rental_id' => [$rental ? 'nullable' : 'required', 'integer', 'exists:rental_orders,id'],
            'return_status' => ['required', Rule::in(array_keys(RentalOrder::RETURN_STATUS_LABELS))],
            'return_condition' => ['required', Rule::in(array_keys(RentalOrder::RETURN_CONDITION_LABELS))],
            'returned_on' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $rentalId = $rental?->id ?? (int) $values['rental_id'];

        DB::transaction(function () use ($rentalId, $values) {
            $current = RentalOrder::query()->lockForUpdate()->findOrFail($rentalId);
            if ($current->returned_on !== null && $values['return_status'] !== 'returned') {
                throw \Illuminate\Validation\ValidationException::withMessages(['return_status' => 'A returned rental cannot be moved back to an open return status.']);
            }
            if ($values['return_status'] === 'returned') {
                $date = $values['returned_on'] ?? now('Asia/Kolkata')->toDateString();
                if ($date < $current->starts_on->toDateString() || $date > now('Asia/Kolkata')->toDateString()) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['returned_on' => 'Return date must be between the rental start date and today.']);
                }
                $current->update(['returned_on' => $date, 'status' => 'completed', 'return_status' => 'returned', 'return_condition' => $values['return_condition']]);
            } else {
                $current->update(['return_status' => $values['return_status'], 'return_condition' => $values['return_condition']]);
            }
        });

        return redirect()->route('rentals.section', 'returns')->with('status', 'Rental return saved.');
    }

    public function save(Request $request, ?RentalOrder $rental = null)
    {
        $product = Rule::exists('products', 'id');
        if (!$rental || $request->integer('product_id') !== (int) $rental->product_id) {
            $product->whereNull('deleted_at');
        }
        $values = $request->validate([
            'product_id' => ['required', Rule::when($request->input('product_id') === '__custom__', ['string', Rule::in(['__custom__'])], ['integer', $product])],
            'product_custom' => [Rule::requiredIf(fn () => $request->input('product_id') === '__custom__'), 'nullable', 'string', 'max:255'],
            'product_size' => ['nullable', 'string', 'max:100'],
            'sales_lead_id' => ['nullable', 'integer', Rule::exists('sales_leads', 'id')->whereNotIn('stage', ['Close', 'Closed-Lost'])],
            'customer' => ['required', 'string', 'max:255'],
            'shop_name' => ['nullable', 'string', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:2000'],
            'remarks' => ['nullable', 'string', 'max:2000'],
            'salesman_name' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:100'],
            'starts_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:1900-01-01'],
            'due_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'status' => ['nullable', Rule::in(array_keys(RentalOrder::STATUS_LABELS))],
        ]);
        $values['phone_number'] = ExcelRows::plainNumber($values['phone_number'] ?? null);
        if ($values['product_id'] === '__custom__') {
            $values['product_id'] = \App\Support\CustomProduct::findOrCreate($values['product_custom'])->id;
        }
        unset($values['product_custom']);
        if (empty($values['status'])) {
            $today = now('Asia/Kolkata')->toDateString();
            $values['status'] = match (true) {
                $values['starts_on'] > $today => 'scheduled',
                $values['due_on'] < $today => 'overdue',
                $values['due_on'] <= now('Asia/Kolkata')->addDays(7)->toDateString() => 'due',
                default => 'active',
            };
        }
        $values['quantity'] = $values['quantity'] ?? $rental?->quantity ?? 1;
        $values['quantity_source'] = null;
        $values['date_source_blank'] = null;
        $values['amount_paise'] = isset($values['amount']) ? (int) round((float) $values['amount'] * 100) : $rental?->amount_paise;
        $values['returned_on'] = $values['status'] === 'completed'
            ? ($rental?->returned_on?->toDateString() ?? now('Asia/Kolkata')->toDateString())
            : ($values['status'] === 'closed' ? $rental?->returned_on?->toDateString() : null);
        unset($values['amount']);
        if (in_array($values['status'], ['completed', 'closed'], true) && $values['starts_on'] > now('Asia/Kolkata')->toDateString()) {
            throw \Illuminate\Validation\ValidationException::withMessages(['status' => 'A future rental cannot be returned or closed.']);
        }
        if ($rental?->exists) {
            DB::transaction(function () use ($rental, $values) {
                $current = RentalOrder::query()->lockForUpdate()->findOrFail($rental->id);
                if ($current->returned_on && $current->returned_on->toDateString() < $values['starts_on']) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['starts_on' => 'Start date must be on or before the recorded return date.']);
                }
                $current->update($values);
            });
        } else {
            DB::transaction(function () use ($values) {
                $lead = null;
                if (!empty($values['sales_lead_id'])) {
                    $lead = SalesLead::query()->lockForUpdate()->findOrFail($values['sales_lead_id']);
                    if (in_array($lead->stage, ['Close', 'Closed-Lost'], true)
                        || $lead->sales()->active()->exists()
                        || $lead->rentals()->exists()) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'sales_lead_id' => 'This lead is already completed or linked to an order.',
                        ]);
                    }
                }

                $order = RentalOrder::create($values);
                if ($lead) {
                    $lead->remarks = trim(($lead->remarks ? $lead->remarks."\n" : '').'Rental');
                    $lead->stage = 'Close';
                    $lead->save();
                }
            });
        }

        return redirect()->route('rentals.section', 'orders')->with('status', 'Rental order saved.');
    }

    public function markReturned(Request $request, RentalOrder $rental)
    {
        $date = $request->validate([
            'returned_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:'.now('Asia/Kolkata')->toDateString()],
        ])['returned_on'];
        DB::transaction(function () use ($rental, $date) {
            $current = RentalOrder::query()->lockForUpdate()->findOrFail($rental->id);
            if ($current->returned_on !== null) {
                return;
            }
            if ($date < $current->starts_on->toDateString()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['returned_on' => 'Return date cannot be before the rental start date.']);
            }
            $current->update(['returned_on' => $date, 'status' => 'completed']);
        });

        return back()->with('status', 'Return recorded.');
    }
}
