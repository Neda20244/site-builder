<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfBuilderService
{
    public function buildNewsletter($posts, $version = 'A')
    {
        
        $selectedPosts = array_slice($posts, 0, 2);

        
       $title = $version === 'A'
    ? "Version A - Today's Newsletter"
    : "Version B - Special Offer";



    // $qrImage = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')
    //     ->size(200)
    //     ->generate($qrUrl);

    // Storage::disk('public')->put("qr/qr.png", $qrImage);

    // $qrPath = asset("storage/qr/qr.png");
        $data = [
            'title' => $title,
            'posts' => $selectedPosts,
             'cta' => [
            'text' => "Click to read more",
            'url' => "https://your-domain.com"
        ],
            'qr' =>  "http",
            'unsubscribeUrl' => "https://your-domain.com/unsubscribe",
            'variant' => $version,
            'logoLocalPath' => public_path('images/logo.png')

        ];

        $pdfFile = Pdf::loadView('pdf.newsletter', $data);
        $fileName = 'newsletter_' . $version . '_' . time() . '.pdf';
        
        Storage::disk('public')->put("newsletters/$fileName", $pdfFile->output());
        $pdfUrl = asset("storage/newsletters/$fileName");

        // Attach pdf_url to the first 2 posts
        return [
        'file' => $fileName,
        'pdf_url' => $pdfUrl,    
        'posts' => $selectedPosts,
    ];
    }
}
