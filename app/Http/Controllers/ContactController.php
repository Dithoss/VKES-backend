<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Requests\ContactRequest;
use App\Repositories\Contact\ContactRepository;
use App\Resources\Contact\ContactPaginateResource;
use App\Resources\Contact\ContactResource;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    protected $contactRepo;

    public function __construct(ContactRepository $contactRepository)
    {
        $this->contactRepo = $contactRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $filters = $request->only(['search', 'sort_by', 'sort_direction', 'date_form', 'date_to']);
            $perPage = $request->get('per_page', 15);

            $contacts = $this->contactRepo->getAllContacts($filters, $perPage);
            
            return ResponseHelper::success(
                ContactPaginateResource::make($contacts, PaginateHelper::getPaginate($contacts)),
                trans('alert.fetch_data_success'),
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContactRequest $request)
    {
        DB::beginTransaction();
        $data = $request->validated();
        try {
            $contact = $this->contactRepo->store($data);
            
            DB::commit();
            return ResponseHelper::success(
                new ContactResource($contact),
                trans('alert.add_success')
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.add_failed') . " => " . $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $contact = $this->contactRepo->getContatcById($id);

            return ResponseHelper::success(
                new ContactResource($contact),
                trans('alert.fetch_data_success')
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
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
            $this->contactRepo->delete($id);

            DB::commit();
            return ResponseHelper::success(message: trans('alert.news_soft_delete_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.news_soft_delete_failed'). " => " . $th->getMessage());
        }
    }
}
