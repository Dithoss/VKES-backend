<?php

namespace App\Services;

use App\Enums\UserRoleEnum;
use App\Helpers\ResponseHelper;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Traits\UploadTrait;
use Exception;
use Google_Client;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use GuzzleHttp\Client;

class UserService
{
    use UploadTrait;

    public function mapStore(UserRequest $request): array
    {
        $data = $request->validated();

        if ($request->password) {
            $data["password"] = bcrypt($request->password);
        }

        if ($request->hasFile('photo')) {
            $data["photo"] = $this->upload("users", $request->file('photo'));
        }

        return $data;
    }

    public function mapUpdate(UserRequest $request, User $user): array
    {
        $data = $request->validated();

        if ($request->password) {
            $data["password"] = bcrypt($request->password);
        }

        if ($request->hasFile('photo')) {
            if ($user?->photo) $this->remove($user->photo);
            $data["photo"] = $this->upload("users", $request->file('photo'));
        }

        return $data;
    }

    public function removeImage(User $user): bool
    {
        if ($user?->photo) $this->remove($user->photo);

        return true;
    }

    /**
     * Handle sign in via api
     *
     * @param LoginRequest $request
     * @return object
     */
    public function handleSignIn(LoginRequest $request): object
    {
        $validated = $request->validated();

        $remember = false;
        if (isset($validated["remember_me"])) {
            $remember = $validated["remember_me"];
            unset($validated["remember_me"]);
        }

        if (!Auth::attempt($validated, $remember)) {
            throw new \Exception(trans('auth.failed'), Response::HTTP_UNAUTHORIZED);
        }

        $user = Auth::user();

        return (object)[
            'user' => $user,
            'token' => $user->createToken('auth_token')->plainTextToken,
            'role' => $user->roles->pluck('name')->first(),
        ];
    }

    public function redirect()
    {
        return Socialite::driver('google')->stateless()->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'password' => bcrypt(Str::random(16)),
                'name' => $googleUser->getName(),
            ]
        );

        Auth::login($user);

        $user->syncRoles(['member']);

        return (object)[
            'user' => $user,
            'token' => $user->createToken('auth_token')->plainTextToken,
            'role' => $user->roles->pluck('name')->first(),
        ];
    }

    public function handleGoogleCallbackV2()
    {
        $idToken = request()->input('token');

        $client = new Google_Client(['client_id' => env('GOOGLE_CLIENT_ID')]);
        $payload = $client->verifyIdToken($idToken);

        if ($payload) {
            $googleId = $payload['sub'];
            $email = $payload['email'];
            $name = $payload['name'] ?? '';
            $avatar = $payload['picture'] ?? null;

            $user = User::where('google_id', $googleId)->orWhere('email', $email)->first();

            if (!$user) {
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => bcrypt(str()->random(16)),
                ]);

                $user->syncRoles(['member']);
            }

            return (object)[
                'user' => $user,
                'token' => $user->createToken('auth_token')->plainTextToken,
                'role' => $user->roles->pluck('name')->first(),
            ];
        } else {
            throw new Exception('Data user tidak ditemukan, silahkan melakukan registrasi!');
        }
    }
}
