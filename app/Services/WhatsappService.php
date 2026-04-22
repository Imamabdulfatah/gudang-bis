<?php

namespace App\Services;

use App\Models\Part;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    public static function sendAlert(Part $part)
    {
        $token = env('WA_TOKEN');
        $target = env('WA_TARGET');

        if (empty($token) || empty($target)) {
            Log::warning('Fonnte API: WA_TOKEN or WA_TARGET is missing in .env');
            return false;
        }

        // Susun pesan notifikasi
        $message = "⚠️ STOK KRITIS ⚠️\nBarang: {$part->name}\nSisa: {$part->stock} {$part->unit}\nSegera restock!";

        try {
            // Tembak API Fonnte
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62',
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Fonnte API Error: ' . $e->getMessage());
            return false;
        }
    }
}
