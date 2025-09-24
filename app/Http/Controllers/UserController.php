<?php

namespace App\Http\Controllers;

use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Handler\UserHandler;
use App\Http\Requests\CreateUserRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\UserRequest;
use App\Resources\UserPaginateResource;
use App\Resources\UserResource;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\ResetPasswordService;

class UserController extends Controller
{
    private UserRepository $user;
    private UserService $userService;
    private $resetPasswordService;
    private $handler;

    public function __construct(
        UserRepository $user,
        UserService $userService,
        ResetPasswordService $resetPasswordService,
        UserHandler $handler
    ) {
        $this->user = $user;
        $this->userService = $userService;
        $this->resetPasswordService = $resetPasswordService;
        $this->handler = $handler;
    }

    /**
     * Get Current User using auth token
     *
     * @param Request $request
     * @return JsonResponse
     */

    public function index(Request $request): JsonResponse
    {
        try {
            return ResponseHelper::success(UserResource::make(auth()->user()), trans('alert.get_current_user'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        DB::beginTransaction();
        try {
            $store = $this->userService->mapStore($request);
            $user = $this->user->store($store);

            $user->syncRoles(['member']);

            DB::commit();
            return ResponseHelper::success(message: trans('alert.add_success'));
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
            return ResponseHelper::success($this->user->show($id), trans('alert.get_current_user'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        DB::beginTransaction();
        try {
            $payload = $this->userService->mapUpdate($request, $user);
            $user->update($payload);

            DB::commit();
            return ResponseHelper::success(message: trans('alert.update_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.update_failed') . " => " . $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        DB::beginTransaction();
        try {
            $this->userService->removeImage($user);
            $user->delete();

            DB::commit();
            return ResponseHelper::success(message: trans('alert.user_soft_delete_success'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.user_soft_delete_failed') . " => " . $th->getMessage());
        }
    }

    /**
     * Get list user with paginate
     *
     * @param Request $request
     * @return JsonResponse
     */

    public function listPaginate(Request $request): JsonResponse
    {
        try {
            $users = $this->user->customPaginate($request, $request->paginate ?? 10);

            return ResponseHelper::success(
                UserPaginateResource::make($users, PaginateHelper::getPaginate($users)),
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
    public function login(LoginRequest $request)
    {
        try {
            return ResponseHelper::success($this->userService->handleSignIn($request), message: trans('alert.add_success'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: trans('alert.add_failed') . " => " . $th->getMessage());
        }
    }

    public function logout(): JsonResponse
    {
        try {
            $user = Auth::user();
            $user->currentAccessToken()->delete();
            return ResponseHelper::success(message: trans('auth.logout_success'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function redirect()
    {
        return $this->userService->redirect();
    }

    public function callback()
    {
        try {
            $user = $this->userService->handleGoogleCallback();

            return ResponseHelper::success(data: $user, message: trans('alert.login_success'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: trans('alert.login_failed') . " => " . $th->getMessage());
        }
    }

    public function callbackV2()
    {
        try {
            $user = $this->userService->handleGoogleCallbackV2();

            return ResponseHelper::success(data: $user, message: trans('alert.login_success'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: trans('alert.login_failed') . " => " . $th->getMessage());
        }
    }

    public function getUser(string $id)
    {
        try {
            $user = $this->user->show($id);
            return ResponseHelper::success(data: $user, message: trans('alert.fetch_succes'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function createUser(CreateUserRequest $request)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $user = $this->handler->createUser($data);
            DB::commit();

            return ResponseHelper::success(
                UserResource::make($user),
                trans('alert.add_success')
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.add_failed') . " => " . $th->getMessage());
        }
    }

    public function updateUser(UpdateUserRequest $request, $id)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $user = $this->handler->updateUser($id, $data);
            DB::commit();

            return ResponseHelper::success(
                UserResource::make($user),
                trans('alert.add_success')
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.update_failed') . " => " . $th->getMessage());
        }
    }

    public function deleteUser($id)
    {
        DB::beginTransaction();
        try {
            $this->user->delete($id);
            DB::commit();

            return ResponseHelper::success(
                null,
                trans('alert.add_success')
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: trans('alert.delete_failed') . " => " . $th->getMessage());
        }
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        try {
            $this->resetPasswordService->sendResetLink($request->email);
            return ResponseHelper::success(message: trans('auth.reset_link_sent'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        try {
            $this->resetPasswordService->resetPassword($request->validated());
            return ResponseHelper::success(message: trans('auth.password_reset_success'));
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }
}
