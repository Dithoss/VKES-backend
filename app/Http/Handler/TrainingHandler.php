<?php

namespace App\Http\Handler;

use App\Helpers\UploadHelper;
use App\Models\Training;

class TrainingHandler
{
    public function handleUpload(array $data, $request): array
    {
        if ($request->hasFile('certificate_template')) {
            if (!empty($data['certificate_template'])) {
                UploadHelper::deleteFile($data['certificate_template']);
            }
            $data['certificate_template'] = UploadHelper::uploadImage(
                $request->file('certificate_template'),
                'certificate_template'
            );
        }

        if ($request->hasFile('photo')) {
            if (!empty($data['photo'])) {
                UploadHelper::deleteFile($data['photo']);
            }
            $data['photo'] = UploadHelper::uploadImage(
                $request->file('photo'),
                'photo'
            );
        }

        return $data;
    }

    public function getUpcomingTrainings(int $perPage = 15)
    {
        $today = now()->format('Y-m-d');

        return Training::with(['trainingRegisters' => function($query) {
            $query->whereNull('deleted_at');
        }])
        ->where('start_date', '>', $today)
        ->orderBy('start_date', 'asc')
        ->paginate($perPage);
    }
}
