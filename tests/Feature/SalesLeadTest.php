<?php

namespace Tests\Feature;

use App\Models\SalesLead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesLeadTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_leads_are_managed_from_the_authenticated_dashboard(): void
    {
        if (!\Illuminate\Support\Facades\Route::has('sales.index')) {
            $this->markTestSkipped('Sales Management is temporarily disabled.');
        }

        $this->get(route('sales.index'))->assertRedirect(route('login'));
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->get(route('sales.create'))->assertOk()->assertSeeText('Assignment & Status')->assertSeeText('Requirement Details');
        $data = [
            'name' => 'Example Lead', 'lead_date' => '2026-04-10', 'stage' => 'Demo',
            'priority' => 'High', 'source' => 'Website', 'platform' => 'Google Ads',
            'assigned_to' => $user->id, 'phone' => '9876543210', 'phone_country_code' => '+91',
            'product_interest' => 'Digital Signage', 'email' => 'lead@example.com',
            'follow_up_date' => '2026-12-28', 'follow_up_time' => '10:30',
        ];
        $this->post(route('sales.store'), $data)->assertRedirect(route('sales.index'));
        $lead = SalesLead::query()->sole();
        $this->assertSame('lead@example.com', $lead->email);
        $this->assertSame('Digital Signage', $lead->product_interest);
        $this->assertSame('2026-12-28', $lead->follow_up_date);
        $this->get(route('sales.dashboard', ['year' => 2026]))
            ->assertOk()->assertSeeText('Lead Source Breakdown')->assertSeeText('Website')
            ->assertSeeText($lead->name)->assertDontSeeText('Quarterly summary');
        $this->get(route('sales.index', ['stage' => 'Demo', 'assignment' => 'mine', 'q' => 'LD-'.$lead->id]))
            ->assertOk()->assertSeeText('All Leads')->assertSeeText($lead->name);
        $this->get(route('sales.edit', $lead))->assertOk();
        $this->put(route('sales.update', $lead), array_replace($data, ['stage' => 'Close']))
            ->assertRedirect(route('sales.index'));
        $this->assertDatabaseHas('sales_leads', ['id' => $lead->id, 'stage' => 'Close']);
    }
}
