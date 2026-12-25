<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $sale->invoice_number ?? $sale->order_number }}</title>
    <style>
        @page { margin: 38pt 40pt; }
        body { margin: 0; font-family: DejaVu Sans, sans-serif; font-size: 10pt; color: #17233a; }
        table { width: 100%; border-collapse: collapse; }
        p { margin: 4pt 0; }
        h1 { font-size: 25pt; letter-spacing: 1pt; margin: 0 0 5pt; }
        .header { border-top: 5pt solid #d8192a; border-bottom: 1pt solid #dfe5ee; }
        .header td { padding: 16pt 0; vertical-align: top; }
        .logo { width: 150pt; }
        .muted { color: #506078; font-size: 9pt; }
        .right { text-align: right; }
        .badge { display: inline-block; background: #eef2f7; padding: 4pt 9pt; border-radius: 4pt; font-size: 9pt; font-weight: bold; }
        .badge-paid { background: #e7f8ee; color: #116a3b; }
        .badge-partial { background: #fff1dc; color: #865000; }
        .badge-pending, .badge-cancelled { background: #fdebef; color: #a81d2b; }
        .blocks { margin-top: 18pt; table-layout: fixed; }
        .blocks > tbody > tr > td { vertical-align: top; }
        .panel { background: #f6f8fb; border: 1pt solid #e4e9f1; padding: 11pt 12pt; }
        .label { margin: 0 0 7pt; color: #54647c; font-size: 8pt; font-weight: bold; letter-spacing: .6pt; text-transform: uppercase; }
        .customer { font-size: 13pt; font-weight: bold; overflow-wrap: break-word; }
        .metadata td { padding: 3pt 0; overflow-wrap: break-word; }
        .metadata td:first-child { width: 43%; color: #506078; }
        .metadata td:last-child { font-weight: bold; }
        .items { margin-top: 22pt; table-layout: fixed; }
        .items th { background: #18263c; color: white; font-size: 9pt; }
        .items th, .items td { padding: 10pt 8pt; text-align: left; }
        .items td { border-bottom: 1pt solid #e4e9f1; overflow-wrap: break-word; }
        .items .right { text-align: right; }
        .items .amount { font-weight: bold; }
        .settlement { margin-top: 16pt; }
        .settlement > tbody > tr > td { vertical-align: top; }
        .amounts td { padding: 8pt 10pt; border-bottom: 1pt solid #e4e9f1; }
        .amounts .total { font-weight: bold; }
        .amounts .balance td { background: #18263c; color: #fff; border-bottom: 0; font-weight: bold; }
        .footer { margin-top: 25pt; padding-top: 10pt; border-top: 1pt solid #dfe5ee; }
    </style>
</head>
<body>
@php
    use App\Models\ScreenSale;

    $invoiceNumber = $sale->invoice_number ?? $sale->order_number;
    $status = $sale->order_status === 'Cancelled' ? 'Cancelled' : $sale->payment_status;
@endphp
    <table class="header" role="presentation">
        <tr>
            <td>
                @if ($invoiceLogo)
                    <img class="logo" src="{{ $invoiceLogo }}" alt="TheLocAds">
                @else
                    <strong style="font-size:19pt;color:#d8192a">TheLocAds</strong>
                @endif
                <p class="muted">Noida, Uttar Pradesh, India</p>
            </td>
            <td class="right">
                <h1>INVOICE</h1>
                <p class="muted">Sales invoice · INR</p>
                <span class="badge badge-{{ strtolower($status) }}">{{ $status }}</span>
            </td>
        </tr>
    </table>

    <table class="blocks" role="presentation">
        <tbody><tr>
            <td style="width:47%">
                <div class="panel">
                    <p class="label">Bill To</p>
                    <p class="customer">{{ $sale->customer }}</p>
                </div>
            </td>
            <td style="width:4%"></td>
            <td style="width:49%">
                <div class="panel">
                    <p class="label">Invoice Details</p>
                    <table class="metadata" role="presentation">
                        <tr><td>Invoice No.</td><td>{{ $invoiceNumber }}</td></tr>
                        <tr><td>Order No.</td><td>{{ $sale->order_number }}</td></tr>
                        <tr><td>Sale Date</td><td>{{ $sale->sale_date->format('d M Y') }}</td></tr>
                    </table>
                </div>
            </td>
        </tr></tbody>
    </table>

    <table class="items">
        <thead><tr>
            <th scope="col" style="width:7%">#</th><th scope="col" style="width:41%">Item Description</th>
            <th scope="col" class="right" style="width:10%">Qty</th>
            <th scope="col" class="right" style="width:21%">Unit Price</th>
            <th scope="col" class="right" style="width:21%">Amount</th>
        </tr></thead>
        <tbody><tr>
            <td>1</td>
            <td><strong>{{ $sale->product->name }}</strong>@if ($sale->product->sku)<br><span class="muted">SKU {{ $sale->product->sku }}</span>@endif</td>
            <td class="right">{{ $sale->quantity }}</td>
            <td class="right">{{ ScreenSale::money((int) $sale->unit_price_paise) }}</td>
            <td class="right amount">{{ ScreenSale::money($sale->total_paise) }}</td>
        </tr></tbody>
    </table>

    <table class="settlement" role="presentation">
        <tbody><tr>
            <td style="width:49%">
                <p class="label">Order Information</p>
                <p><strong>Order Status</strong> {{ $sale->order_status }}</p>
                @if ($sale->salesman_display_name)
                    <p><strong>Salesman</strong> {{ $sale->salesman_display_name }}</p>
                @endif
            </td>
            <td style="width:51%">
                <table class="amounts">
                    <tbody>
                        <tr class="total"><td>Invoice Total</td><td class="right">{{ ScreenSale::money($sale->total_paise) }}</td></tr>
                        <tr><td>Payment Received</td><td class="right">{{ ScreenSale::money($sale->paid_paise) }}</td></tr>
                        <tr class="balance"><td>Balance Due</td><td class="right">{{ ScreenSale::money($sale->total_paise - $sale->paid_paise) }}</td></tr>
                    </tbody>
                </table>
            </td>
        </tr></tbody>
    </table>

    <div class="footer muted">
        <p><strong>TheLocAds</strong> &nbsp; | &nbsp; thelocads.com &nbsp; | &nbsp; info@thelocads.com &nbsp; | &nbsp; +91 9911916600</p>
    </div>
</body>
</html>