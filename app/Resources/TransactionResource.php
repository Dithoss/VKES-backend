<?php

namespace App\Resources;

use App\Helpers\TransactionHelper;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class TransactionResource extends JsonResource
{
    public function toArray($request)
    {
        $signature = TransactionHelper::generateSignature(
            $this->merchant_ref,
            $this->amount
        );

        return [
            'id'             => $this->id,
            'participant_name' => Auth::user()?->name ?? $this->user?->name ?? null,
            'training_name' => $this->training?->name ?? null,
            'slug'           => $this->slug,
            'merchant_ref'   => $this->merchant_ref,
            'reference'      => $this->reference,
            'signature'      => $signature,
            'payment_method' => $this->payment_method,
            'payment_name'   => $this->payment_name,
            'pay_code'       => $this->pay_code,
            'checkout_url'   => $this->checkout_url,
            'amount'         => $this->amount,
            'fee_merchant'   => $this->fee_merchant,
            'fee_customer'   => $this->fee_customer,
            'total_fee'      => $this->total_fee,
            'amount_received'=> $this->amount_received,
            'status'         => $this->status,
            'user_id'        => $this->user_id,
            'training_id'    => $this->training_id,
            'expired_at'     => $this->expired_at,
            'paid_at'        => $this->paid_at,
        ];
    }
}