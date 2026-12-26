<?php

namespace App\Http\Controllers\Admin\Outreach;

use App\Http\Controllers\Controller;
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

class OutreachDashboardController extends Controller
{
    // Allowed values used by the outreach forms.
    private const TYPES = ['Indoor Display', 'Outdoor Display', 'Video Wall'];
    private const CAMPAIGN_STATUSES = ['Running', 'Scheduled', 'Completed', 'Expired'];
    private const RECORD_STATUSES = ['Active', 'Inactive'];
    private const SCREEN_STATUSES = ['Active', 'Inactive', 'Maintenance', 'Follow Up', 'Agree'];

    // Export outreach records.
    public function export(Request $request)
    {
        $tab = $request->string('tab', 'screens')->value();
        abort_unless(in_array($tab, ['screens', 'advertisements', 'campaigns', 'revenue', 'reports'], true), 404);
        if (in_array($tab, ['revenue', 'reports'], true)) {
            return app(OutreachRevenueController::class)->export($request);
        }

        $period = $request->string('period', 'month')->value();
        $month = now('Asia/Kolkata')->startOfMonth();
        if ($period === 'previous') {
            $month->subMonth();
        }
        $rows = $this->listing($request, $tab, $month, $period)->lazy(200);
        $data = (static function () use ($rows, $tab) {
            foreach ($rows as $row) {
                if ($tab === 'screens') {
                    yield [$row->screen_code ?: 'SCR-'.str_pad((string) $row->id, 3, '0', STR_PAD_LEFT), $row->name,
                        $row->shop_name, $row->number, $row->address, $row->product_name, $row->screen_size,
                        $row->quantity, $row->status, $row->remarks];
                } elseif ($tab === 'campaigns') {
                    yield [$row->name, $row->start_date, $row->end_date, $row->status];
                } else {
                    yield [$row->name, $row->screen_name, $row->campaign_name, number_format($row->revenue_paise / 100, 2, '.', ''),
                        $row->revenue_date, $row->status];
                }
            }
        })();
        $headers = match ($tab) {
            'screens' => ['Screen No.', 'Name', 'Shop Name', 'Number', 'Address', 'Product Name', 'Product Size', 'Quantity', 'Status', 'Remarks'],
            'campaigns' => ['Campaign', 'Start Date', 'End Date', 'Status'],
            default => ['Advertisement', 'Screen', 'Campaign', 'Revenue (INR)', 'Revenue Date', 'Status'],
        };

        return ExcelWorkbook::download('outreach-'.$tab.'-'.now('Asia/Kolkata')->format('Y-m-d'), 'Outreach', $headers, $data);
    }

