<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ScreenSale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ScreenSalesTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_dashboard_reflects_recorded_orders_and_payments(): void
    {
        $this->get(route('screen-sales.dashboard'))->assertRedirect(route('login'));
        $salesman = User::factory()->create(['name' => 'Assigned Salesman']);
        $this->actingAs($salesman);
        $product = Product::create([
            'type' => 'sale', 'name' => 'Sales Display', 'slug' => 'sales-display',
            'category' => 'Displays', 'short_description' => 'Test screen',
        ]);
        $this->get(route('screen-sales.dashboard'))->assertOk()->assertSeeText('No sales orders found.');
        $this->get(route('screen-sales.create'))->assertOk()->assertSeeText($product->name);

        $order = [
            'request_token' => (string) Str::uuid(), 'product_id' => $product->id,
            'customer' => 'Retail Company', 'quantity' => 2, 'unit_price' => '625000.25',
            'payment_received' => '250000', 'sale_date' => now('Asia/Kolkata')->toDateString(),
            'method' => 'UPI', 'payment_date' => now('Asia/Kolkata')->toDateString(),
            'allocation' => 'sales', 'invoice_number' => 'INV-SALES-01',
        ];
        $this->post(route('screen-sales.store'), $order)->assertSessionHasNoErrors();
        $sale = ScreenSale::query()->sole();
        $this->post(route('screen-sales.store'), $order)->assertRedirect(route('screen-sales.show', $sale));
        $this->assertDatabaseCount('screen_sales', 1);
        $this->get(route('screen-sales.dashboard'))->assertOk()->assertSeeText('₹12,50,000.50')->assertSeeText('Partial');
        $this->get(route('screen-sales.invoices', ['q' => 'INV-SALES-01']))
            ->assertRedirect(route('screen-sales.index', ['invoice' => 'yes', 'period' => 'all', 'q' => 'INV-SALES-01']));
        $this->get(route('screen-sales.index', ['invoice' => 'yes', 'q' => 'INV-SALES-01']))
            ->assertOk()->assertSeeText('Retail Company')->assertSeeText('Partial');
        $this->patch(route('screen-sales.update-order', $sale), [
            'invoice_number' => 'INV-SALES-02', 'salesman_id' => $salesman->id,
        ])->assertRedirect();
        $this->assertSame('INV-SALES-02', $sale->fresh()->invoice_number);
        $this->assertTrue($sale->fresh()->salesman->is($salesman));
        $this->get(route('screen-sales.index'))->assertOk()->assertSeeText($salesman->name);
        $this->get(route('screen-sales.edit', $sale))->assertOk()
            ->assertSeeText('Edit Sale')->assertSee('name="salesman_name"', false);
        $this->put(route('screen-sales.update', $sale), array_replace($order, [
            'invoice_number' => 'INV-SALES-02', 'salesman_name' => 'Manual Salesman',
            'quantity' => 1, 'unit_price' => '1250000.50', 'previous_paid_paise' => 25000000,
        ]))->assertSessionHasNoErrors()->assertRedirect(route('screen-sales.index'));
        $this->assertDatabaseHas('screen_sales', [
            'id' => $sale->id, 'quantity' => 1, 'total_paise' => 125000050,
            'salesman_name' => 'Manual Salesman', 'salesman_id' => null,
        ]);
        $this->get(route('screen-sales.index'))->assertOk()->assertSeeText('Manual Salesman');
        $invoice = $this->get(route('screen-sales.download-invoice', $sale));
        $invoice->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertDownload('invoice-'.$sale->order_number.'.pdf');
        $this->assertStringStartsWith('%PDF-', $invoice->getContent());
        $export = $this->get(route('screen-sales.index', ['export' => 'csv', 'tab' => 'partial']));
        $export->assertOk()->assertDownload('sales.csv');
        $this->assertStringContainsString('INV-SALES-02', $export->streamedContent());
        $this->get(route('screen-sales.show', $sale))->assertOk()->assertSeeText('Record Payment');

        $payment = ['payment_received' => '1000000.50', 'previous_paid_paise' => 25000000];
        $this->post(route('screen-sales.record-payment', $sale), $payment)->assertRedirect(route('screen-sales.show', $sale));
        $this->post(route('screen-sales.record-payment', $sale), $payment)->assertSessionHasErrors('payment_received');
        $this->assertSame('Paid', $sale->fresh()->payment_status);
        $this->patch(route('screen-sales.update-order', $sale), ['invoice_number' => 'INV-SALES-02', 'order_status' => 'Cancelled'])->assertRedirect();
        $this->get(route('screen-sales.index', ['tab' => 'cancelled']))->assertOk()->assertSeeText('Retail Company');
        $this->get(route('screen-sales.index', ['tab' => 'paid']))->assertOk()->assertDontSeeText('Retail Company');
        $this->get(route('screen-sales.payments', ['q' => 'REC-0001', 'method' => 'UPI']))
            ->assertOk()->assertSeeText('Payment Trend')->assertSeeText('REC-0001')->assertSeeText('Retail Company');
        $payments = $this->get(route('screen-sales.payments', ['export' => 'csv', 'q' => 'REC-0001']));
        $payments->assertOk()->assertDownload('payments.csv');
        $this->assertStringContainsString('UPI', $payments->streamedContent());
        $this->post(route('screen-sales.record-payment', $sale), [
            'kind' => 'refund', 'payment_received' => '500', 'previous_paid_paise' => 125000050,
            'method' => 'Bank Transfer', 'payment_date' => now('Asia/Kolkata')->toDateString(),
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->get(route('screen-sales.payments', ['tab' => 'refunded']))
            ->assertOk()->assertSeeText('REC-0003')->assertSeeText('-₹500');
    }
}
