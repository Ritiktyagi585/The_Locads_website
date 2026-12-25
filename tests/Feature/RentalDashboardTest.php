<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\RentalOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_rental_orders_appear_on_the_dashboard_and_can_be_returned(): void
    {
        $this->get(route('rentals.dashboard'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $product = Product::create([
            'type' => 'rent', 'name' => 'Rental Display', 'slug' => 'rental-display',
            'category' => 'Displays', 'short_description' => 'Test display',
        ]);
        $today = now('Asia/Kolkata')->startOfDay();
        $this->get(route('rentals.create'))->assertOk()->assertSeeText($product->name);
        $this->post(route('rentals.store'), [
            'product_id' => $product->id, 'customer' => 'Mall Company', 'serial_number' => 'SN-TEST',
            'starts_on' => $today->toDateString(), 'due_on' => $today->copy()->addDays(2)->toDateString(),
        ])->assertSessionHasNoErrors()->assertRedirect(route('rentals.section', 'orders'));
        $rental = RentalOrder::query()->sole();
        $this->get(route('rentals.dashboard'))->assertOk()->assertSeeText('Upcoming Returns')->assertSeeText('Mall Company');
        $this->get(route('rentals.section', ['section' => 'orders', 'q' => 'SN-TEST']))->assertOk()->assertSeeText($rental->rental_number);
        $this->get(route('rentals.calendar'))->assertOk()->assertSeeText($rental->rental_number);
        $this->get(route('rentals.edit', $rental))->assertOk()->assertSeeText('Record Return');
        $this->post(route('rentals.return', $rental), ['returned_on' => $today->toDateString()])->assertSessionHasNoErrors();
        $this->assertSame('completed', $rental->fresh()->rental_status);
        $this->get(route('rentals.section', ['section' => 'returns', 'status' => 'completed']))->assertOk()->assertSeeText('Mall Company');
    }
}