    // Add outreach screens from the exported Excel columns. Existing screen numbers are skipped.
    public function import(Request $request)
    {
        abort_unless($request->string('tab', 'screens')->value() === 'screens', 422);
        $file = $request->validate(['workbook' => ['required', 'file', 'mimes:xls,xlsx', 'max:4096']])['workbook'];
        try {
            $rows = ExcelRows::read($file->getPathname());
        } catch (\RuntimeException $exception) {
            throw ValidationException::withMessages(['workbook' => $exception->getMessage()]);
        }
        if ($rows !== [] && !isset($rows[0]['name']) && !isset($rows[0]['screen name']) && !isset($rows[0]['customer name'])) {
            throw ValidationException::withMessages(['workbook' => 'The workbook needs a Name column. Check that the header row is included.']);
        }

        $added = 0;
        $duplicates = 0;
        DB::transaction(function () use ($rows, &$added, &$duplicates) {
            foreach ($rows as $index => $row) {
                $code = strtoupper(trim($row['screen no.'] ?? $row['screen no'] ?? $row['s.no'] ?? $row['s.no.'] ?? ''));
                $shopName = trim($row['shop name'] ?? $row['shop-name'] ?? '');
                $productName = trim($row['product name'] ?? $row['product'] ?? '');
                $name = trim($row['name'] ?? $row['screen name'] ?? $row['customer name'] ?? '');
                if ($name === '') {
                    $fallback = $shopName ?: ($code ?: $productName);
                    $name = 'Imported Screen '.($index + 1).($fallback !== '' ? ' - '.$fallback : '');
                }
                if (($code !== '' && DB::table('outreach_screens')->where('screen_code', $code)->exists())
                    || ($code === '' && DB::table('outreach_screens')->where('name', $name)->where('shop_name', $shopName ?: null)->exists())) {
                    $duplicates++;
                    continue;
                }
                $product = $productName === '' ? null : Product::withTrashed()->whereRaw('LOWER(name) = ?', [mb_strtolower($productName)])->first();
                if ($productName !== '' && !$product) {
                    $product = \App\Support\CustomProduct::findOrCreate($productName);
                }
                $status = match (strtolower(trim($row['status'] ?? 'active'))) {
                    'inactive' => 'Inactive', 'maintenance' => 'Maintenance', 'follow up' => 'Follow Up',
                    'agree' => 'Agree', default => 'Active',
                };
                DB::table('outreach_screens')->insert([
                    'screen_code' => $code !== '' ? $code : null, 'name' => $name,
                    'shop_name' => $shopName ?: null, 'number' => ExcelRows::plainNumber($row['number'] ?? $row['phone'] ?? null),
                    'address' => $row['address'] ?? null, 'location' => ($row['address'] ?? '') ?: (($row['shop name'] ?? '') ?: $name),
                    'product_id' => $product?->id, 'screen_size' => $row['product size'] ?? $row['size'] ?? null,
                    'quantity' => max(1, (int) ($row['quantity'] ?? 1)), 'type' => 'Outdoor Display',
                    'status' => $status, 'remarks' => $row['remarks'] ?? $row['remark'] ?? $row['follow up'] ?? null,
                    'price_paise' => 0, 'ads_per_loop' => 1, 'created_at' => now(), 'updated_at' => now(),
                ]);
                $added++;
            }
        });

        return redirect()->route('outreach-dashboard.index')->with('status', "$added outreach screens imported; $duplicates duplicate rows skipped. Blank names were filled automatically.");
    }

    // Show the outreach dashboard and selected list.
    public function index(Request $request, string $section = 'overview')
    {
        $month = now('Asia/Kolkata')->startOfMonth();
        $period = $section === 'screens' ? 'month' : $request->string('period', 'month')->value();
        $selectedMonth = $period === 'previous' ? $month->copy()->subMonth() : $month;
        $revenue = DB::table('outreach_advertisements')->where('revenue_paise', '>', 0);
        $trend = [];
        for ($offset = 5; $offset >= 0; $offset--) {
            $date = $selectedMonth->copy()->subMonths($offset);
            $trend[$date->format('M')] = (int) (clone $revenue)->whereBetween('revenue_date', [
                $date->toDateString(), $date->copy()->endOfMonth()->toDateString(),
            ])->sum('revenue_paise');
        }

        $types = DB::table('outreach_screens')->select('type')->selectRaw('COUNT(*) AS total')->groupBy('type')->pluck('total', 'type');
        $campaigns = DB::table('outreach_campaigns')->select('status')->selectRaw('COUNT(*) AS total')->groupBy('status')->pluck('total', 'status');
        $cards = [
            'Total Screens' => (int) $types->sum(),
            'Active Ads' => DB::table('outreach_advertisements')->where('status', 'Active')->count(),
            'Running Campaigns' => (int) ($campaigns['Running'] ?? 0),
            ($period === 'previous' ? 'Ad Revenue (Last Month)' : 'Ad Revenue (This Month)') => end($trend),
            'Total Revenue (All Time)' => (int) $revenue->sum('revenue_paise'),
        ];

        $tab = $section === 'overview' ? $request->string('tab', 'screens')->value() : $section;
        if (!in_array($tab, ['screens', 'advertisements', 'campaigns'], true)) {
            $tab = 'screens';
        }
        $query = $this->listing($request, $tab, $selectedMonth, $period);
        $rows = $query->paginate($section === 'screens' ? 10 : 5)->withQueryString();

        return view('admin.outreach.index', [
            'section' => $section, 'tab' => $tab, 'rows' => $rows, 'cards' => $cards, 'types' => $types,
            'campaigns' => $campaigns, 'trend' => $trend, 'month' => $month, 'period' => $period,
            'typeOptions' => self::TYPES, 'campaignStatuses' => self::CAMPAIGN_STATUSES,
            'screenStatuses' => self::SCREEN_STATUSES,
            'locations' => $section === 'screens' ? DB::table('outreach_screens')->distinct()->orderBy('location')->pluck('location') : [],
        ]);
    }

