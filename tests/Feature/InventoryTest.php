<?php

namespace Tests\Feature;

use App\Models\InventoryScreen;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_stock_allocations_and_movements_use_saved_screens(): void
    {
        $this->get(route('inventory.dashboard'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $product = Product::create([
            'type' => 'sale', 'name' => 'Digital Display', 'slug' => 'digital-display',
            'category' => 'Displays', 'short_description' => 'Test screen',
        ]);
        $this->get(route('inventory.dashboard'))->assertOk()->assertSeeText('No screens in stock yet.');
        $this->get(route('inventory.create'))->assertOk()->assertSeeText($product->name);
        $data = ['product_id' => $product->id, 'serial_number' => 'TEST-001'];
        $this->post(route('inventory.store'), $data)->assertRedirect(route('inventory.screens'));
        $this->post(route('inventory.store'), $data)->assertSessionHasErrors('serial_number');
        $screen = InventoryScreen::query()->sole();
        $this->get(route('inventory.screens', ['q' => $screen->code]))->assertOk()->assertSeeText('TEST-001');
        $this->get(route('inventory.show', $screen))->assertOk()->assertSeeText('Screen Allocation');
        $this->patch(route('inventory.update', $screen), [
            'status' => 'rental', 'allocated_to' => 'Mall Campaign',
            'allocation_date' => '2026-12-17', 'release_date' => '2027-01-31',
        ])->assertRedirect();
        $this->patch(route('inventory.update', $screen), ['status' => 'rental'])->assertRedirect();
        $this->assertDatabaseCount('inventory_movements', 2);
        $this->assertSame('rental', $screen->fresh()->status);
        $this->get(route('inventory.screens', ['q' => 'Mall Campaign', 'product' => $product->id, 'from' => '2026-12-16', 'to' => '2026-12-18']))
            ->assertOk()->assertSeeText('Mall Campaign')->assertSeeText('31 Jan 2027');
        $this->get(route('inventory.screens', ['from' => '2026-12-18']))->assertOk()->assertDontSeeText('Mall Campaign');
        $this->get(route('inventory.dashboard'))->assertOk()->assertSeeText($product->name);
        $this->get(route('inventory.movements'))->assertOk()->assertSeeText('Stock In')->assertSeeText('Rental');

        Storage::fake('local');
        $date = now('Asia/Kolkata')->toDateString();
        $receipt = [
            'stock_type' => 'Purchase', 'supplier' => 'Display Supplier', 'invoice_number' => 'INV-101',
            'purchase_date' => $date, 'received_date' => $date,
            'items' => [
                ['product_id' => $product->id, 'unit' => 'Nos', 'quantity' => 2, 'unit_cost' => '12000.50'],
                ['product_id' => $product->id, 'unit' => 'Nos', 'quantity' => 1, 'unit_cost' => '12500'],
            ],
        ];
        $this->post(route('inventory.store'), $receipt + ['document' => UploadedFile::fake()->create('receipt.pdf', 20, 'application/pdf')])
            ->assertSessionHasNoErrors()->assertRedirect(route('inventory.screens'));
        Storage::disk('local')->assertExists(DB::table('inventory_stock_receipts')->value('document_path'));
        $this->post(route('inventory.store'), $receipt)->assertSessionHasErrors('invoice_number');
        $this->assertDatabaseCount('inventory_screens', 4);
        $this->assertDatabaseCount('inventory_stock_lines', 2);
        $this->assertDatabaseCount('inventory_movements', 5);
        $this->get(route('inventory.screens', ['q' => 'INV-101']))->assertOk()->assertSeeText('SCR-0002')->assertDontSeeText('TEST-001');
    }
}
