<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Enquiry\StoreEnquiryRequest;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class EnquiryController extends Controller
{
    public function index(): View
    {
        $enquiries = Enquiry::query()
            ->where('source_page', '!=', 'Software License Form')
            ->latest()
            ->get()
            ->map(fn (Enquiry $enquiry) => [
                'id' => $enquiry->id,
                'first_name' => $enquiry->first_name,
                'last_name' => $enquiry->last_name,
                'email' => $enquiry->email,
                'company_name' => $enquiry->company_name,
                'message' => $enquiry->message,
                'feedback_remark' => $enquiry->feedback_remark,
                'enquiry_type' => $enquiry->enquiry_type,
                'source_page' => $enquiry->source_page,
                'product_category' => $enquiry->product_category,
                'product_name' => $enquiry->product_name,
                'created_at' => optional($enquiry->created_at)->format('d M Y, h:i A'),
            ])
            ->values()
            ->all();

        $stats = [
            'total' => count($enquiries),
            'sell' => count(array_filter($enquiries, fn (array $enquiry) => $enquiry['enquiry_type'] === 'sell')),
            'rent' => count(array_filter($enquiries, fn (array $enquiry) => $enquiry['enquiry_type'] === 'rent')),
            'ticket' => count(array_filter($enquiries, fn (array $enquiry) => $enquiry['enquiry_type'] === 'ticket')),
        ];

        $sources = array_values(array_unique(array_filter(array_map(
            fn (array $enquiry) => $enquiry['source_page'],
            $enquiries
        ))));
        sort($sources);

        return view('admin.enquiries.index', [
            'enquiries' => $enquiries,
            'stats' => $stats,
            'sources' => $sources,
        ]);
    }

    public function licence(): View
    {
        $licenceEnquiries = Enquiry::query()
            ->where('source_page', 'Software License Form')
            ->latest()
            ->get()
            ->map(function (Enquiry $enquiry) {
                $message = (string) $enquiry->message;
                preg_match('/Mobile:\s*(.+)/i', $message, $mobileMatch);

                return [
                    'id' => $enquiry->id,
                    'first_name' => $enquiry->first_name,
                    'last_name' => $enquiry->last_name,
                    'name' => trim($enquiry->first_name . ' ' . $enquiry->last_name),
                    'email' => $enquiry->email,
                    'mobile' => trim($mobileMatch[1] ?? ''),
                    'location' => $enquiry->company_name ?: 'Not shared',
                    'product_name' => $enquiry->product_name ?: 'Software License',
                    'message' => $enquiry->message,
                    'feedback_remark' => $enquiry->feedback_remark ?? '',
                    'created_at' => optional($enquiry->created_at)->format('d M Y, h:i A'),
                ];
            })
            ->values()
            ->all();

        return view('admin.licence.index', [
            'licenceEnquiries' => $licenceEnquiries,
        ]);
    }

    public function store(StoreEnquiryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (isset($data['enquiry_type'])) {
            $enquiryType = $data['enquiry_type'];
            unset($data['enquiry_type']);

            Enquiry::query()->create($data + ['enquiry_type' => $enquiryType]);
        } else {
            foreach ($this->detectEnquiryTypes($data['message']) as $enquiryType) {
                Enquiry::query()->create($data + ['enquiry_type' => $enquiryType]);
            }
        }

        if ($data['source_page'] === 'Blog Newsletter') {
            $this->notifyNewsletterSubscription($data);
        }

        return back()->with('contact_success', true);
    }

    public function storeLeadCapture(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('leadCapture', [
            'name' => ['required', 'string', 'max:150'],
            'mobile' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'product_name' => ['nullable', 'string', 'max:255'],
            'product_slug' => ['nullable', 'string', 'max:255'],
            'redirect_to' => ['nullable', 'url', 'max:2000'],
            'response_type' => ['nullable', 'in:message,redirect'],
        ]);

        $nameParts = preg_split('/\s+/', trim($data['name'])) ?: [];
        $firstName = array_shift($nameParts) ?: $data['name'];
        $lastName = trim(implode(' ', $nameParts)) ?: 'Lead';
        $mobileDigits = preg_replace('/\D+/', '', $data['mobile']) ?: Str::random(8);

        $productLine = !empty($data['product_name'])
            ? "\nProduct: {$data['product_name']}"
            : '';

        Enquiry::query()->create([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $data['email'] ?? 'lead-' . $mobileDigits . '@thelocads.local',
            'company_name' => $data['location'],
            'message' => "Lead capture popup enquiry.\nMobile: {$data['mobile']}\nLocation: {$data['location']}{$productLine}",
            'enquiry_type' => 'sell',
            'source_page' => !empty($data['product_slug']) ? 'Software License Form' : 'Lead Popup',
            'product_category' => !empty($data['product_slug']) ? 'Software' : null,
            'product_name' => $data['product_name'] ?? null,
        ]);

        if (($data['response_type'] ?? null) === 'redirect' && !empty($data['redirect_to']) && str_starts_with($data['redirect_to'], url('/'))) {
            return redirect()->to($data['redirect_to'])->with('lead_capture_success', true);
        }

        if (($data['response_type'] ?? null) === 'message') {
            return back()->with('software_license_lead_success', true);
        }

        return back()->with('lead_capture_success', true);
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'feedback_remark' => ['nullable', 'string', 'max:2000'],
            'source_page' => ['required', 'string', 'max:50'],
            'enquiry_type' => ['required', Rule::in(['product', 'franchise', 'demo', 'sell', 'rent', 'ticket'])],
        ]);

        $enquiry->update($data);

        return redirect()
            ->route('enquiries.index', $request->only(['type', 'source']))
            ->with('enquiry_updated', true);
    }

    public function updateLicence(Request $request, Enquiry $enquiry): RedirectResponse
    {
        abort_unless($enquiry->source_page === 'Software License Form', 404);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'mobile' => ['nullable', 'string', 'max:30'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'product_name' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
            'feedback_remark' => ['nullable', 'string', 'max:2000'],
        ]);

        $enquiry->update([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'company_name' => $data['company_name'] ?? null,
            'product_name' => $data['product_name'] ?? null,
            'message' => $this->syncLicenceMessage($enquiry->message, $data['message'] ?? '', $data['mobile'] ?? ''),
            'feedback_remark' => $data['feedback_remark'] ?? null,
        ]);

        return redirect()
            ->route('licence.index')
            ->with('enquiry_updated', true);
    }

    private function notifyNewsletterSubscription(array $data): void
    {
        try {
            Mail::raw(
                "New newsletter subscription received.\n\nEmail: {$data['email']}\nSource: {$data['source_page']}",
                function ($message) use ($data) {
                    $message
                        ->to('info@thelocads.com')
                        ->replyTo($data['email'])
                        ->subject('New Newsletter Subscription - The Locads');
                }
            );
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    private function detectEnquiryTypes(string $message): array
    {
        $normalized = strtolower($message);
        $detectedTypes = [];

        if ($this->containsAny($normalized, ['ticket', 'support ticket', 'service ticket'])) {
            $detectedTypes[] = 'ticket';
        }

        if ($this->containsAny($normalized, ['rent enquiry', 'for rent', 'rental enquiry', 'rental', 'rent'])) {
            $detectedTypes[] = 'rent';
        }

        if ($this->containsAny($normalized, ['sell enquiry', 'for sale', 'sale enquiry', 'sell', 'sale', 'buy', 'purchase'])) {
            $detectedTypes[] = 'sell';
        }

        return $detectedTypes !== [] ? array_values(array_unique($detectedTypes)) : ['sell'];
    }

    private function containsAny(string $message, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($message, $needle)) {
                return true;
            }
        }

        return false;
    }

    private function syncLicenceMessage(string $originalMessage, string $updatedMessage, string $mobile): string
    {
        $message = trim($updatedMessage) !== '' ? trim($updatedMessage) : trim($originalMessage);

        if ($mobile !== '') {
            if (preg_match('/^Mobile:\s*.*$/im', $message)) {
                $message = preg_replace('/^Mobile:\s*.*$/im', 'Mobile: ' . $mobile, $message) ?? $message;
            } else {
                $message .= ($message !== '' ? "\n" : '') . 'Mobile: ' . $mobile;
            }
        }

        return $message;
    }
}