    private function listing(Request $request, string $tab, $month, string $period)
    {
        $search = trim($request->string('q')->limit(100, '')->value());
        $status = $request->string('status')->value();
        if ($tab === 'screens') {
            $query = DB::table('outreach_screens as screens')->leftJoin('products', 'screens.product_id', '=', 'products.id')
                ->select('screens.*', 'products.name as product_name')
                ->selectSub(DB::table('outreach_advertisements')->selectRaw('COUNT(*)')
                    ->whereColumn('screen_id', 'screens.id')->where('status', 'Active'), 'running_ads')
                ->selectSub(DB::table('outreach_advertisements')->selectRaw('COALESCE(SUM(revenue_paise), 0)')
                    ->whereColumn('screen_id', 'screens.id')
                    ->when($request->route('section') === 'screens', fn ($ads) => $ads->whereBetween('revenue_date', [
                        $month->toDateString(), $month->copy()->endOfMonth()->toDateString(),
                    ])), 'revenue_paise');
            if ($search !== '') {
                $query->where(function ($match) use ($search) {
                    $match->where('screens.name', 'like', '%'.$search.'%')->orWhere('screens.location', 'like', '%'.$search.'%')
                        ->orWhere('screens.type', 'like', '%'.$search.'%')->orWhere('screens.screen_code', 'like', '%'.$search.'%');
                    $match->orWhereExists(function ($campaign) use ($search) {
                        $campaign->selectRaw('1')->from('outreach_advertisements as campaign_ads')
                            ->join('outreach_campaigns as screen_campaign', 'campaign_ads.campaign_id', '=', 'screen_campaign.id')
                            ->whereColumn('campaign_ads.screen_id', 'screens.id')->where('screen_campaign.name', 'like', '%'.$search.'%');
                    });
                    if (preg_match('/^SCR-0*(\d{1,18})$/i', $search, $code)) {
                        $match->orWhere(fn ($legacy) => $legacy->whereNull('screens.screen_code')->where('screens.id', (int) $code[1]));
                    }
                });
            }
            if (in_array($status, self::SCREEN_STATUSES, true)) {
                $query->where('screens.status', $status);
            }
            $type = $request->string('type')->value();
            $location = $request->string('location')->value();
            if (in_array($type, self::TYPES, true)) {
                $query->where('screens.type', $type);
            }
            if ($location !== '') {
                $query->where('screens.location', $location);
            }
            return $query->orderBy('screens.id');
        }

        if ($tab === 'campaigns') {
            return DB::table('outreach_campaigns')->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
                ->when(in_array($status, self::CAMPAIGN_STATUSES, true), fn ($query) => $query->where('status', $status))
                ->latest('id');
        }

        $query = DB::table('outreach_advertisements as ads')->join('outreach_screens as screens', 'ads.screen_id', '=', 'screens.id')
            ->leftJoin('outreach_campaigns as campaigns', 'ads.campaign_id', '=', 'campaigns.id')
            ->select('ads.*', 'screens.name as screen_name', 'campaigns.name as campaign_name');
        if ($search !== '') {
            $query->where(fn ($match) => $match->where('ads.name', 'like', '%'.$search.'%')
                ->orWhere('screens.location', 'like', '%'.$search.'%')->orWhere('campaigns.name', 'like', '%'.$search.'%'));
        }
        if (in_array($status, self::RECORD_STATUSES, true)) {
            $query->where('ads.status', $status);
        }
        if (in_array($tab, ['revenue', 'reports'], true)) {
            $query->where('ads.revenue_paise', '>', 0);
            if ($period !== 'all') {
                $query->whereBetween('ads.revenue_date', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()]);
            }
        }

