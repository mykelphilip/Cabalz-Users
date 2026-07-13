<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class FXService
{
    protected $apiKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.fx.key');
        $this->baseUrl = config('services.fx.url');
    }

    /**
     * Convert currency
     */
    public function convert(string $from, string $to, float $amount): float
    {
        try {
            $rate = $this->getRate($from, $to);

            return round($amount * $rate, 2);

        } catch (\Throwable $e) {

            Log::error('FX conversion failed', [
                'from' => $from,
                'to' => $to,
                'amount' => $amount,
                'error' => $e->getMessage()
            ]);

            // 🔥 fallback: return original amount (safe fallback)
            return $amount;
        }
    }

    /**
     * Get exchange rate (with caching)
     */
    public function getRate(string $from, string $to): float
    {
        $cacheKey = "fx_rate_{$from}_{$to}";

        return Cache::remember($cacheKey, now()->addHours(6), function () use ($from, $to) {

            $url = "{$this->baseUrl}/{$this->apiKey}/latest/{$from}";

            $response = Http::get($url);

            if (!$response->successful()) {
                throw new \Exception('FX API request failed');
            }

            $data = $response->json();

            if (!isset($data['conversion_rates'][$to])) {
                throw new \Exception('Invalid FX response');
            }

            $rate = $data['conversion_rates'][$to];

            Log::info('FX rate fetched', [
                'from' => $from,
                'to' => $to,
                'rate' => $rate
            ]);

            return (float) $rate;
        });
    }
}