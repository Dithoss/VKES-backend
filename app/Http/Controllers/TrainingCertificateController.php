<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use Illuminate\Http\JsonResponse;
use App\Resources\CertificateResource;
use App\Http\Handler\TrainingCertificateHandler;

class TrainingCertificateController extends Controller
{
    protected $handler;

    public function __construct(TrainingCertificateHandler $handler)
    {
        $this->handler = $handler;
    }

    public function generateCertificate(string $id): JsonResponse
    {
        try {
            $register = $this->handler->handle($id);

            return ResponseHelper::success(
                new CertificateResource($register),
                'Berhasil mendapatkan sertifikat',
                200
            );

        } catch (\Exception $e) {
            return ResponseHelper::error(
                null, 'Gagal mendapatkan sertifikat', 400
            );
        }
    }

}
