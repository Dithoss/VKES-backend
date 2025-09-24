<?php

namespace App\Http\Controllers\ProfileWebsite;

use Throwable;
use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Handler\ProfileWebsiteHandler;
use App\Resources\ProfileWebsite\ProfileWebsiteResource;
use App\Interfaces\ProfileWebsite\ProfileWebsiteInterface;
use App\Http\Requests\ProfileWebsite\StoreProfileWebsiteRequest;
use App\Resources\ProfileWebsite\ProfileWebsitePaginateResource;
use App\Http\Requests\ProfileWebsite\UpdateProfileWebsiteRequest;

class ProfileWebsiteController extends Controller
{
    protected ProfileWebsiteHandler $profileWebsiteHandler;

    protected ProfileWebsiteInterface $profileWebsiteRepository;

    public function __construct(ProfileWebsiteHandler $profileWebsiteHandler, ProfileWebsiteInterface $profileWebsiteRepository)
    {
        $this->profileWebsiteHandler = $profileWebsiteHandler;
        $this->profileWebsiteRepository = $profileWebsiteRepository;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {

            $profile = $this->profileWebsiteHandler->getFirstProfile();

            return ResponseHelper::success(
                new ProfileWebsiteResource($profile),
                trans('alert.fetch_data_success')
            );
        } catch (Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProfileWebsiteRequest $request)
    {
        $payload = $request->validated();
        DB::beginTransaction();
        try {
            $profile = $this->profileWebsiteHandler->store($payload);
            DB::commit();
            return ResponseHelper::success(
                new ProfileWebsiteResource($profile),
                trans('alert.add_success')
            );
        } catch (Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: $th->getMessage());
        }
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProfileWebsiteRequest $request)
    {
        $payload = $request->validated();
        DB::beginTransaction();
        try {
            $profile = $this->profileWebsiteHandler->update( $payload);
            DB::commit();

            return ResponseHelper::success(
                new ProfileWebsiteResource($profile),
                trans('alert.update_success')
            );
        } catch (Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        DB::beginTransaction();
        try {
            $this->profileWebsiteHandler->delete();
            DB::commit();
            return ResponseHelper::success(
                message: trans('alert.delete_success')
            );
        } catch (Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: $th->getMessage());
        }
    }


}
