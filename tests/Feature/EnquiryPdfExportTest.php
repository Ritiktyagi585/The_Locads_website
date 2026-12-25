<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Tests\TestCase;
use ZipArchive;

class EnquiryPdfExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_authenticated_users_can_download_filtered_and_individual_enquiries(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();
            foreach (['first_name', 'last_name', 'email', 'company_name', 'message', 'source_page', 'enquiry_type', 'product_category', 'product_name', 'feedback_remark'] as $column) {
                $table->text($column)->nullable();
            }
            $table->timestamps();
        });

        $page = '/dashboard/enquiries';
        $export = $page . '?export=pdf';
        $retail = $this->enquiry('Retail Client', 'retail', 'Contact');
        $retail->update(['feedback_remark' => '=1+1']);
        $this->enquiry('Another Client', 'retail', 'Contact');
        $this->enquiry('Retail Client', 'rent', 'Contact');
        $this->enquiry('Retail Client', 'retail', 'Book Demo');
        $licence = $this->enquiry('Retail Client', 'retail', 'Software License Form');

        $this->get($export)->assertRedirect(route('login'));
        $this->get($page . '?export=xlsx')->assertRedirect(route('login'));
        $this->get($export . '&enquiry=' . $retail->id)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $this->get($page)->assertOk()->assertSeeText('Export')->assertSeeText('Excel (.xlsx)')->assertSeeText('Download Enquiry PDF');

        $exportedIds = [];
        View::composer('admin.enquiries.pdf', function ($view) use (&$exportedIds) {
            $exportedIds = $view->getData()['records']->pluck('id')->all();
        });

        $list = $this->get($export . '&q=retail%20client&type=retail&source=contact')
            ->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $list->getContent());
        $this->assertStringContainsString('attachment; filename="enquiries-', $list->headers->get('Content-Disposition'));
        $this->assertSame([$retail->id], $exportedIds);

        $single = $this->get($export . '&enquiry=' . $retail->id)->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'attachment; filename="enquiry-' . $retail->id . '.pdf"');
        $this->assertStringStartsWith('%PDF-', $single->getContent());
        $this->assertSame([$retail->id], $exportedIds);
        $this->get($export . '&enquiry=' . $licence->id)->assertNotFound();

        $this->get($export . '&q=no-match')->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertSame([], $exportedIds);

        $excel = $this->get($page . '?export=xlsx&q=retail%20client&type=retail&source=contact')->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertStringEndsWith('.xlsx"', $excel->headers->get('Content-Disposition'));
        $path = tempnam(sys_get_temp_dir(), 'xlsx-test-');

        try {
            file_put_contents($path, $excel->getContent());
            $zip = new ZipArchive;
            $this->assertTrue($zip->open($path));
            $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
            $zip->close();
            $xml = simplexml_load_string($sheet);
            $this->assertCount(2, $xml->sheetData->row);
            $this->assertSame('Retail Client Test', (string) $xml->sheetData->row[1]->c[0]->is->t);
            $this->assertSame('inlineStr', (string) $xml->sheetData->row[1]->c[9]['t']);
            $this->assertSame('=1+1', (string) $xml->sheetData->row[1]->c[9]->is->t);
        } finally {
            unlink($path);
        }
    }

    private function enquiry(string $name, string $type, string $source): Enquiry
    {
        return Enquiry::create([
            'first_name' => $name,
            'last_name' => 'Test',
            'email' => 'pdf@example.com',
            'message' => 'Enquiry details for the PDF export.',
            'feedback_remark' => 'A follow-up is scheduled.',
            'source_page' => $source,
            'enquiry_type' => $type,
        ]);
    }
}
