<?php

namespace App\Http\Handler;

use App\Repositories\TrainingRegisterRepository;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class TrainingCertificateHandler
{
    protected $repository;

    public function __construct(TrainingRegisterRepository $repository)
    {
        $this->repository = $repository;
    }

    public function handle(string $id)
    {
        $register = $this->repository->findById($id);

        if (!$register) {
            throw new \Exception("Data pelatihan tidak ditemukan");
        }

        if (!$register->certificate_number) {
            $timestamp = date('ymdhis');
            $random = strtoupper(Str::random(4));
            $register->certificate_number = "CERT-{$timestamp}-{$random}";
            $register->save();
        }

        $training = $register->training;
        $trainingUrl = route('trainings.show', $training);

        $cacheKey = "training_qr:{$training->id}";

        if (Cache::has($cacheKey)) {
            $qrCode = Cache::get($cacheKey);
        } else {
            $qrCode = QrCode::format('svg')->size(150)->generate($trainingUrl);
            Cache::forever($cacheKey, $qrCode);
        }

        $register->qr_code = (string) $qrCode;

        return $register;
    }
}
