<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $enquiry ? 'Enquiry #' . $enquiry->id : 'Enquiries Report' }} | TheLocAds</title>
    <style>
        @page { margin: 32px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; color: #101828; }
        h1 { font-size: 22px; margin: 4px 0; }
        h2 { font-size: 13px; margin: 18px 0 6px; }
        .brand { color: #b91c1c; font-weight: bold; }
        .muted { color: #475569; margin: 0 0 16px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 7px; text-align: left; vertical-align: top; overflow-wrap: break-word; }
        th { background: #f1f5f9; }
        thead { display: table-header-group; }
        .detail th { width: 26%; }
        .message { white-space: pre-wrap; overflow-wrap: break-word; }
    </style>
</head>
<body>
    <div class="brand">TheLocAds CRM</div>
    <h1>{{ $enquiry ? 'Enquiry #' . $enquiry->id : 'Enquiries Report' }}</h1>
    <p class="muted">{{ $enquiry ? 'Enquiry details' : $records->count() . ' matching enquiries' }}</p>

    @if ($enquiry)
        <table class="detail">
            @foreach ([
                'Customer' => trim($enquiry->first_name . ' ' . $enquiry->last_name),
                'Email' => $enquiry->email,
                'Company' => $enquiry->company_name,
                'Type' => $enquiry->enquiry_type === 'rent' ? 'Rental' : ucfirst($enquiry->enquiry_type),
                'Source' => $enquiry->source_page,
                'Product' => $enquiry->product_name,
                'Category' => $enquiry->product_category,
                'Received' => $enquiry->created_at?->format('d M Y, h:i A'),
            ] as $label => $value)
                <tr><th>{{ $label }}</th><td>{{ $value ?: '—' }}</td></tr>
            @endforeach
        </table>
        <h2>Message</h2>
        <div class="message">{{ $enquiry->message ?: '—' }}</div>
        <h2>Response / Solution</h2>
        <div class="message">{{ $enquiry->feedback_remark ?: '—' }}</div>
    @else
        <table>
            <thead>
                <tr><th>Customer / Company</th><th>Email</th><th>Type</th><th>Source</th><th>Product / Category</th><th>Received</th></tr>
            </thead>
            <tbody>
                @forelse ($records as $item)
                    <tr>
                        <td>{{ trim($item->first_name . ' ' . $item->last_name) }}<br>{{ $item->company_name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->enquiry_type === 'rent' ? 'Rental' : ucfirst($item->enquiry_type) }}</td>
                        <td>{{ $item->source_page }}</td>
                        <td>{{ $item->product_name ?: '—' }}<br>{{ $item->product_category }}</td>
                        <td>{{ $item->created_at?->format('d M Y, h:i A') ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">No enquiries match the selected filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif
</body>
</html>
