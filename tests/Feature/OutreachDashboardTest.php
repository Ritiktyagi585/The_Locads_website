<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OutreachDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_outreach_overview_uses_saved_screens_campaigns_and_ad_revenue(): void
    {
        $this->get(route('outreach-dashboard.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $this->get(route('outreach-dashboard.index'))->assertOk()->assertSeeText('Outreach Revenue Trend');
        $this->get(route('outreach-dashboard.create', 'screens'))->assertOk()->assertSeeText('Add Screen');
        $this->post(route('outreach-dashboard.store', 'screens'), [
            'name' => 'Mall Entrance', 'type' => 'Indoor Display', 'location' => 'Noida',
            'amount' => '5000', 'status' => 'Active', 'screen_code' => 'SCR-0015',
            'city' => 'Noida', 'ads_per_loop' => 10, 'salesman' => 'Amit Kumar',
        ])->assertSessionHasNoErrors();
        $today = now('Asia/Kolkata')->toDateString();
        $this->post(route('outreach-dashboard.store', 'campaigns'), [
            'name' => 'Winter Campaign', 'start_date' => $today, 'end_date' => $today, 'status' => 'Running',
        ])->assertSessionHasNoErrors();
        $screen = DB::table('outreach_screens')->first();
        $this->assertSame('Amit Kumar', $screen->salesman);
        $this->get(route('outreach-dashboard.section', ['section' => 'screens', 'q' => 'SCR-0015']))
            ->assertOk()->assertSeeText('Mall Entrance');
        $campaign = DB::table('outreach_campaigns')->first();
        $this->post(route('outreach-dashboard.store', 'advertisements'), [
            'name' => 'Store Promotion', 'screen_id' => $screen->id, 'campaign_id' => $campaign->id,
            'amount' => '12000.50', 'revenue_date' => $today, 'status' => 'Active', 'is_billed' => 1,
        ])->assertSessionHasNoErrors();
        $this->get(route('outreach-dashboard.index', ['q' => 'Winter Campaign']))
            ->assertOk()->assertSeeText('Mall Entrance')->assertSeeText('₹12,000.50');
        $this->get(route('outreach-dashboard.section', 'revenue'))
            ->assertOk()->assertSeeText('Revenue Report')->assertSeeText('Billed Revenue')
            ->assertSeeText('₹12,000.50')->assertSeeText('Winter Campaign');
        $report = $this->get(route('outreach-dashboard.section', ['section' => 'reports', 'location' => 'Noida', 'export' => 'csv']));
        $report->assertOk()->assertDownload('outreach-revenue.csv');
        $this->assertStringContainsString('Store Promotion', $report->streamedContent());
        $this->get(route('outreach-dashboard.section', ['section' => 'screens', 'type' => 'Indoor Display', 'location' => 'Noida']))
            ->assertOk()->assertSeeText('Monthly Revenue')->assertSeeText('₹12,000.50')->assertSeeText('Mall Entrance');
        $this->get(route('outreach-dashboard.section', ['section' => 'screens', 'status' => 'Maintenance']))
            ->assertOk()->assertDontSeeText('Mall Entrance');
        $this->get(route('outreach-dashboard.edit', ['screens', $screen->id, 'view' => 'yes']))
            ->assertOk()->assertSeeText('Screen Details');
        $this->put(route('outreach-dashboard.update', ['screens', $screen->id]), [
            'name' => 'Mall Entrance West', 'type' => 'Indoor Display', 'location' => 'Noida',
            'amount' => 5500, 'status' => 'Active',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('outreach_screens', ['id' => $screen->id, 'price_paise' => 550000]);
    }
}
