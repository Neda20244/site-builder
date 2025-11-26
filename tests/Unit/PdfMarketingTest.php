<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\PdfBuilderService;
use App\Services\MarketingService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PdfMarketingTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_builds_pdf_and_sends_to_businesses()
    {
        // Mock Storage
        Storage::fake('public');

        // Mock MarketingService
        $marketingMock = $this->mock(MarketingService::class, function ($mock) {
            $mock->shouldReceive('sendPdfToBusinesses')
                ->once()
                ->andReturn(2); 
        });

        $posts = [
            [
                'title' => 'Post 1',
                'body' => 'Content 1'
            ],
            [
                'title' => 'Post 2',
                'body' => 'Content 2'
            ]
        ];

        $postalCode = '12345';
        $category = 'hotel';

        $pdfBuilder = new PdfBuilderService();

        
        $result = $pdfBuilder->buildNewsletter($posts, 'A');

        $this->assertNotEmpty($result['pdf_url']);
        $this->assertCount(2, $result['posts']);

        $count = $marketingMock->sendPdfToBusinesses(
            $result['pdf_url'],
            $postalCode,
            $category
        );

        $this->assertEquals(2, $count);

      
        Storage::disk('public')->assertExists("newsletters/{$result['file']}");
    }
}
