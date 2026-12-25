<?php

namespace App\Http\Controllers\Admin\Outreach;

use App\Http\Controllers\Controller;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Support\ExcelWorkbook;

class OutreachRevenueController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'location' => ['nullable', 'string', 'max:255'],
            'screen' => ['nullable', 'integer', 'min:1'],
            'campaign' => ['nullable', 'integer', 'min:1'],
        ]);
        $month = now('Asia/Kolkata')->startOfMonth();
        if (isset($filters['month'])) {
            $month = Carbon::createFromFormat('!Y-m', $filters['month'], 'Asia/Kolkata');
        } elseif ($request->query('period') === 'previous') {
            $month->subMonth();
        }

        $screens = DB::table('outreach_screens as screens')
            ->when(isset($filters['location']), fn ($query) => $query->where('screens.location', $filters['location']))
            ->when(isset($filters['screen']), fn ($query) => $query->where('screens.id', $filters['screen']));
        $ads = DB::table('outreach_advertisements as ads')->joinSub(clone $screens, 'screens', fn ($join) => $join->on('ads.screen_id', '=', 'screens.id'))
            ->leftJoin('outreach_campaigns as campaigns', 'ads.campaign_id', '=', 'campaigns.id')
            ->when(isset($filters['campaign']), fn ($query) => $query->where('ads.campaign_id', $filters['campaign']));
        $search = trim($request->string('q')->limit(100, '')->value());
        if ($search !== '') {
            $ads->where(fn ($query) => $query->where('screens.name', 'like', '%'.$search.'%')
                ->orWhere('screens.location', 'like', '%'.$search.'%')->orWhere('campaigns.name', 'like', '%'.$search.'%'));
        }
        $records = $this->monthRecords(clone $ads, $month);
        if ($request->query('export') === 'excel') {
            return $this->export($request);
        }

        $current = $this->totals(clone $records);
        $previous = $this->totals($this->monthRecords(clone $ads, $month->copy()->subMonth()));
        $cards = [
            ['Total Revenue', $current['total'], $previous['total']],
            ['Billed Revenue', $current['billed'], $previous['billed']],
            ['Pending Revenue', $current['pending'], $previous['pending']],
            ['Total Screens', isset($filters['campaign']) || $search !== '' ? (clone $ads)->distinct()->count('ads.screen_id') : $screens->count(), null],
            ['Active Ads', (clone $ads)->where('ads.status', 'Active')->count(), null],
        ];
        $days = (clone $records)->select('ads.revenue_date')->selectRaw('SUM(ads.revenue_paise) AS revenue')
            ->groupBy('ads.revenue_date')->pluck('revenue', 'revenue_date');
        $trend = [];
        for ($day = 1; $day <= $month->daysInMonth; $day++) {
            $date = $month->copy()->day($day);
            $trend[$date->format('j M')] = (int) ($days[$date->toDateString()] ?? 0);
        }

        $screenRows = (clone $records)->select('screens.id', 'screens.name', 'screens.location')
            ->selectRaw('COUNT(*) AS ads_count, SUM(ads.revenue_paise) AS revenue')
            ->groupBy('screens.id', 'screens.name', 'screens.location')->orderByDesc('revenue')->orderBy('screens.id');
        $campaignRows = (clone $records)->whereNotNull('ads.campaign_id')
            ->select('campaigns.id', 'campaigns.name', 'campaigns.start_date', 'campaigns.end_date')
            ->selectRaw('COUNT(*) AS ads_count, COUNT(DISTINCT ads.screen_id) AS screens_count, SUM(ads.revenue_paise) AS revenue')
            ->groupBy('campaigns.id', 'campaigns.name', 'campaigns.start_date', 'campaigns.end_date')->orderByDesc('revenue')->orderBy('campaigns.id');
        $locations = (clone $records)->select('screens.location')->selectRaw('SUM(ads.revenue_paise) AS revenue')
            ->groupBy('screens.location')->orderByDesc('revenue')->orderBy('screens.location')->limit(5)->pluck('revenue', 'location');

        return view('admin.legacy.outreach.revenue', [
            'month' => $month, 'cards' => $cards, 'trend' => $trend, 'locations' => $locations,
            'total' => $current['total'],
            'screenRows' => $request->query('details') === 'screens' ? $screenRows->paginate(15)->withQueryString() : $screenRows->limit(5)->get(),
            'campaignRows' => $request->query('details') === 'campaigns' ? $campaignRows->paginate(15)->withQueryString() : $campaignRows->limit(5)->get(),
            'locationOptions' => DB::table('outreach_screens')->distinct()->orderBy('location')->pluck('location'),
            'screenOptions' => DB::table('outreach_screens')->orderBy('name')->pluck('name', 'id'),
            'campaignOptions' => DB::table('outreach_campaigns')->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    private function monthRecords(Builder $ads, Carbon $month): Builder
    {
        return $ads->where('ads.revenue_paise', '>', 0)
            ->whereBetween('ads.revenue_date', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()]);
    }

    private function totals(Builder $records): array
    {
        $totals = $records->selectRaw('COALESCE(SUM(ads.revenue_paise), 0) AS total, COALESCE(SUM(CASE WHEN ads.is_billed = 1 THEN ads.revenue_paise ELSE 0 END), 0) AS billed')->first();

        return ['total' => (int) $totals->total, 'billed' => (int) $totals->billed, 'pending' => (int) ($totals->total - $totals->billed)];
    }

    public function export(Request $request)
    {
        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'], 'location' => ['nullable', 'string', 'max:255'],
            'screen' => ['nullable', 'integer', 'min:1'], 'campaign' => ['nullable', 'integer', 'min:1'],
        ]);
        $month = isset($filters['month']) ? Carbon::createFromFormat('!Y-m', $filters['month'], 'Asia/Kolkata') : now('Asia/Kolkata')->startOfMonth();
        if (!isset($filters['month']) && $request->query('period') === 'previous') {
            $month->subMonth();
        }
        $screens = DB::table('outreach_screens as screens')
            ->when(isset($filters['location']), fn ($query) => $query->where('screens.location', $filters['location']))
            ->when(isset($filters['screen']), fn ($query) => $query->where('screens.id', $filters['screen']));
        $ads = DB::table('outreach_advertisements as ads')->joinSub(clone $screens, 'screens', fn ($join) => $join->on('ads.screen_id', '=', 'screens.id'))
            ->leftJoin('outreach_campaigns as campaigns', 'ads.campaign_id', '=', 'campaigns.id')
            ->when(isset($filters['campaign']), fn ($query) => $query->where('ads.campaign_id', $filters['campaign']));
        $search = trim($request->string('q')->limit(100, '')->value());
        if ($search !== '') {
            $ads->where(fn ($query) => $query->where('screens.name', 'like', '%'.$search.'%')
                ->orWhere('screens.location', 'like', '%'.$search.'%')->orWhere('campaigns.name', 'like', '%'.$search.'%'));
        }
        $records = $this->monthRecords($ads, $month)->select('ads.*', 'screens.name as screen_name', 'screens.location', 'campaigns.name as campaign_name')
            ->orderBy('ads.revenue_date')->orderBy('ads.id')->lazy(200);
        $rows = (static function () use ($records) {
            foreach ($records as $row) {
                yield [$row->revenue_date, $row->name, $row->screen_name, $row->location, $row->campaign_name,
                    $row->is_billed ? 'Billed' : 'Pending', number_format($row->revenue_paise / 100, 2, '.', '')];
            }
        })();

        return ExcelWorkbook::download('outreach-revenue-'.now('Asia/Kolkata')->format('Y-m-d'), 'Revenue',
            ['Revenue Date', 'Advertisement', 'Screen', 'Location', 'Campaign', 'Billing Status', 'Revenue (INR)'], $rows);
    }
}
