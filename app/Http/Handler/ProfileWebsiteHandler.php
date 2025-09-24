<?php

namespace App\Http\Handler;

use Exception;
use App\Helpers\UploadHelper;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Interfaces\ProfileWebsite\ProfileWebsiteInterface;

class ProfileWebsiteHandler
{
    protected ProfileWebsiteInterface $repository;

    public function __construct(ProfileWebsiteInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getFirstProfile()
    {
        $profile = $this->repository->getFirst();

        if (!$profile) {
            throw ValidationException::withMessages([
                'profile' => 'Profile Tidak Ditemukan.'
            ]);
        }
        return $profile;
    }

    public function store(array $data)
    {
        if ($this->repository->exists()) {
            Log::info('Mencoba membuat profile website lebih dari satu');

            throw ValidationException::withMessages([
                'profile' => 'Hanya satu profile website yang di izinkan'
            ]);
        }

        if (!empty($data['image'])) {
            $data['image'] = UploadHelper::uploadImage($data['image'], 'profiles');
        }

        return $this->repository->store($data);
    }

    public function update(array $data)
    {
        $item = $this->repository->getFirst();

        if (!empty($data['image'])) {
            if (!empty($item->image)) {
                UploadHelper::deleteFile($item->image,);
            }
            $data['image'] = UploadHelper::uploadImage($data['image'], 'profiles');
        }

        $item->update($data);
        return $item->fresh();
    }

    public function delete()
    {
        $item = $this->repository->getFirst();

        if (!$item) {
            throw ValidationException::withMessages([
                'profile' => 'Profile Tidak Ditemukan.'
            ]);
        }

        if (!empty($item->image)) {
            UploadHelper::deleteFile($item->image);
        }

        return $item->forceDelete($item);
    }
}
