<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EnquiryCaptchaTest extends TestCase
{
    public function test_the_enquiry_route_requires_successful_google_verification_before_saving(): void
    {
        config([
            'services.recaptcha.site_key' => 'configured-site-key',
            'services.recaptcha.secret_key' => 'configured-secret-key',
            'services.recaptcha.use_test_keys' => false,
        ]);
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            foreach (['first_name', 'last_name', 'email', 'company_name', 'message', 'source_page', 'enquiry_type', 'product_category', 'product_name'] as $column) {
                $table->string($column)->nullable();
            }
            $table->timestamps();
        });

        $payload = [
            'first_name' => 'Demo', 'last_name' => 'Visitor', 'email' => 'demo@example.com',
            'message' => 'Request a retail demo.', 'source_page' => 'Contact', 'enquiry_type' => 'retail',
        ];

        Http::fake(['https://www.google.com/recaptcha/api/siteverify' => Http::sequence()
            ->push(['success' => false])
            ->push(['success' => true, 'hostname' => 'other.example'])
            ->push(['success' => true, 'hostname' => 'catalog.example'])
            ->push(['success' => false, 'error-codes' => ['timeout-or-duplicate']])
            ->push(['success' => true, 'hostname' => 'catalog.example'])
            ->push(['success' => true, 'hostname' => 'catalog.example'])
            ->push(['success' => false])
            ->push(['success' => true, 'hostname' => 'catalog.example'])]);

        $this->get('https://catalog.example/digital-signage-contact')->assertOk()
            ->assertSee('data-sitekey="configured-site-key"', false)
            ->assertSee('value="licence"', false)
            ->assertSeeText('Cloud CMS')->assertSeeText('Pen Drive')
            ->assertDontSee('captcha_answer', false);
        $this->get('https://catalog.example/book-digital-signage-demo')->assertOk()
            ->assertSee('data-sitekey="configured-site-key"', false);

        $url = 'https://catalog.example/enquiries';
        $this->post($url, $payload)->assertSessionHasErrors('g-recaptcha-response');
        Http::assertNothingSent();
        $this->post($url, $payload + ['g-recaptcha-response' => 'invalid'])->assertSessionHasErrors('g-recaptcha-response');
        $this->post($url, $payload + ['g-recaptcha-response' => 'different-domain'])->assertSessionHasErrors('g-recaptcha-response');
        $this->assertDatabaseCount('enquiries', 0);

        $valid = $payload + ['g-recaptcha-response' => 'valid-token'];
        $this->post($url, $valid)->assertSessionHasNoErrors()->assertSessionHas('contact_success', true);
        $this->post($url, $valid)->assertSessionHasErrors('g-recaptcha-response');
        Http::assertSent(fn ($request) => $request['secret'] === 'configured-secret-key' && $request['response'] === 'valid-token');
        $this->assertDatabaseCount('enquiries', 1);
        $this->assertDatabaseHas('enquiries', ['email' => 'demo@example.com', 'enquiry_type' => 'retail']);

        $licencePayload = array_replace($valid, ['enquiry_type' => 'licence']);
        $this->post($url, $licencePayload)->assertSessionHasErrors('licence_product');
        $this->post($url, $licencePayload + ['licence_product' => 'unknown'])->assertSessionHasErrors('licence_product');
        $this->assertDatabaseCount('enquiries', 1);
        foreach (['cloud-cms' => 'Cloud CMS License (Annual)', 'pen-drive' => 'Pen Drive Software Licence'] as $choice => $name) {
            $this->post($url, $licencePayload + ['licence_product' => $choice])->assertSessionHasNoErrors();
            $this->assertDatabaseHas('enquiries', [
                'source_page' => 'Software License Form',
                'enquiry_type' => 'licence',
                'product_name' => $name,
            ]);
        }

        $leadUrl = 'https://catalog.example/lead-capture';
        $lead = ['name' => 'Callback Visitor', 'mobile' => '1234567890', 'location' => 'Delhi'];
        $this->post($leadUrl, $lead)->assertSessionHasErrorsIn('leadCapture', 'g-recaptcha-response');
        $this->post($leadUrl, $lead + ['product_slug' => 'cloud-cms', 'g-recaptcha-response' => 'invalid-lead'])
            ->assertSessionHasErrorsIn('softwareLeadCapture', 'g-recaptcha-response');
        $this->assertDatabaseCount('enquiries', 3);
        $this->post($leadUrl, $lead + ['g-recaptcha-response' => 'valid-lead'])->assertSessionHas('lead_capture_success', true);
        $this->assertDatabaseHas('enquiries', ['first_name' => 'Callback', 'source_page' => 'Lead Popup']);

        $this->actingAs(User::factory()->make())->get('/dashboard/licence')->assertOk()
            ->assertSeeText('Cloud CMS License (Annual)')->assertSeeText('Pen Drive Software Licence');
    }
}
