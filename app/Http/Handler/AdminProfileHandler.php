<?php

namespace App\Http\Handler;

use App\Models\User;
use App\Helpers\UploadHelper;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use App\Repositories\AdminProfileRepository;

class AdminProfileHandler
{
    public function __construct(
        protected AdminProfileRepository $userRepository
    ) {}

    public function update(User $user, array $data): User
    {
        if (isset($data['photo'])) {
            UploadHelper::deleteFile($user->photo);
            $data['photo'] = UploadHelper::uploadImage($data['photo'], 'photos');
        }

        if (!empty($data['old_password']) && !empty($data['new_password'])) {
            if (!Hash::check($data['old_password'], $user->password)) {
                throw ValidationException::withMessages([
                    'old_password' => ['Password lama salah.']
                ]);
            }
            $data['password'] = Hash::make($data['new_password']);
        }

        return $this->userRepository->update($user, $data);
    }
}
