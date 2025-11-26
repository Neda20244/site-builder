<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\PostPublished;
use App\Listeners\GeneratePdfNewsletter;
use App\Listeners\SendMarketingAfterPublish;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        PostPublished::class => [
            GeneratePdfNewsletter::class,
            SendMarketingAfterPublish::class
        ],
    ];

    public function boot(): void
    {
        //
    }
}
