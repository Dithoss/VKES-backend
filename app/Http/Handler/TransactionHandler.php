<?php

namespace App\Http\Handler;

use App\Enums\TransactionStatus;
use App\Helpers\TransactionHelper;
use App\Repositories\TrainingRegisterRepository;
use App\Repositories\TransactionRepository;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TransactionHandler
{
    protected $transaction;
    protected $transactionService;
    protected $trainingRegister;
    protected $transactionHelper;

    public function __construct(TransactionRepository $transaction, TransactionService $transactionService, TrainingRegisterRepository $trainingRegister, TransactionHelper $transactionHelper)
    {
        $this->transaction = $transaction;
        $this->transactionService = $transactionService;
        $this->trainingRegister = $trainingRegister;
        $this->transactionHelper = $transactionHelper;
    }

    public function handleCreateTransaction(array $data)
    {
        $merchantRef = 'INV-' . Str::uuid();
        $amount      = $data['amount'];

        $register = $this->trainingRegister->findWithTraining($data['training_register_id']);
        $training = $register->training;

        $payload = $this->transactionService->buildPayload($data, $merchantRef, $register, $training, $amount);

        $tripayResponse = $this->transactionService->createTransaction($payload);

        if (($tripayResponse['success'] ?? false) !== true) {
            throw new \Exception('Gagal membuat transaksi di Tripay: ' . json_encode($tripayResponse));
        }

        // simpan transaksi
        return $this->transaction->store([
            'merchant_ref'   => $merchantRef,
            'reference'      => $tripayResponse['data']['reference'] ?? null,
            'payment_method' => $tripayResponse['data']['payment_method'] ?? null,
            'payment_name'   => $tripayResponse['data']['payment_name'] ?? null,
            'pay_code'       => $tripayResponse['data']['pay_code'] ?? null,
            'checkout_url'   => $tripayResponse['data']['checkout_url'] ?? null,
            'amount'         => $tripayResponse['data']['amount'],
            'fee_merchant'   => $tripayResponse['data']['fee_merchant'],
            'fee_customer'   => $tripayResponse['data']['fee_customer'],
            'total_fee'      => $tripayResponse['data']['total_fee'],
            'amount_received' => $tripayResponse['data']['amount_received'],
            'status'         => TransactionStatus::UNPAID->value,
            'user_id'        => $register->user_id,
            'training_id'    => $training->id ?? null,
            'training_register_id' => $register->id ?? null,
            'expired_at'     => now()->addHours(24),
            'slug'           => Str::slug($merchantRef . '-' . Str::random(6)),
        ]);
    }

    public function handleCallback(Request $request, array $payload)
    {
        Log::info('Tripay Callback Payload:', $payload);

        if (! TransactionHelper::validateCallback($request)) {
            Log::error('Invalid callback signature');
            throw new \Exception('Invalid callback signature');
        }

        $transaction = $this->transaction->findByMerchantRef($payload['merchant_ref']);
        if (! $transaction) {
            Log::error('Transaksi tidak ditemukan', ['merchant_ref' => $payload['merchant_ref']]);
            throw new \Exception('Transaksi tidak ditemukan');
        }

        $status = $payload['status'];

        $transaction = $this->transaction->updateStatus($transaction->id, $status);

        if ($status === TransactionStatus::PAID->value) {
            Log::info('Mengaktifkan training register', ['register_id' => $transaction->training_register_id]);
            $this->trainingRegister->active($transaction->training_register_id);
        }

        return $transaction->fresh();
    }

    public function handleShowBySlug(string $slug)
    {
        return $this->transaction->findBySlug($slug);
    }

    public function handleDelete(string $idOrSlug, bool $isSlug = false): bool
    {
        return $isSlug ? $this->transaction->deleteBySlug($idOrSlug) : $this->transaction->delete($idOrSlug);
    }
}
