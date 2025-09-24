<?php

namespace App\Http\Controllers;

use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Handler\HomeBannerHandler;
use App\Http\Requests\HomeBannerRequest;
use App\Models\HomeBanner;
use App\Repositories\HomeBannerRepository;
use App\Resources\HomeBannerPaginateResource;
use App\Resources\HomeBannerResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeBannerController extends Controller
{
    private $homeBannerHandler;
    private $homeBanner;

    public function __construct(HomeBannerHandler $homeBannerHandler, HomeBannerRepository $homeBanner)
    {
        $this->homeBannerHandler = $homeBannerHandler;
        $this->homeBanner = $homeBanner;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $banner = $this->homeBanner->getActiveBanners();

            return ResponseHelper::success(HomeBannerResource::collection($banner), message: trans('alert.get_list_banner_success'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: trans('alert.get_list_banner_failed') . " " . $th->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HomeBannerRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {
            $banner = $this->homeBannerHandler->handleCreate($data);

            DB::commit();
            return ResponseHelper::success(data: $banner, message: trans('alert.create_data_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.create_data_failed') . " " . $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $banner = $this->homeBanner->show($id);

            return ResponseHelper::success(HomeBannerResource::make($banner), message: trans('alert.get_current_banner_success'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: trans('alert.get_current_banner_failed') . " " . $th->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HomeBannerRequest $request, HomeBanner $homeBanner)
    {
        $data = $request->validated();

        DB::beginTransaction();
        try {
            $banner = $this->homeBannerHandler->handleUpdate($data, $homeBanner);

            DB::commit();
            return ResponseHelper::success(data: $banner, message: trans('alert.update_data_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.update_data_failed') . " " . $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HomeBanner $homeBanner)
    {
        DB::beginTransaction();
        try {
            $this->homeBannerHandler->handleDelete($homeBanner);

            DB::commit();
            return ResponseHelper::success(message: trans('alert.banner_soft_delete_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.banner_soft_delete_failed') . " " . $th->getMessage());
        }
    }

    public function listPaginate(Request $request)
    {
        try {
            $payload = [];
            if ($request->search) $payload["search"] = $request->search;
            $banner = $this->homeBanner->customPaginate($request, $request->paginate ?? 10, $payload);

            return ResponseHelper::success(HomeBannerPaginateResource::make($banner, PaginateHelper::getPaginate($banner)), message: trans('alert.get_list_banner_success'), pagination: true);
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: trans('alert.get_list_banner_failed') . ' ' . $th->getMessage());
        }
    }
}
