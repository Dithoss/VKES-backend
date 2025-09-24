<?php

namespace App\Services;

use App\Helpers\TransactionHelper;
use Illuminate\Support\Facades\Http;

class TransactionService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey   = config('services.tripay.api_key');
        $this->baseUrl  = rtrim(config('services.tripay.base_url'), '/');
    }

    public function buildPayload(array $data, string $merchantRef, $register, $training, int $amount): array
    {
        return [
            'method'         => $data['method'],
            'merchant_ref'   => $merchantRef,
            'amount'         => $amount,
            'customer_name'  => $register->name,
            'customer_email' => $register->email,
            'customer_phone' => $register->phone,
            'order_items'    => [[
                'sku'      => 'TRAINING-' . $training->id,
                'name'     => $training->name,
                'price'    => $amount,
                'quantity' => 1,
            ]],
            'expired_time'   => now()->addHours(24)->timestamp,
            'signature'      => TransactionHelper::generateSignature($merchantRef, $amount),
        ];
    }

    public function createTransaction(array $payload): array
    {
        $url = $this->baseUrl . '/transaction/create';

        $response = Http::withToken($this->apiKey)->post($url, $payload);

        if ($response->failed()) {
            throw new \Exception("Tripay API error: " . $response->body());
        }

        return $response->json();
    }
}