        return $query->latest('ads.id');
    }

    // Show a create or edit form for the selected record type.
    public function form(string $kind, ?int $id = null)
    {
        $table = $this->table($kind);
        $record = $id === null ? null : DB::table($table)->find($id);
        abort_if($id !== null && !$record, 404);

        if ($kind === 'screens') {
            return view('admin.outreach.form', [
                'kind' => $kind, 'record' => $record, 'types' => self::TYPES, 'statuses' => self::SCREEN_STATUSES,
                'products' => Product::withTrashed()->where(fn ($query) => $query->whereNull('deleted_at')
                    ->orWhere('id', $record?->product_id))->orderBy('name')->get(['id', 'name', 'sku']),
                'cities' => DB::table($table)->whereNotNull('city')->distinct()->orderBy('city')->pluck('city'),
            ]);
        }

        return view('admin.outreach.form', [
            'kind' => $kind, 'record' => $record, 'types' => self::TYPES,
            'statuses' => $this->statuses($kind),
            'screens' => $kind === 'advertisements' ? DB::table('outreach_screens')->orderBy('name')->pluck('name', 'id') : [],
            'campaigns' => $kind === 'advertisements' ? DB::table('outreach_campaigns')->orderBy('name')->pluck('name', 'id') : [],
        ]);
    }

    // Save a new record or update an existing one.
    public function save(Request $request, string $kind, ?int $id = null)
    {
        $table = $this->table($kind);
        abort_if($id !== null && !DB::table($table)->where('id', $id)->exists(), 404);
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', Rule::in($this->statuses($kind))],
        ];
        $amount = ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999.99'];
        $rules += match ($kind) {
            'screens' => [
                'shop_name' => ['nullable', 'string', 'max:255'],
                'number' => ['nullable', 'string', 'max:40'],
                'quantity' => ['nullable', 'integer', 'min:1', 'max:2147483647'],
                'follow_up' => ['nullable', 'string', 'max:255'],
                'follow_up_status' => ['nullable', Rule::in(['Follow Up', 'Agree'])],
                'type' => ['nullable', Rule::in(self::TYPES)],
                'location' => ['nullable', 'string', 'max:255'],
                'amount' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999.99'],
            ],
            'campaigns' => ['start_date' => ['required', 'date_format:Y-m-d'], 'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date']],
            'advertisements' => [
                'screen_id' => ['required', 'integer', 'exists:outreach_screens,id'],
                'campaign_id' => ['nullable', 'integer', 'exists:outreach_campaigns,id'],
                'amount' => $amount,
                'revenue_date' => [Rule::requiredIf(fn () => (float) $request->input('amount', 0) > 0), 'nullable', 'date_format:Y-m-d', 'before_or_equal:'.now('Asia/Kolkata')->toDateString()],
                'is_billed' => ['sometimes', 'boolean'],
            ],
        };
        if ($kind === 'screens') {
            $code = Rule::unique($table, 'screen_code');
            if ($id !== null) {
                $code->ignore($id);
            }
            if ($request->filled('screen_code') && is_string($request->input('screen_code'))) {
                $request->merge(['screen_code' => strtoupper($request->input('screen_code'))]);
            }
            $rules += [
                'screen_code' => ['nullable', 'string', 'max:80', 'regex:/^[A-Z0-9_-]+$/D', $code],
                'product_id' => ['nullable', Rule::when($request->input('product_id') === '__custom__', ['string', Rule::in(['__custom__'])], ['integer', 'exists:products,id'])],
                'product_custom' => [Rule::requiredIf(fn () => $request->input('product_id') === '__custom__'), 'nullable', 'string', 'max:255'],
                'screen_size' => ['nullable', 'string', 'max:40'],
                'resolution' => ['nullable', 'string', 'max:40'],
                'city' => ['nullable', 'string', 'max:120'],
                'address' => ['nullable', 'string', 'max:500'],
                'pincode' => ['nullable', 'string', 'max:20'],
                'latitude' => ['nullable', 'numeric', 'between:-90,90'],
                'longitude' => ['nullable', 'numeric', 'between:-180,180'],
                'ads_per_loop' => ['nullable', 'integer', 'between:1,1000'],
                'ad_duration' => ['nullable', 'integer', 'between:1,3600'],
                'campaign_cycle' => ['nullable', Rule::in(['Weekly', 'Monthly', 'Quarterly'])],
                'start_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1900-01-01'],
                'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', Rule::when($request->filled('start_date'), ['after_or_equal:start_date'])],
                'salesman' => ['nullable', 'string', 'max:160'],
                'remarks' => ['nullable', 'string', 'max:3000'],
                'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            ];
        }
        $data = $request->validate($rules);
        if ($kind === 'screens') {
            $data['number'] = ExcelRows::plainNumber($data['number'] ?? null);
        }
        if ($kind === 'screens' && ($data['product_id'] ?? null) === '__custom__') {
            $data['product_id'] = \App\Support\CustomProduct::findOrCreate($data['product_custom'])->id;
        }
        unset($data['product_custom']);
        if ($kind === 'screens' && $id === null) {
            $data['type'] ??= 'Outdoor Display';
            $data['location'] ??= $data['address'] ?? $data['shop_name'] ?? $data['name'];
            $data['city'] ??= '';
            $data['price_paise'] = 0;
            $data['ads_per_loop'] ??= 1;
        }
        if ($kind === 'screens' && preg_match('/^SCR-0*(\d{1,18})$/', $data['screen_code'] ?? '', $number)
            && (int) $number[1] !== $id
            && DB::table($table)->whereNull('screen_code')->where('id', (int) $number[1])->exists()) {
            throw ValidationException::withMessages(['screen_code' => 'This screen code is already in use.']);
        }
        if (isset($data['amount'])) {
            [$whole, $fraction] = array_pad(explode('.', (string) $data['amount'], 2), 2, '');
            $data[$kind === 'screens' ? 'price_paise' : 'revenue_paise'] = (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
            unset($data['amount']);
        }
        $data['updated_at'] = now();
        unset($data['photo']);
        $photo = $kind === 'screens' ? $request->file('photo')?->store('outreach/screens', 'local') : null;
        if ($photo === false) {
            throw ValidationException::withMessages(['photo' => 'The photo could not be saved.']);
        }
        try {
            $oldPhoto = DB::transaction(function () use ($table, $id, $data, $photo) {
                if ($photo) {
                    $data['photo_path'] = $photo;
                }
                if ($id === null) {
                    DB::table($table)->insert($data + ['created_at' => now()]);
                    return null;
                }
                $record = DB::table($table)->where('id', $id)->lockForUpdate()->first();
                abort_unless($record, 404);
                DB::table($table)->where('id', $id)->update($data);

                return $photo ? $record->photo_path : null;
            });
        } catch (Throwable $exception) {
            if ($photo) {
                Storage::disk('local')->delete($photo);
            }
            if ($exception instanceof UniqueConstraintViolationException && $kind === 'screens') {
                throw ValidationException::withMessages(['screen_code' => 'This screen code is already in use.']);
            }
            throw $exception;
        }
        if ($oldPhoto) {
            Storage::disk('local')->delete($oldPhoto);
        }

        return redirect()->route('outreach-dashboard.section', $kind)->with('status', 'Record saved.');
    }

    public function photo(int $id)
    {
        $path = DB::table('outreach_screens')->where('id', $id)->value('photo_path');
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    private function table(string $kind): string
    {
        return match ($kind) {
            'screens' => 'outreach_screens',
            'campaigns' => 'outreach_campaigns',
            'advertisements' => 'outreach_advertisements',
            default => abort(404),
        };
    }

    private function statuses(string $kind): array
    {
        return match ($kind) {
            'campaigns' => self::CAMPAIGN_STATUSES,
            'screens' => self::SCREEN_STATUSES,
            default => self::RECORD_STATUSES,
        };
    }
}
