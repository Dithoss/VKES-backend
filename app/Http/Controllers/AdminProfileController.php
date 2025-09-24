<?php

namespace App\Http\Controllers;
use App\Helpers\ResponseHelper;
use App\Http\Handler\AdminProfileHandler;
use App\Resources\Profile\AdminProfileResource;
use App\Http\Requests\AdminProfileRequest;
use Throwable;

class AdminProfileController extends Controller
{
    public function __construct(
        protected AdminProfileHandler $profileHandler
    ){}

    public function show()
    {
        try {
            return ResponseHelper::success(
                new AdminProfileResource(auth()->user()),
                "Berhasil mendapatkan data profile"
            );
        } catch (Throwable $e) {
            return ResponseHelper::error("Gagal mendapatkan data profile");
        }
    }

    public function update(AdminProfileRequest $request)
    {
        try {
            $user = $this->profileHandler->update(
                $request->user(),
                $request->validated()
            );

            return ResponseHelper::success(
                new AdminProfileResource($user),
                "Profile & Password berhasil di update"
            );
        } catch (Throwable $e) {
            return ResponseHelper::error("Gagal mengupdate profile");
        }
    }
}
