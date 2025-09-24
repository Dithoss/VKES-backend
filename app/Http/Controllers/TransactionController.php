<?php

namespace App\Http\Controllers;

use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Handler\TransactionHandler;
use App\Http\Requests\TransactionRequest;
use App\Resources\TransactionResource;
use App\Repositories\TransactionRepository;
use App\Resources\TransactionPaginateResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    private $transactionHandler;
    private $transaction;

    public function __construct(TransactionHandler $transactionHandler, TransactionRepository $transaction)
    {
        $this->transactionHandler = $transactionHandler;
        $this->transaction = $transaction;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $transaction = $this->transaction->get();

            return ResponseHelper::success(TransactionResource::collection($transaction), message: trans('alert.get_transactions_success'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: trans('alert.get_transactions_failed') . " " . $th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TransactionRequest $request)
    {
        DB::beginTransaction();
        try {
            $transaction = $this->transactionHandler->handleCreateTransaction($request->validated());

            DB::commit();
            return ResponseHelper::success(data: $transaction, message: trans('alert.transaction_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.transaction_failed') . " " . $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $showTransaction = $this->transaction->show($id);

            return ResponseHelper::success(TransactionResource::make($showTransaction), message: trans('alert.get_current_transaction_success'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: trans('alert.get_current_transaction_failed') . " " . $th->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::beginTransaction();
        try {
            $this->transactionHandler->handleDelete($id);

            DB::commit();
            return ResponseHelper::success(message: trans('alert.transaction_soft_delete_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.transaction_soft_delete_failed') . " " . $th->getMessage());
        }
    }

    public function callback(Request $request)
    {
        DB::beginTransaction();
        try {
            $payload = $request->all();

            $transaction = $this->transactionHandler->handleCallback($request, $payload);

            DB::commit();
            return ResponseHelper::success(data: $transaction, message: trans('alert.callback_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.callback_failed') . " " . $th->getMessage());
        }
    }

    public function showBySlug(string $slug)
    {
        try {
            $transaction = $this->transactionHandler->handleShowBySlug($slug);

            return ResponseHelper::success(TransactionResource::make($transaction), message: trans('alert.get_current_transaction_by_slug'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: trans('alert.get_current_transaction_by_slug_failed') . " " . $th->getMessage());
        }
    }

    public function deleteBySlug(string $slug)
    {
        DB::beginTransaction();
        try {
            $this->transactionHandler->handleDelete($slug, true);

            DB::commit();
            return ResponseHelper::success(message: trans('alert.transaction_soft_delete_by_slug_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.transaction_soft_delete_by_slug_failed') . " " . $th->getMessage());
        }
    }

    public function listPaginate(Request $request)
    {
        try {
            $payload = [];
            if ($request->search) $payload["search"] = $request->search;
            if ($request->training_name) $payload["training_name"] = $request->training_name;
            if ($request->payment_method) $payload["payment_method"] = $request->payment_method;
            if ($request->min_nominal) $payload["min_nominal"] = $request->min_nominal;
            if ($request->max_nominal) $payload["max_nominal"] = $request->max_nominal;
            if ($request->paid_at) $payload["paid_at"] = $request->paid_at;
            if ($request->status) $payload["status"] = $request->status;

            $transaction = $this->transaction->customPaginate($request->paginate ?? 10, $payload);

            return ResponseHelper::success(
                TransactionPaginateResource::make($transaction, PaginateHelper::getPaginate($transaction)),
                message: trans('alert.get_list_transactions_success'),
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(
                message: trans('alert.get_list_transactions_failed') . ' ' . $th->getMessage()
            );
        }
    }
}
