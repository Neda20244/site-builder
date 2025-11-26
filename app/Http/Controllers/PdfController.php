<?php

namespace App\Http\Controllers;

use App\Services\PdfBuilderService;
use App\Services\MarketingService;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    public function send(Request $request, PdfBuilderService $pdfBuilder, MarketingService $marketing)
    {
        $request->validate([
            'posts' => 'required|array|min:2',
            'postal_code' => 'required|string',
            'business_category' => 'required|string',
        ]);

        // 1) Build PDF
        $result = $pdfBuilder->buildNewsletter($request->posts);

        // 2) Send to businesses
        $count = $marketing->sendPdfToBusinesses(
            $result['pdf_url'],
            $request->postal_code,
            $request->business_category
        );

        return response()->json([
            'message' => "PDF sent to {$count} businesses",
            'pdf_url' => $result['pdf_url']
        ]);
    }
}
