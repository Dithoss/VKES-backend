<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerProfile\UpdateProfileRequest;
use App\Resources\Profile\ProfileResource;
use App\Http\Handler\ProfileHandler;
use App\Helpers\ResponseHelper;

class CustomerProfileController extends Controller
{
    public function __construct(
        protected ProfileHandler $profileHandler
    ) {}

    public function show()
    {
        return ResponseHelper::success(
            new ProfileResource(auth()->user()),
            "Berhasil mendapatkan data profile"
        );
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $this->profileHandler->update($request->user(), $request->validated());

        return ResponseHelper::success(
            new ProfileResource($user),
            "Profile & Password updated successfully"
        );
    }
}
