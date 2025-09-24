<?php

namespace App\Http\Handler;

use App\Helpers\UploadHelper;
use App\Http\Requests\HomeBannerRequest;
use App\Models\HomeBanner;
use App\Repositories\HomeBannerRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class HomeBannerHandler
{
    protected $homeBanner;
    public function __construct(HomeBannerRepository $homeBanner)
    {
        $this->homeBanner = $homeBanner;
    }

    public function handleCreate(array $data)
    {
        $data['is_active'] = $data['is_active'] ?? false;

        if (isset($data['banner']) && $data['banner'] instanceof UploadedFile) {
            $path = UploadHelper::uploadImage($data['banner'], 'banners');

            $data['banner'] = Storage::disk('public')->putFileAs(dirname($path), $data['banner'], basename($path));
        }

        return $this->homeBanner->store($data);
    }

    public function handleUpdate(array $data, HomeBanner $homeBanner)
    {
        $data['is_active'] = $data['is_active'] ?? $homeBanner->is_active;

        if (isset($data['banner']) && $data['banner'] instanceof UploadedFile) {
            UploadHelper::deleteFile($homeBanner->banner);

            $path = UploadHelper::uploadImage($data['banner'], 'banners');

            $data['banner'] = Storage::disk('public')->putFileAs(dirname($path), $data['banner'], basename($path));
        }

        $updated = $this->homeBanner->update($homeBanner->id, $data);

        if ($updated) {
            return $homeBanner->refresh();
        }

        return $homeBanner;
    }

    public function handleDelete(HomeBanner $homeBanner): bool
    {
        UploadHelper::deleteFile($homeBanner->banner);

        return $this->homeBanner->delete($homeBanner->id);
    }
}
