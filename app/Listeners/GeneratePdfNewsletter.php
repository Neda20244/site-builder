<?php

// app/Listeners/GeneratePdfNewsletter.php
namespace App\Listeners;

use App\Services\PdfBuilderService;
use App\Events\PostPublished;

class GeneratePdfNewsletter
{
    protected $pdf;

    public function __construct(PdfBuilderService $pdf)
    {
        $this->pdf = $pdf;
    }

    public function handle(PostPublished $event)
    {
       
        $postsForPdf = array_slice($event->posts, 0, 2);

        $this->pdf->buildNewsletter($postsForPdf, 'A');
        $this->pdf->buildNewsletter($postsForPdf, 'B');
    }
}

