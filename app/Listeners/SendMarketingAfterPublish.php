<?php

namespace App\Listeners;

use App\Events\PostPublished;
use App\Services\MarketingService;

class SendMarketingAfterPublish
{
    protected $marketing;

    public function __construct(MarketingService $marketing)
    {
        $this->marketing = $marketing;
    }

    public function handle(PostPublished $event)
    {
        \Log::info("Listener Started: SendMarketingAfterPublish");

        foreach ($event->posts as $post) {

            // Assume pdf_url exists in the Post model
            $pdfUrl = $post['pdf_url'] ?? null;
            if(!$pdfUrl){
                \Log::warning("PDF not found for post: ".$post->title);
                continue;
            }

            \Log::info("📨 Sending PDF marketing for post: " . $post->title);

            $message = "New post PDF link: $pdfUrl";

            $this->marketing->sendToNearbyBusinesses([
                'lat' => $post['lat'] ?? 35.6892,
                'lng' => $post['lng'] ?? 51.3890,
                'radius' => 5,
                'category' => $post['category'] ?? 'Hotel',
                'message' => $message,
                'pdf_url' => $pdfUrl 
            ]);
        }
    }
}
