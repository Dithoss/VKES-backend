<?php

namespace App\Services;

use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ResetPasswordService
{
    public function sendResetLink(string $email): void
    {
        $user = User::where('email', $email)->first();
        if (!$user) {
            throw new \Exception(trans('auth.email_not_found'));
        }

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            ['token' => $token, 'created_at' => now()]
        );

        Mail::to($email)->send(new ResetPasswordMail($token, $email));
    }

    public function resetPassword(array $data): void
    {
        $reset = DB::table('password_reset_tokens')->where('email', $data['email'])->first();

        if (!$reset || $reset->token !== $data['token']) {
            throw new \Exception(trans('auth.invalid_token'));
        }

        User::where('email', $data['email'])->update([
            'password' => Hash::make($data['password'])
        ]);

        DB::table('password_reset_tokens')->where('email', $data['email'])->delete();
    }
}