<?php

namespace App\Http\Controllers\Admin\Lead;

use App\Http\Controllers\Controller;
use App\Models\SalesLead;
use App\Models\Product;
use App\Support\SalesLeadWorkbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class SalesLeadController extends Controller
{
    // Dashboard summary, lead list and Excel export.
    public function dashboard(Request $request)
    {
        $leads = SalesLead::query();
        $total = (clone $leads)->count();
        $assigned = (clone $leads)->where(fn ($query) => $query->whereNotNull('assigned_name')->orWhereNotNull('assigned_to'))->count();
        $cards = [
            'Total Leads' => [$total, []],
            'New Leads' => [(clone $leads)->where('stage', 'New')->count(), ['stage' => 'New']],
            'Assigned' => [$assigned, ['assignment' => 'assigned']],
            'In Progress' => [(clone $leads)->whereIn('stage', ['Contacted', 'Call Back', 'Demo'])->count(), ['stage' => 'progress']],
            'Converted' => [(clone $leads)->where('stage', 'Close')->count(), ['stage' => 'Close']],
            'Demo' => [(clone $leads)->where('stage', 'Demo')->count(), ['stage' => 'Demo']],
            'Closed' => [(clone $leads)->where('stage', 'Closed-Lost')->count(), ['stage' => 'Closed-Lost']],
        ];
        $breakdowns = [];
        foreach (['source', 'platform'] as $field) {
            $breakdowns[$field] = (clone $leads)->select($field)->selectRaw('COUNT(*) as total')
                ->groupBy($field)->orderByDesc('total')->limit(6)->pluck('total', $field);
        }

        $priorityNames = ['High', 'Medium', 'Low', 'Not recorded'];
        $trendForPeriod = static function ($from, $to) use ($leads, $priorityNames) {
            $groups = (clone $leads)->whereBetween('lead_date', [$from, $to])
                ->selectRaw("COALESCE(NULLIF(priority, ''), 'Not recorded') as priority_label, stage, COUNT(*) as total")
                ->groupBy('priority_label', 'stage')->get();
            $priorities = collect($priorityNames)->mapWithKeys(fn ($name) => [
                $name => (int) $groups->where('priority_label', $name)->sum('total'),
            ]);

            return [
                'total' => (int) $groups->sum('total'),
                'priorities' => $priorities,
                'converted' => (int) $groups->where('stage', 'Close')->sum('total'),
                'demos' => (int) $groups->where('stage', 'Demo')->sum('total'),
            ];
        };
        $monthlyTrend = collect();
        $yearStart = now('Asia/Kolkata')->startOfYear();
        foreach (range(0, 11) as $offset) {
            $month = $yearStart->copy()->addMonths($offset);
            $monthlyTrend->put($month->format('M'), $trendForPeriod(
                $month->toDateString(), $month->copy()->endOfMonth()->toDateString(),
            ));
        }
        $quarterlyTrend = collect();
        foreach (range(1, 4) as $quarter) {
            $quarterStart = $yearStart->copy()->addMonths(($quarter - 1) * 3);
            $quarterlyTrend->put('Q'.$quarter, $trendForPeriod(
                $quarterStart->toDateString(), $quarterStart->copy()->addMonths(3)->subDay()->toDateString(),
            ));
        }
        $trendMax = max(1, $monthlyTrend->max('total') ?? 0, $quarterlyTrend->max('total') ?? 0);
        $priorityBreakdown = (clone $leads)->selectRaw("COALESCE(NULLIF(priority, ''), 'Not recorded') as priority_label, COUNT(*) as total")
            ->groupBy('priority_label')->pluck('total', 'priority_label');

        return view('admin.lead-management.dashboard', compact('cards', 'breakdowns', 'total', 'assigned', 'monthlyTrend', 'quarterlyTrend', 'trendMax', 'priorityBreakdown') + $this->leadList($request));
    }

    // Show the All Leads page with its filters.
    public function index(Request $request)
    {
        return view('admin.lead-management.index', ['page' => 'list'] + $this->leadList($request));
    }

    // Download the filtered leads in an Excel-friendly file.
    public function export(Request $request)
    {
        $leads = $this->leadList($request)['exportQuery'];

        return response()->streamDownload(function () use ($leads) {
            $escape = static fn ($value): string => htmlspecialchars((string) ($value ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            echo '<?xml version="1.0" encoding="UTF-8"?>';
            echo '<?mso-application progid="Excel.Sheet"?>';
            echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
            echo '<Worksheet ss:Name="Leads"><Table>';
            $headers = ['S.No.', 'Lead ID', 'Company', 'Create-Date', 'Full-Name', 'Phone', 'City', 'First-Call', 'First-Call-Date', 'Lead Type', 'Source', 'Platform', 'Campaign', 'Created By', 'Assigned To', 'Assignment', 'Priority', 'Sales Stage', 'Remarks'];
            echo '<Row>'.implode('', array_map(static fn ($value) => '<Cell><Data ss:Type="String">'.$escape($value).'</Data></Cell>', $headers)).'</Row>';
            $number = 0;
            foreach ($leads->lazy(500) as $lead) {
                $number++;
                $row = [
                    $number, 'LD-'.str_pad((string) $lead->id, 4, '0', STR_PAD_LEFT),
                    $lead->company, $lead->lead_date?->toDateString() ?? $lead->created_at?->timezone('Asia/Kolkata')->toDateString(),
                    $lead->name, $lead->phone, $lead->city, $lead->first_call,
                    $lead->first_call_date?->toDateString(), $lead->lead_type, $lead->source,
                    $lead->platform, $lead->campaign, $lead->creator?->name,
                    $lead->assigned_name ?: $lead->assignee?->name, ($lead->assigned_name || $lead->assigned_to) ? 'Assigned' : 'Unassigned',
                    $lead->priority, $lead->stage, $lead->remarks,
                ];
                echo '<Row>'.implode('', array_map(static fn ($value) => '<Cell><Data ss:Type="String">'.$escape($value).'</Data></Cell>', $row)).'</Row>';
            }
            echo '</Table></Worksheet></Workbook>';
        }, 'leads-'.now('Asia/Kolkata')->format('Y-m-d').'.xls', ['Content-Type' => 'application/vnd.ms-excel; charset=UTF-8']);
    }

    // Build the filtered lead data used by the dashboard and list page.
    private function leadList(Request $request): array
    {
        $year = $request->integer('year', (int) now()->year);
        $scope = $request->query('scope', 'all');
        $query = SalesLead::query()->with(['assignee:id,name', 'creator:id,name']);
        if ($scope === 'year' && $year >= 1900 && $year <= 9998) {
            $query->whereBetween('lead_date', ["$year-01-01", "$year-12-31"]);
        }
        if ($scope === 'undated') {
            $query->whereNull('lead_date');
        }
        foreach (['priority' => SalesLead::PRIORITIES, 'stage' => SalesLead::STAGES, 'lead_type' => ['Direct', 'Digital']] as $field => $options) {
            $value = $request->query($field);
            if (in_array($value, $options, true)) {
                $query->where($field, $value);
            }
        }
        if ($request->query('stage') === 'progress') {
            $query->whereIn('stage', ['Contacted', 'Call Back', 'Demo']);
        }
        match ($request->query('assignment')) {
            'mine' => $query->where('assigned_to', $request->user()->id),
            'assigned' => $query->where(fn ($assigned) => $assigned->whereNotNull('assigned_name')->orWhereNotNull('assigned_to')),
            'unassigned' => $query->whereNull('assigned_name')->whereNull('assigned_to'),
            default => null,
        };
        $options = [];
        foreach (['source', 'platform', 'lead_type', 'campaign'] as $field) {
            $options[$field] = SalesLead::query()->whereNotNull($field)->distinct()->orderBy($field)->pluck($field);
            $value = $request->query($field);
            if (is_string($value) && $value !== '') {
                $query->where($field, $value);
            }
        }
        $assignee = trim($request->string('assignee')->limit(255, '')->value());
        if ($assignee !== '') {
            $query->where('assigned_name', $assignee);
        }
        $date = $request->validate(['date' => ['nullable', 'date_format:Y-m-d']])['date'] ?? null;
        if ($date !== null) {
            $query->where('lead_date', $date);
        }
        $search = trim($request->string('q')->limit(100, '')->value());
        if ($search !== '') {
            $query->where(function ($match) use ($search) {
                $match->where('name', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('city', 'like', '%'.$search.'%')
                    ->orWhere('company', 'like', '%'.$search.'%')
                    ->orWhere('campaign', 'like', '%'.$search.'%');
                if (preg_match('/^(?:LD-)?0*(\d{1,18})$/i', $search, $id)) {
                    $match->orWhere('id', (int) $id[1]);
                }
            });
        }

        $exportQuery = (clone $query)->with(['assignee:id,name', 'creator:id,name'])->latest('lead_date')->latest('id');

        return [
            'leads' => $query->latest('lead_date')->latest('id')->paginate(25)->withQueryString(),
            'exportQuery' => $exportQuery,
            'year' => $year, 'options' => $options,
            'assignees' => SalesLead::query()->whereNotNull('assigned_name')->where('assigned_name', '!=', '')
                ->distinct()->orderBy('assigned_name')->pluck('assigned_name'),
            'undated' => SalesLead::whereNull('lead_date')->count(),
        ];
    }

    // Open the form for a new lead.
    public function create()
    {
        return $this->leadForm(new SalesLead(['stage' => 'New', 'priority' => 'Medium', 'phone_country_code' => '+91']));
    }

    // Open the form with an existing lead's details.
    public function edit(SalesLead $lead)
    {
        return $this->leadForm($lead);
    }

    // Load the dropdown choices used by both lead forms.
    private function leadForm(SalesLead $lead)
    {
        return view('admin.lead-management.index', [
            'page' => 'form',
            'lead' => $lead,
            'products' => Product::query()->orderBy('name')->pluck('name')->prepend('Digital Signage')->unique(),
            'campaigns' => SalesLead::query()->whereNotNull('campaign')->distinct()->orderBy('campaign')->pluck('campaign'),
            'cities' => SalesLead::query()->whereNotNull('city')->distinct()->orderBy('city')->pluck('city'),
        ]);
    }

    // Validate and save a new lead.
    public function store(Request $request)
    {
        $rules = self::rules();
        foreach (['source', 'platform', 'lead_type', 'assigned_name', 'phone', 'product_interest'] as $field) {
            $rules[$field][0] = 'required';
        }
        SalesLead::create($request->validate($rules) + [
            'created_by' => $request->user()->id,
            'lead_date' => now('Asia/Kolkata')->toDateString(),
        ]);

        return redirect()->route('sales.index')->with('status', 'Sales lead added.');
    }

    // Save changes to an existing lead.
    public function update(Request $request, SalesLead $lead)
    {
        $lead->update($request->validate(self::rules()));

        return redirect()->route('sales.index')->with('status', 'Sales lead updated.');
    }

    // Read and confirm Excel imports.
    public function preview(Request $request)
    {
        $request->session()->forget('sales_import');
        $request->validate(['workbook' => ['required', 'file', 'mimes:xlsx', 'max:4096']]);
        try {
            $preview = SalesLeadWorkbook::read($request->file('workbook')->getPathname());
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['workbook' => $exception->getMessage()]);
        }

        $token = bin2hex(random_bytes(16));
        $request->session()->put('sales_import', ['token' => $token, 'rows' => $preview['rows']]);

        return view('admin.lead-management.index', $preview + compact('token') + ['page' => 'preview']);
    }

    // Read an uploaded workbook and show its preview.
    public function uploadImport(Request $request)
    {
        $request->validate(['workbook' => ['required', 'file', 'mimes:xlsx', 'max:4096']]);
        try {
            $workbook = SalesLeadWorkbook::read($request->file('workbook')->getPathname());
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages(['workbook' => $exception->getMessage()]);
        }

        $inserted = DB::transaction(function () use ($workbook, $request) {
            $inserted = 0;
            foreach ($workbook['rows'] as $row) {
                $lead = SalesLead::firstOrCreate(['import_key' => $row['import_key']], $row + ['created_by' => $request->user()->id]);
                $inserted += (int) $lead->wasRecentlyCreated;
            }

            return $inserted;
        });
        $duplicates = count($workbook['rows']) - $inserted + $workbook['duplicates'];

        return redirect()->route('sales.index')->with('status', "$inserted leads imported. $duplicates duplicate leads skipped.");
    }

    // Save the rows the user confirmed in the preview.
    public function import(Request $request)
    {
        $preview = $request->session()->get('sales_import');
        abort_unless($preview && hash_equals($preview['token'], $request->string('token')->value()), 409);
        $inserted = DB::transaction(function () use ($preview, $request) {
            $inserted = 0;
            foreach ($preview['rows'] as $row) {
                $lead = SalesLead::firstOrCreate(['import_key' => $row['import_key']], $row + ['created_by' => $request->user()->id]);
                $inserted += (int) $lead->wasRecentlyCreated;
            }

            return $inserted;
        });
        $request->session()->forget('sales_import');
        $duplicates = count($preview['rows']) - $inserted;

        return redirect()->route('sales.index')->with('status', "$inserted leads imported. $duplicates previously imported rows skipped.");
    }

    public static function rules(): array
    {
        return [
            'lead_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', 'before_or_equal:9998-12-31'],
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'source' => ['nullable', 'string', 'max:100'],
            'platform' => ['nullable', 'string', 'max:100'],
            'campaign' => ['nullable', 'string', 'max:255'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'assigned_name' => ['nullable', 'string', 'max:255'],
            'lead_type' => ['nullable', Rule::in(['Direct', 'Digital'])],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:255'],
            'first_call' => ['nullable', 'string', 'max:255'],
            'first_call_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', 'before_or_equal:9998-12-31'],
            'priority' => ['nullable', Rule::in(SalesLead::PRIORITIES)],
            'stage' => ['required', Rule::in(SalesLead::STAGES)],
            'remarks' => ['nullable', 'string', 'max:5000'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone_country_code' => ['nullable', 'regex:/^\+[1-9][0-9]{0,3}$/'],
            'product_interest' => ['nullable', 'string', 'max:255'],
            'requirement_details' => ['nullable', 'string', 'max:5000'],
            'origin' => ['nullable', 'string', 'max:100'],
            'referrer' => ['nullable', 'string', 'max:500'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'follow_up_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:1900-01-01'],
            'follow_up_time' => ['nullable', 'date_format:H:i'],
        ];
    }
}
