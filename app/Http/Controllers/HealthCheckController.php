<?php
namespace App\Http\Controllers;

use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Handler\HealthCheckHandler;
use App\Http\Requests\HealthCheck\StoreHealthCheckRequest;
use App\Http\Requests\HealthCheck\UpdateHealthCheckRequest;
use App\Models\HealthCheck;
use App\Repositories\Interfaces\HealthCheckRepositoryInterface;
use App\Resources\Health\HealthCheckResource;
use App\Resources\Health\HealthCheckListResource;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\HealthCheck\StoreHealthCheckMemberRequest;
use Throwable;

class HealthCheckController extends Controller
{
    public function __construct(
        protected HealthCheckRepositoryInterface $repo,
        protected HealthCheckHandler $handler,
    ) {}

public function index(Request $request, string $identifier): JsonResponse
{
    try {
        $screeningId = $this->repo->getScreeningId($identifier);
        $screening = \App\Models\HealthScreening::findOrFail($screeningId);
        
        $healthChecks = $this->repo->getAllByScreeningSimple($screeningId, $request->get('per_page', 15));

        return ResponseHelper::success([
            'data' => HealthCheckResource::collection($healthChecks),
            'meta' => PaginateHelper::getPaginate($healthChecks),
            'screening' => $screening->only(['id', 'name'])
        ], __('alert.data_found'));

    } catch (ModelNotFoundException $e) {
        return ResponseHelper::error('Screening not found', 'Screening tidak ditemukan', 404);
    } catch (\Exception $e) {
        return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
    }
}

    public function getParticipantsByScreening(string $screeningId): JsonResponse
    {
        try {
            $healthChecks = $this->repo->getCompletedHealthChecksByScreening($screeningId);

            return ResponseHelper::success([
                'data' => HealthCheckResource::collection($healthChecks)
            ], __('alert.data_found'));

        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }



    public function show(string $id): JsonResponse
    {
        try {
            $data = $this->repo->getHealthCheckWithRiskAssessment($id);

            $resource = new HealthCheckListResource(
                $data['health_check'],
                $data['health_metrics'],
                $data['scores'],
                $data['risk_assessment']
            );

        return ResponseHelper::success(
            $resource,
            __('alert.data_found')
        );

        } catch (ModelNotFoundException $e) {
            return ResponseHelper::error('Health check not found', null, 404);

        } catch (\Exception $e) {
            \Log::error('Error retrieving health check', [
                'id' => $id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return ResponseHelper::error(
                'Unable to retrieve health check data',
                $e->getMessage(),
                400
            );
        }
    }

    public function store(StoreHealthCheckRequest $request): JsonResponse
    {
        try {
            $data = $this->handler->validateHealthCheckData($request->validated());
            $healthCheck = $this->handler->create($data);

            return ResponseHelper::success(
                new HealthCheckResource($healthCheck),
                __('alert.add_success'),
                201
            );
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.add_failed'), $e->getMessage(), 400);
        }
    }


    public function getStats(Request $request): JsonResponse
    {
        try {
            $filters = $request->only([
                'screening_id', 'date_from', 'date_to',
                'status', 'gender', 'age_range'
            ]);
            $stats = $this->repo->getHealthCheckStats($filters);

            return ResponseHelper::success($stats, __('alert.data_found'));
        } catch (Throwable $e) {
            return ResponseHelper::error(__('alert.fetch_data_failed'), $e->getMessage(), 400);
        }
    }

   public function storeMember(StoreHealthCheckMemberRequest $request): JsonResponse
    {
        try {
            $data = $this->handler->validateHealthCheckData($request->validated());

            $healthCheck   = $this->handler->create($data);
            $questionnaires = $this->handler->getAllQuestionnaires();

            return ResponseHelper::success([
                'health_check'   => new HealthCheckResource($healthCheck),
                'questionnaires' => $questionnaires
            ], 'Health check berhasil dibuat');

        } catch (Exception $e) {
            return ResponseHelper::error(
                'Gagal membuat health check: ' . $e->getMessage(),
                null,
                400
            );
        }
    }    

}
