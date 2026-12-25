<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SalesLead;
use App\Models\ScreenSale;
use App\Models\ScreenSaleReceipt;
use App\Support\ExcelWorkbook;
use App\Support\ExcelRows;
use Dompdf\Dompdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ScreenSaleController extends Controller
{
    // Sales dashboard, order lists and filters.
    public function dashboard(Request $request)
    {
        $period = $request->string('period', 'month')->value();
        $currentMonth = now('Asia/Kolkata')->startOfMonth();
        $month = $period === 'previous' ? $currentMonth->copy()->subMonth() : $currentMonth;
        $sales = ScreenSale::query();
        if ($period !== 'all') {
            $sales->whereBetween('sale_date', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()]);
        }

        $totals = (clone $sales)->active()->selectRaw('COUNT(*) as orders, COALESCE(SUM(quantity), 0) as units, COALESCE(SUM(total_paise), 0) as value_paise, COALESCE(SUM(paid_paise), 0) as paid')->first();
        $allocations = (clone $sales)->active()->select('allocation')->selectRaw('SUM(quantity) as units')
            ->groupBy('allocation')->pluck('units', 'allocation');
        $start = $month->copy()->subMonths(5);
        $monthly = [];
        for ($offset = 0; $offset < 6; $offset++) {
            $date = $start->copy()->addMonths($offset);
            $monthly[$date->format('M')] = (int) ScreenSale::query()->active()
                ->whereBetween('sale_date', [$date->toDateString(), $date->copy()->endOfMonth()->toDateString()])->sum('quantity');
        }

        return view('admin.sales.dashboard', [
            'totals' => $totals, 'allocations' => $allocations, 'monthly' => $monthly,
            'month' => $month, 'currentMonth' => $currentMonth,
            'sales' => $sales->with('product')->latest('sale_date')->latest('id')->limit(5)->get(),
        ]);
    }

    public function index(Request $request)
    {
        return $this->listing($request, 'All Sales');
    }

    public function orders(Request $request)
    {
        return $this->listing($request, 'Sales Orders');
    }

    public function invoices(Request $request)
    {
        return redirect()->route('screen-sales.index', ['invoice' => 'yes', 'period' => 'all', 'q' => $request->string('q')->value()]);
    }

    private function listing(Request $request, string $title)
    {
        $query = ScreenSale::query()->with(['product', 'salesman:id,name']);
        if ($request->query('invoice') === 'yes') {
            $query->whereNotNull('invoice_number');
        }
        $month = now('Asia/Kolkata')->startOfMonth();
        $period = $request->string('period', 'month')->value();
        if ($period === 'previous') {
            $month->subMonth();
        }
        if ($period !== 'all') {
            $query->whereBetween('sale_date', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()]);
        }
        if ($request->integer('product') > 0) {
            $query->where('product_id', $request->integer('product'));
        }
        $search = trim($request->string('q')->limit(100, '')->value());
        if ($search !== '') {
            $query->where(function (Builder $match) use ($search) {
                $match->where('customer', 'like', '%'.$search.'%')->orWhere('invoice_number', 'like', '%'.$search.'%')
                    ->orWhereHas('product', fn (Builder $product) => $product->where('name', 'like', '%'.$search.'%'));
                if (preg_match('/^SL-0*(\d{1,18})$/i', $search, $id)) {
                    $match->orWhere('id', (int) $id[1]);
                }
            });
        }
        $totals = (clone $query)->active()->selectRaw('COALESCE(SUM(total_paise), 0) as value_paise, COALESCE(SUM(paid_paise), 0) as paid')->first();
        $tabs = ['all' => (clone $query)->count()];
        foreach (['paid', 'partial', 'pending', 'cancelled'] as $tab) {
            $tabs[$tab] = $this->filterStatus(clone $query, $tab)->count();
        }

        $this->filterStatus($query, $request->string('tab')->value());
        $this->filterStatus($query, $request->string('payment')->value());
        $query->latest('sale_date')->latest('id');
        if ($request->query('export') === 'excel') {
            return $this->export($query);
        }

        return view('admin.sales.index', [
            'title' => $title, 'sales' => $query->paginate(10)->withQueryString(),
            'tabs' => $tabs, 'totals' => $totals,
            'products' => Product::withTrashed()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    private function filterStatus(Builder $query, string $filter): Builder
    {
        return match ($filter) {
            'paid' => $query->active()->whereColumn('paid_paise', '>=', 'total_paise'),
            'partial' => $query->active()->where('paid_paise', '>', 0)->whereColumn('paid_paise', '<', 'total_paise'),
            'pending' => $query->active()->where('paid_paise', 0)->where('total_paise', '>', 0),
            'cancelled' => $query->where('order_status', 'Cancelled'),
            default => $query,
        };
    }

    private function export(Builder $query)
    {
        $rows = (static function () use ($query) {
            foreach ($query->lazy(200) as $sale) {
                yield [
                    $sale->order_number, $sale->invoice_date?->toDateString(), $sale->sale_date?->toDateString(),
                    $sale->customer_name ?: $sale->customer, $sale->contact_number, $sale->address, $sale->company_name,
                    $sale->product?->name, $sale->product_description, $sale->screen_size, $sale->sale_type, $sale->quantity,
                    number_format($sale->total_paise / 100, 2, '.', ''), number_format($sale->paid_paise / 100, 2, '.', ''),
                    number_format(($sale->total_paise - $sale->paid_paise) / 100, 2, '.', ''), $sale->payment_status,
                    $sale->order_status, $sale->salesman_display_name, $sale->remarks,
                ];
            }
        })();

        return ExcelWorkbook::download('sales-'.now('Asia/Kolkata')->format('Y-m-d'), 'Sales', [
            'Order No.', 'Invoice Date', 'Sale Date', 'Customer Name', 'Contact Number', 'Address', 'Company Name',
            'Product Name', 'Product Description', 'Screen Size', 'Sale Type', 'Qty', 'Invoice Total (INR)',
            'Paid Amount (INR)', 'Balance (INR)', 'Payment Status', 'Status', 'Salesman', 'Remarks',
        ], $rows);
    }

    // Add new sales rows from the exported Excel columns. Existing invoices are skipped.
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
                $customer = trim($row['customer name'] ?? $row['customer'] ?? '');
                $productName = trim($row['product name'] ?? '');
                $quantity = (int) ($row['qty'] ?? $row['quantity'] ?? 0);
                $date = ExcelRows::date($row['sale date'] ?? null);
                $total = ExcelRows::paise($row['invoice total (inr)'] ?? $row['total amount'] ?? null);
                if ($customer === '' || $productName === '' || $quantity < 1 || $date === null || $total === null || $total < 0) {
                    $skipped++;
                    continue;
                }

                // The exported workbook uses the order number as its stable row ID.
                $invoice = trim($row['invoice no.'] ?? $row['order no.'] ?? '');
                $invoice = in_array($invoice, ['', '—', '-'], true) ? null : $invoice;
                if (($invoice && ScreenSale::where('invoice_number', $invoice)->exists())) {
                    $skipped++;
                    continue;
                }
                $identity = hash('sha256', implode('|', [$customer, $productName, $date, $quantity, $total, $invoice]));
                $token = substr($identity, 0, 8).'-'.substr($identity, 8, 4).'-4'.substr($identity, 13, 3).'-a'.substr($identity, 17, 3).'-'.substr($identity, 20, 12);
                if (ScreenSale::where('request_token', $token)->exists()) {
                    $skipped++;
                    continue;
                }

                $product = Product::withTrashed()->whereRaw('LOWER(name) = ?', [mb_strtolower($productName)])->first();
                $product ??= \App\Support\CustomProduct::findOrCreate($productName);
                $paid = min($total, max(0, ExcelRows::paise($row['paid amount (inr)'] ?? null) ?? 0));
                $sale = ScreenSale::create([
                    'product_id' => $product->id, 'customer' => $customer,
                    'customer_name' => $customer, 'company_name' => $row['company name'] ?? null,
                    'contact_number' => $row['contact number'] ?? null, 'address' => $row['address'] ?? null,
                    'product_description' => $row['product description'] ?? null, 'screen_size' => $row['screen size'] ?? null,
                    'sale_type' => $row['sale type'] ?? null, 'quantity' => $quantity,
                    'unit_price_paise' => intdiv($total, $quantity), 'total_paise' => $total, 'paid_paise' => $paid,
                    'sale_date' => $date, 'invoice_date' => ExcelRows::date($row['invoice date'] ?? null),
                    'invoice_number' => $invoice, 'allocation' => 'sales',
                    'order_status' => in_array($row['status'] ?? '', ScreenSale::ORDER_STATUSES, true) ? $row['status'] : null,
                    'salesman_name' => $row['salesman'] ?? null, 'remarks' => $row['remarks'] ?? null,
                    'request_token' => $token,
                ]);
                if ($paid > 0) {
                    $sale->receipts()->create(['amount_paise' => $paid, 'kind' => 'payment', 'payment_date' => $date]);
                }
                $added++;
            }
        });

        return redirect()->route('screen-sales.index')->with('status', "$added sales imported; $skipped rows skipped.");
    }

    // Create or edit a sales order.
    public function create()
    {
        return view('admin.sales.index', [
            'page' => 'form',
            'sale' => new ScreenSale,
            'products' => Product::query()->orderBy('name')->get(['id', 'name', 'sku']),
            'leads' => SalesLead::query()->whereNotIn('stage', ['Close', 'Closed-Lost'])
                ->whereDoesntHave('sales', fn (Builder $sales) => $sales->active())
                ->orderByDesc('lead_date')->orderByDesc('id')->get(['id', 'name', 'company', 'phone']),
        ]);
    }

    public function edit(ScreenSale $sale)
    {
        return view('admin.sales.index', [
            'page' => 'form',
            'sale' => $sale->load('salesman'),
            'products' => Product::withTrashed()->where(fn ($products) => $products
                ->whereNull('deleted_at')->orWhere('id', $sale->product_id))->orderBy('name')->get(['id', 'name', 'sku']),
        ]);
    }

    // Save a sales order.
    public function store(Request $request)
    {
        $token = $request->validate(['request_token' => ['required', 'uuid']])['request_token'];
        $existing = ScreenSale::where('request_token', $token)->first();
        if ($existing) {
            return redirect()->route('screen-sales.show', $existing);
        }

        $data = $this->saleValues($request);

        try {
            $details = $this->paymentDetails($request);
            $sale = DB::transaction(function () use ($data, $token, $details) {
                $sale = ScreenSale::firstOrCreate(['request_token' => $token], $data);
                if ($sale->wasRecentlyCreated && $sale->paid_paise > 0) {
                    $sale->receipts()->create($details + ['amount_paise' => $sale->paid_paise, 'kind' => 'payment']);
                }
                if ($sale->wasRecentlyCreated && $sale->sales_lead_id) {
                    $lead = SalesLead::query()->lockForUpdate()->findOrFail($sale->sales_lead_id);
                    $lead->remarks = trim(($lead->remarks ? $lead->remarks."\n" : '').'Sale');
                    if ($sale->order_status !== 'Cancelled') {
                        $lead->stage = 'Close';
                    }
                    $lead->save();
                }

                return $sale;
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['invoice_number' => 'This invoice number is already recorded.']);
        }

        return redirect()->route('screen-sales.show', $sale)->with('status', 'Sale recorded.');
    }

    public function update(Request $request, ScreenSale $sale)
    {
        $originalPayment = $request->validate(['previous_paid_paise' => ['required', 'integer', 'min:0']])['previous_paid_paise'];
        $data = $this->saleValues($request, $sale);
        try {
            DB::transaction(function () use ($sale, $data, $originalPayment) {
                $current = ScreenSale::query()->lockForUpdate()->findOrFail($sale->id);
                if ($current->paid_paise !== (int) $originalPayment) {
                    throw ValidationException::withMessages(['payment_received' => 'The payment balance changed. Reopen the edit form before saving.']);
                }
                $difference = $data['paid_paise'] - $current->paid_paise;
                if ($difference !== 0) {
                    $current->receipts()->create([
                        'amount_paise' => $difference,
                        'kind' => 'adjustment',
                        'payment_date' => now('Asia/Kolkata')->toDateString(),
                    ]);
                }
                $current->update($data + ['salesman_id' => null]);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['invoice_number' => 'This invoice number is already recorded.']);
        }

        return redirect()->route('screen-sales.index')->with('status', 'Sale updated.');
    }

    private function saleValues(Request $request, ?ScreenSale $sale = null): array
    {
        $product = Rule::exists('products', 'id');
        if (!$sale || $request->integer('product_id') !== (int) $sale->product_id) {
            $product->whereNull('deleted_at');
        }
        $invoice = Rule::unique('screen_sales');
        if ($sale) {
            $invoice->ignore($sale);
        }
        $data = $request->validate([
            'product_id' => ['required', Rule::when($request->input('product_id') === '__custom__', ['string', Rule::in(['__custom__'])], ['integer', $product])],
            'product_custom' => [Rule::requiredIf(fn () => $request->input('product_id') === '__custom__'), 'nullable', 'string', 'max:255'],
            'sales_lead_id' => [
                'nullable', 'integer',
                Rule::exists('sales_leads', 'id')->where(fn ($query) => $query
                    ->whereNotIn('stage', ['Close', 'Closed-Lost'])
                    ->whereNotExists(fn ($sales) => $sales->selectRaw('1')->from('screen_sales')
                        ->whereColumn('screen_sales.sales_lead_id', 'sales_leads.id')
                        ->where(fn ($active) => $active->whereNull('screen_sales.order_status')->orWhere('screen_sales.order_status', '!=', 'Cancelled')))),
            ],
            'customer' => ['required', 'string', 'max:255'],
            'customer_name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'contact_number' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:500'],
            'invoice_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1900-01-01'],
            'product_description' => ['nullable', 'string', 'max:1000'],
            'screen_size' => ['nullable', 'string', 'max:100'],
            'sale_type' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:5000'],
            'salesman_name' => ['nullable', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'unit_price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999.99'],
            'payment_received' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999900'],
            'payment_status_choice' => ['required', Rule::in(['Paid', 'Unpaid'])],
            'invoice_number' => ['nullable', 'string', 'max:100', $invoice],
            'sale_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', 'before_or_equal:'.now('Asia/Kolkata')->toDateString()],
            'order_status' => ['nullable', Rule::in(ScreenSale::ORDER_STATUSES)],
        ]);

        if ($data['product_id'] === '__custom__') {
            $data['product_id'] = \App\Support\CustomProduct::findOrCreate($data['product_custom'])->id;
        }
        unset($data['product_custom']);

        $unitPrice = $this->paise($data['unit_price']);
        $data['customer'] = $data['customer_name'];
        $total = $unitPrice * $data['quantity'];
        $paid = $data['payment_status_choice'] === 'Paid' ? $total : 0;
        if ($paid > $total) {
            throw ValidationException::withMessages(['payment_received' => 'Payment received cannot exceed the order total.']);
        }
        unset($data['unit_price'], $data['payment_received'], $data['payment_status_choice']);

        return $data + ['allocation' => 'sales', 'unit_price_paise' => $unitPrice, 'total_paise' => $total, 'paid_paise' => $paid];
    }

    // View, delete, invoice and update order details.
    public function show(ScreenSale $sale)
    {
        return view('admin.sales.index', ['page' => 'detail', 'sale' => $sale->load(['product', 'salesman'])]);
    }

    public function destroy(ScreenSale $sale)
    {
        DB::transaction(function () use ($sale) {
            $current = ScreenSale::query()->lockForUpdate()->findOrFail($sale->id);
            $current->delete();
        });

        return redirect()->route('screen-sales.index')->with('status', 'Sale deleted.');
    }

    public function downloadInvoice(ScreenSale $sale)
    {
        $logo = public_path('icons/thelocads-invoice.jpg');
        $logoData = is_readable($logo) ? file_get_contents($logo) : false;
        $pdf = new Dompdf([
            'isRemoteEnabled' => false,
            'isPhpEnabled' => false,
            'isJavascriptEnabled' => false,
            'defaultFont' => 'DejaVu Sans',
        ]);
        $pdf->setPaper('a4');
        $pdf->loadHtml(view('invoices.sales', [
            'sale' => $sale->load(['product', 'salesman']),
            'invoiceLogo' => $logoData ? 'data:image/jpeg;base64,'.base64_encode($logoData) : null,
        ])->render(), 'UTF-8');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="invoice-'.$sale->order_number.'.pdf"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function updateOrder(Request $request, ScreenSale $sale)
    {
        $data = $request->validate([
            'invoice_number' => ['present', 'nullable', 'string', 'max:100', Rule::unique('screen_sales')->ignore($sale)],
            'order_status' => ['sometimes', 'required', Rule::in(ScreenSale::ORDER_STATUSES)],
            'salesman_id' => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
        ]);
        try {
            $sale->update($data);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['invoice_number' => 'This invoice number is already recorded.']);
        }

        return back()->with('status', 'Order updated.');
    }

    public function recordPayment(Request $request, ScreenSale $sale)
    {
        $data = $request->validate([
            'payment_received' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999900'],
            'previous_paid_paise' => ['required', 'integer', 'min:0'],
        ]);
        $amount = $this->paise($data['payment_received']);
        $kind = $request->validate(['kind' => ['nullable', Rule::in(['payment', 'refund'])]])['kind'] ?? 'payment';
        $details = $this->paymentDetails($request);
        DB::transaction(function () use ($sale, $amount, $data, $kind, $details) {
            $order = ScreenSale::query()->lockForUpdate()->findOrFail($sale->id);
            if ($order->order_status === 'Cancelled' && $kind === 'payment') {
                throw ValidationException::withMessages(['payment_received' => 'Reopen this cancelled order before recording a payment.']);
            }
            if ($order->paid_paise !== (int) $data['previous_paid_paise']) {
                throw ValidationException::withMessages(['payment_received' => 'The payment balance has changed. Check the current balance before submitting.']);
            }
            if ($kind === 'refund' && $amount > $order->paid_paise) {
                throw ValidationException::withMessages(['payment_received' => 'Refund cannot exceed the recorded paid amount.']);
            }
            if ($kind === 'payment' && $amount > $order->total_paise - $order->paid_paise) {
                throw ValidationException::withMessages(['payment_received' => 'Payment exceeds the remaining balance.']);
            }
            $change = $kind === 'refund' ? -$amount : $amount;
            $order->receipts()->create($details + ['amount_paise' => $change, 'kind' => $kind]);
            $order->increment('paid_paise', $change);
        });

        return redirect()->route('screen-sales.show', $sale)->with('status', $kind === 'refund' ? 'Refund recorded.' : 'Payment recorded.');
    }

    // Payment helpers.
    private function paymentDetails(Request $request): array
    {
        return $request->validate([
            'method' => ['nullable', Rule::in(ScreenSaleReceipt::METHODS)],
            'payment_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', 'before_or_equal:'.now('Asia/Kolkata')->toDateString()],
        ]);
    }

    private function paise(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '');
        return (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
    }
}
