<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Handler\QuestionnaireAnswerHandler;
use App\Http\Requests\SubmitAnswerRequest;
use Exception;

class HealthCheckAnswerController extends Controller
{
    protected QuestionnaireAnswerHandler $handler;

    public function __construct(QuestionnaireAnswerHandler $handler)
    {
        $this->handler = $handler;
    }

    public function getQuestionnaires(string $healthCheckId)
    {
        try {
            $data = $this->handler->getQuestionnairesForHealthCheck($healthCheckId);
            return ResponseHelper::success($data, 'Pertanyaan berhasil diambil');
        } catch (Exception $e) {
            return ResponseHelper::error('Gagal mengambil pertanyaan', $e->getMessage(), 400);
        }
    }

    public function submitAnswers(SubmitAnswerRequest $request, string $healthCheckId)
    {
        try {
            $validated = $request->validated();
            $data = $this->handler->submitAnswers($healthCheckId, $validated['answers']);
            return ResponseHelper::success($data, 'Jawaban berhasil disimpan');
        } catch (Exception $e) {
            return ResponseHelper::error('Gagal menyimpan jawaban', $e->getMessage(), 400);
        }
    }

    public function getAnswers(string $healthCheckId)
    {
        try {
            $data = $this->handler->getAnswers($healthCheckId);
            return ResponseHelper::success($data, 'Jawaban berhasil diambil');
        } catch (Exception $e) {
            return ResponseHelper::error('Gagal mengambil jawaban', $e->getMessage(), 400);
        }
    }

    public function getResult(string $healthCheckId)
    {
        try {
            $data = $this->handler->getHealthCheckResult($healthCheckId);
            return ResponseHelper::success($data, 'Hasil perhitungan berhasil diambil');
        } catch (Exception $e) {
            return ResponseHelper::error('Gagal mengambil hasil perhitungan', $e->getMessage(), 400);
        }
    }
}
