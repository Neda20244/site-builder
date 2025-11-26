<?php

namespace App\Services;

use App\Models\NearbyBusiness;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class MarketingService
{
    public function sendPdfToBusinesses(string $pdfUrl, string $postalCode, string $category)
    {
        $businesses = NearbyBusiness::where('postal_code', $postalCode)
            ->where('category', $category)
            ->get();

        foreach ($businesses as $biz) {
            $this->sendToBusiness($biz, $pdfUrl);
        }

        return $businesses->count();
    }

    private function sendToBusiness($biz, string $pdfUrl)
    {
        $message = "Your new AI-generated newsletter is ready: $pdfUrl";

        // 1) WhatsApp
        if (!empty($biz->whatsapp)) {
            $this->sendWhatsApp($biz->whatsapp, $message);
            return;
        }

        // 2) Email
        if (!empty($biz->email)) {
            $this->sendEmail($biz->email, $message);
            return;
        }

        // 3) Telegram
        if (!empty($biz->telegram_id)) {
            $this->sendTelegram($biz->telegram_id, $message);
            return;
        }

        Log::warning("No valid contact for business ID {$biz->id}");
    }

    private function sendWhatsApp($number, $message)
    {
        Log::info("WhatsApp → {$number}: {$message}");
        
    }

    private function sendEmail($email, $message)
    {
        Log::info("Email → {$email}: {$message}");
    }

    private function sendTelegram($id, $message)
    {
        Log::info("Telegram → {$id}: {$message}");
    }
}
