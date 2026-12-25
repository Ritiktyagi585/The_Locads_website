<?php

namespace Tests\Feature;

use App\Models\OutreachEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OutreachTest extends TestCase
{
    use RefreshDatabase;

    public function test_rental_entries_can_be_managed_separately_from_outreach(): void
    {
        if (!\Illuminate\Support\Facades\Route::has('rental-model.index')) {
            $this->markTestSkipped('Rental Model is temporarily disabled.');
        }

        $path = '/dashboard/rental-model';
        $this->get($path)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get($path)
            ->assertOk()->assertSeeText('Rental Model')->assertSeeText('Remarks');
        $this->get($path . '/create')->assertOk()->assertSeeText('Add Rental Entry');

        $data = ['name' => 'Rental Customer', 'date' => '2026-12-14', 'rent' => '1250.50', 'status' => 'Active'];
        $this->post($path, $data)->assertRedirect($path)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('rental_entries', $data);
        $this->assertDatabaseCount('outreach_entries', 0);

        $entry = \App\Models\RentalEntry::query()->sole();
        $entryPath = $path . '/' . $entry->id;
        $this->get($entryPath . '/edit')->assertOk()->assertSee('1250.50');
        $this->put($entryPath, array_replace($data, ['status' => 'Inactive']))
            ->assertRedirect($path)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('rental_entries', ['id' => $entry->id, 'status' => 'Inactive']);
        $this->delete($entryPath)->assertRedirect($path);
        $this->assertDatabaseCount('rental_entries', 0);
    }

    public function test_an_authenticated_admin_can_add_and_edit_an_outreach_entry(): void
    {
        if (!\Illuminate\Support\Facades\Route::has('outreach.index')) {
            $this->markTestSkipped('Outreach is temporarily disabled.');
        }

        $path = '/dashboard/outreach';
        $this->get($path)->assertRedirect(route('login'));
        $this->post($path, ['name' => 'Guest'])->assertRedirect(route('login'));
        $this->delete($path . '/1')->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())->get($path)
            ->assertOk()->assertSeeText('Outreach')->assertDontSeeText('THELOCADS-OUTREACH-MODEL')->assertDontSee('id="outreach-form"', false);
        $this->get($path . '/create')->assertOk()->assertSeeText('Add Outreach Entry')
            ->assertSee('value="Active"', false)->assertSee('value="Inactive"', false);
        $this->post($path, ['name' => 'Example Customer', 'status' => 'Contacted'])
            ->assertSessionHasErrors('status');
        $this->post($path, ['name' => 'Example Customer', 'number' => '0123456789', 'quantity' => 2])
            ->assertRedirect($path)->assertSessionHasNoErrors();
        $entry = OutreachEntry::query()->sole();
        $this->get($path)->assertOk()->assertSeeText('Actions')
            ->assertSee('aria-label="Edit"', false)
            ->assertSee('aria-label="Delete"', false);
        $this->get($path . '/' . $entry->id . '/edit')->assertOk()->assertSeeText('Edit Outreach Entry');
        $this->put($path . '/' . $entry->id, [
            'name' => $entry->name,
            'number' => $entry->number,
            'status' => 'Active',
            'follow_up' => 'Next Monday',
            'follow_up_status' => 'Pending',
        ])->assertRedirect($path)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('outreach_entries', [
            'id' => $entry->id, 'number' => '0123456789', 'status' => 'Active',
            'follow_up' => 'Next Monday', 'follow_up_status' => 'Pending',
        ]);
        $this->delete($path . '/' . $entry->id)->assertRedirect($path);
        $this->assertDatabaseMissing('outreach_entries', ['id' => $entry->id]);
    }
}
