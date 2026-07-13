<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaystackService
{
    protected $secret;
    protected $baseUrl = 'https://api.paystack.co';

    public function __construct()
    {
        $this->secret = config('services.paystack.secret');

        if (!$this->secret) {
            Log::critical('Paystack config error: secret key missing');
            throw new \Exception('Paystack secret key not configured');
        }

        Log::info('PaystackService initialized', [
            'base_url' => $this->baseUrl,
            'environment' => app()->environment()
        ]);
    }

    public function initialize($amount, $email, $reference)
{
    $response = Http::withToken($this->secret)
        ->post($this->baseUrl . '/transaction/initialize', [
            'amount' => $amount, // already kobo
            'email' => $email,
            'reference' => $reference,
            'callback_url' => route('deposit.paystack.callback'),
        ]);

    $data = $response->json();

    Log::info('Paystack initialize', [
        'reference' => $reference,
        'amount_kobo' => $amount,
        'response' => $data
    ]);

    if (!$response->successful() || empty($data['status'])) {
        throw new \Exception($data['message'] ?? 'Initialization failed');
    }

    return $data;
}

    public function verify($reference)
    {
        Log::info('Paystack verify request', [
            'reference' => $reference
        ]);

        try {
            $response = Http::withToken($this->secret)
                ->get($this->baseUrl . "/transaction/verify/{$reference}");

            $data = $response->json();

            Log::info('Paystack verify response', [
                'reference' => $reference,
                'status_code' => $response->status(),
                'success' => $response->successful(),
                'response' => $data
            ]);

            if (!$response->successful() || empty($data['status'])) {
                Log::warning('Paystack verify failed', [
                    'reference' => $reference,
                    'response' => $data
                ]);

                throw new \Exception($data['message'] ?? 'Verification failed');
            }

            // Optional: log only important transaction fields
            Log::info('Paystack verify success summary', [
                'reference' => $reference,
                'amount' => $data['data']['amount'] ?? null,
                'status' => $data['data']['status'] ?? null,
                'paid_at' => $data['data']['paid_at'] ?? null,
                'channel' => $data['data']['channel'] ?? null
            ]);

            return $data;

        } catch (\Throwable $e) {

            Log::error('Paystack verify exception', [
                'reference' => $reference,
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }
}