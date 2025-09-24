<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use App\Helpers\PaginateHelper;
use App\Helpers\ResponseHelper;
use App\Http\Handler\TeamsHandler\TeamHandler;
use App\Http\Requests\Team\StoreTeamRequest;
use App\Http\Requests\Team\UpdateTeamRequest;
use App\Repositories\TeamRepository;
use App\Resources\Team\TeamResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Resources\Team\TeamPaginateResource;

class TeamController extends Controller
{
    protected $handler;
    protected $teamRepo;

    public function __construct(TeamHandler $teamHandler, TeamRepository $teamRepository)
    {
        $this->handler = $teamHandler;
        $this->teamRepo = $teamRepository;
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $keyword = $request->get('search');
            $perPage = $request->get('per_page', 10);
            $sortBy  = $request->get('sort_by', 'desc');

            $teams = $this->teamRepo->search($keyword, $perPage, $sortBy);

            return ResponseHelper::success(
                TeamPaginateResource::make($teams, PaginateHelper::getPaginate($teams)),
                trans('Data tim'),
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function show(string $id): JsonResponse
    {
        try {
            $team = $this->teamRepo->getById($id);

            return ResponseHelper::success(
                new TeamResource($team),
                "Detail tim"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal mendapatkan detail tim");
        }
    }

    public function showBySlug(string $slug): JsonResponse
    {
        try {
            $team = $this->teamRepo->getBySlug($slug);

            return ResponseHelper::success(
                new TeamResource($team),
                "Detail tim"
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: "Gagal mendapatkan detail tim");
        }
    }

    public function store(StoreTeamRequest $request): JsonResponse
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $team = $this->handler->handleCreateTeam($data);

            DB::commit();
            return ResponseHelper::success(
                new TeamResource($team),
                "Data tim berhasil ditambahkan"
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function update(UpdateTeamRequest $request, Team $team): JsonResponse
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $updatedTeam = $this->handler->handleUpdateTeam($team->id, $data);

            DB::commit();
            return ResponseHelper::success(
                new TeamResource($updatedTeam),
                "Data tim berhasil diperbarui"
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: "Gagal memperbarui data tim");
        }
    }

    public function destroy(Team $team): JsonResponse
    {
        DB::beginTransaction();
        try {
            $this->handler->handleDeleteTeam($team->id);

            DB::commit();
            return ResponseHelper::success(message: "Data tim berhasil dihapus (soft delete)");
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: "Gagal menghapus data tim");
        }
    }

    public function cards(): JsonResponse
    {
        try {
            $stats = $this->handler->handleTeamsStats();

            return ResponseHelper::success(
                $stats,
                trans('alert.fetch_data_success')
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function trash(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 10);
            $teams = $this->teamRepo->getTrashed($perPage);

            return ResponseHelper::success(
                TeamPaginateResource::make($teams, PaginateHelper::getPaginate($teams)),
                "Berhasil mendapatkan data tim yang terhapus",
                pagination: true
            );
        } catch (\Throwable $th) {
            return ResponseHelper::error(message: $th->getMessage());
        }
    }

    public function restore(string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $this->teamRepo->restore($id);

            DB::commit();
            return ResponseHelper::success(message: "Data tim berhasil dikembalikan");
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: "Gagal mengembalikan data tim");
        }
    }

    public function forceDelete(string $id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $this->handler->handleForceDeleteTeam($id);

            DB::commit();
            return ResponseHelper::success(message: "Data tim berhasil dihapus permanen");
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseHelper::error(message: $th->getMessage());
        }
    }
}
