<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PublishService
{
    public function publishPost($postData)
    {
        $response = Http::post('https://your-site-builder-api.com/api/posts', $postData);
        return $response->json();
    }
}
