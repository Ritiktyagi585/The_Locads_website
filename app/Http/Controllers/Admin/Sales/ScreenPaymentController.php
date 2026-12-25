<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Support\ExcelWorkbook;
use App\Models\ScreenSale;
use App\Models\ScreenSaleReceipt;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScreenPaymentController extends Controller
{
    // List, filter and export payments.
    public function index(Request $request)
    {
        $month = now('Asia/Kolkata')->startOfMonth();
        $period = $request->string('period', 'month')->value();
        $end = $period === 'previous' ? $month->copy()->subMonth() : $month;
        $rows = ScreenSale::query()->leftJoin('screen_sale_receipts as receipt', 'receipt.screen_sale_id', '=', 'screen_sales.id');
        if ($period !== 'all') {
            $rows->whereBetween(DB::raw('COALESCE(receipt.payment_date, screen_sales.sale_date)'), [
                $end->toDateString(), $end->copy()->endOfMonth()->toDateString(),
            ]);
        }
        $method = $request->string('method')->value();
        if (in_array($method, ScreenSaleReceipt::METHODS, true)) {
            $rows->where('receipt.method', $method);
        }
        $search = trim($request->string('q')->limit(100, '')->value());
        if ($search !== '') {
            $rows->where(function (Builder $query) use ($search) {
                $query->where('screen_sales.customer', 'like', '%'.$search.'%')
                    ->orWhere('screen_sales.invoice_number', 'like', '%'.$search.'%');
                if (preg_match('/^(REC|SL)-0*(\d{1,18})$/i', $search, $id)) {
                    $query->orWhere(strtoupper($id[1]) === 'REC' ? 'receipt.id' : 'screen_sales.id', (int) $id[2]);
                }
            });
        }

        $totals = (clone $rows)->selectRaw("
            COALESCE(SUM(CASE WHEN receipt.amount_paise > 0 THEN receipt.amount_paise ELSE 0 END), 0) AS received,
            COALESCE(SUM(CASE WHEN screen_sales.order_status = 'Cancelled' AND receipt.amount_paise > 0 THEN receipt.amount_paise
                WHEN receipt.kind = 'refund' AND COALESCE(screen_sales.order_status, '') != 'Cancelled' THEN -receipt.amount_paise ELSE 0 END), 0) AS cancelled_or_refunded,
            COALESCE(SUM(CASE WHEN screen_sales.paid_paise >= screen_sales.total_paise AND receipt.amount_paise > 0
                AND COALESCE(screen_sales.order_status, '') != 'Cancelled' THEN receipt.amount_paise ELSE 0 END), 0) AS paid,
            COALESCE(SUM(CASE WHEN screen_sales.paid_paise > 0 AND screen_sales.paid_paise < screen_sales.total_paise AND receipt.amount_paise > 0
                AND COALESCE(screen_sales.order_status, '') != 'Cancelled' THEN receipt.amount_paise ELSE 0 END), 0) AS partial
        ")->first();
        $orderIds = (clone $rows)->select('screen_sales.id');
        $pending = ScreenSale::query()->active()->whereIn('id', $orderIds)->sum(DB::raw('total_paise - paid_paise'));
        $methods = (clone $rows)->where('receipt.amount_paise', '>', 0)->select('receipt.method')
            ->selectRaw('SUM(receipt.amount_paise) AS amount')->groupBy('receipt.method')->pluck('amount', 'method');
        $trendStart = $end->copy()->subMonths(5);
        $byMonth = ScreenSaleReceipt::query()->where('kind', 'payment')
            ->whereBetween('payment_date', [$trendStart->toDateString(), $end->copy()->endOfMonth()->toDateString()])
            ->selectRaw('SUBSTR(payment_date, 1, 7) AS month_key, SUM(amount_paise) AS amount')
            ->groupByRaw('SUBSTR(payment_date, 1, 7)')->pluck('amount', 'month_key');
        $trend = [];
        for ($offset = 0; $offset < 6; $offset++) {
            $date = $trendStart->copy()->addMonths($offset);
            $trend[$date->format('M')] = (int) ($byMonth[$date->format('Y-m')] ?? 0);
        }

        $tabs = ['all' => (clone $rows)->count()];
        foreach (['paid', 'partial', 'pending', 'refunded'] as $tab) {
            $tabs[$tab] = $this->filter(clone $rows, $tab)->count();
        }
        $filter = $request->string('status')->value() ?: $request->string('tab')->value();
        $this->filter($rows, $filter);

        $rows->select('screen_sales.*', 'receipt.id as receipt_id', 'receipt.amount_paise as receipt_amount', 'receipt.kind as receipt_kind',
            'receipt.method as receipt_method', 'receipt.payment_date as receipt_date')
            ->orderByRaw('COALESCE(receipt.payment_date, screen_sales.sale_date) DESC')
            ->orderByDesc('screen_sales.id')->orderByDesc('receipt.id');

        if ($request->query('export') === 'excel') {
            return $this->export($rows);
        }

        return view('admin.sales.payments', [
            'rows' => $rows->paginate(10)->withQueryString(), 'totals' => $totals, 'pending' => $pending,
            'methods' => $methods, 'trend' => $trend, 'tabs' => $tabs, 'month' => $month,
        ]);
    }

    private function filter(Builder $rows, string $status): Builder
    {
        if ($status === 'refunded') {
            return $rows->where('receipt.kind', 'refund');
        }
        if (!in_array($status, ['paid', 'partial', 'pending'], true)) {
            return $rows;
        }
        $rows->active()->where(fn ($receipt) => $receipt->whereNull('receipt.kind')->orWhere('receipt.kind', '!=', 'refund'));

        return match ($status) {
            'paid' => $rows->whereColumn('screen_sales.paid_paise', '>=', 'screen_sales.total_paise'),
            'partial' => $rows->where('screen_sales.paid_paise', '>', 0)->whereColumn('screen_sales.paid_paise', '<', 'screen_sales.total_paise'),
            'pending' => $rows->where('screen_sales.paid_paise', 0)->where('screen_sales.total_paise', '>', 0),
        };
    }

    private function export(Builder $rows)
    {
        $data = (static function () use ($rows) {
            foreach ($rows->lazy(200) as $sale) {
                yield [$sale->receipt_number, $sale->invoice_number, $sale->order_number, $sale->customer,
                    number_format($sale->payment_row_amount / 100, 2, '.', ''), $sale->receipt_method,
                    $sale->receipt_date, $sale->payment_row_status];
            }
        })();

        return ExcelWorkbook::download('sales-payments-'.now('Asia/Kolkata')->format('Y-m-d'), 'Payments',
            ['Receipt No.', 'Invoice No.', 'Order No.', 'Customer', 'Amount (INR)', 'Payment Method', 'Payment Date', 'Status'], $data);
    }
}
