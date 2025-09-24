<?php

namespace App\Repositories;

use App\Enums\TransactionStatus;
use App\Helpers\QueryFilterHelper;
use App\Interfaces\TransactionInterface;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionRepository extends BaseRepository implements TransactionInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct(Transaction $transaction)
    {
        $this->model = $transaction;
    }

    public function updateStatus(string $id, string $status)
    {
        $transaction = $this->model->findOrFail($id);
        $data = ['status' => $status];

        if ($status === TransactionStatus::PAID->value) {
            $data['paid_at'] = now();
        }

        $transaction->update($data);
        return $transaction;
    }

    public function findByMerchantRef(string $ref)
    {
        return $this->model->where('merchant_ref', $ref)->first();
    }

    public function findBySlug(string $slug)
    {
        return $this->model->where('slug', $slug)->firstOrFail();
    }

    public function deleteBySlug(string $slug): bool
    {
        $transaction = $this->model->where('slug', $slug)->firstOrFail();
        return $transaction->delete();
    }

    public function customPaginate(int $perPage = 10, ?array $data = []): mixed
    {
        return $this->model->query()
            ->when(count($data) > 0, function ($query) use ($data) {

                // Filter nama pelatihan lewat relasi
                if (!empty($data['training_name'])) {
                    $query->whereHas('training', function ($q) use ($data) {
                        $q->where('name', 'like', '%' . $data['training_name'] . '%');
                    });
                }

                // Filter metode pembayaran
                if (!empty($data['payment_method'])) {
                    $query->where('payment_method', $data['payment_method']);
                }

                // Filter range nominal pembayaran
                if (!empty($data['min_nominal'])) {
                    $query->where('amount', '>=', $data['min_nominal']);
                }
                if (!empty($data['max_nominal'])) {
                    $query->where('amount', '<=', $data['max_nominal']);
                }

                // Filter tanggal pembayaran
                if (!empty($data['paid_at'])) {
                    $query->whereDate('paid_at', $data['paid_at']);
                }

                // Filter status pembayaran
                if (!empty($data['status'])) {
                    $query->where('status', $data['status']);
                }

                if (!empty($data['search'])) {
                    QueryFilterHelper::applyFilters(
                        $query,
                        [
                            'search' => $data['search'],
                            'relations' => [
                                'training' => ['name']
                            ]
                        ],
                        ['amount', 'payment_method', 'created_at']
                    );
                }
            })
            ->with('training')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
