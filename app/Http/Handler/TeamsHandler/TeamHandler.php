<?php

namespace App\Http\Handler\TeamsHandler;

use App\Helpers\UploadHelper;
use App\Repositories\TeamRepository;
use Illuminate\Http\UploadedFile;

class TeamHandler
{
    protected $teamRepo;

    public function __construct(TeamRepository $teamRepository)
    {
        $this->teamRepo = $teamRepository;
    }

    public function handleCreateTeam(array $data)
    {
        $data['published'] = $data['published'] ?? false;

        if (isset($data['images']) && $data['images'] instanceof UploadedFile) {
            $data['images'] = UploadHelper::uploadImage($data['images'], 'team');
        }

        return $this->teamRepo->store($data);
    }

    public function handleUpdateTeam(mixed $id, array $data)
    {
        $team = $this->teamRepo->getById($id);

        if (isset($data['images']) && $data['images'] instanceof UploadedFile) {
            if ($team->images) {
                UploadHelper::deleteFile($team->images);
            }
            $data['images'] = UploadHelper::uploadImage($data['images'], 'team');
        }
        
        $this->teamRepo->update($id, $data);
        return $this->teamRepo->getById($id);
    }

    public function handleDeleteTeam(mixed $id)
    {
        $team = $this->teamRepo->getById($id);

        if ($team->images) {
            UploadHelper::deleteFile($team->images);
        }

        return $this->teamRepo->delete($id);
    }

    public function handleForceDeleteTeam(mixed $id)
    {
        $team = $this->teamRepo->getById($id);

        if ($team->images) {
            UploadHelper::deleteFile($team->images);
        }

        return $this->teamRepo->forceDelete($id);
    }

    public function handleTeamsStats()
    {
        $totalTeam = $this->teamRepo->getAll();
        $trashedTeam = $this->teamRepo->getTrashed(999);

        return [
            'total' => $totalTeam->count(),
            'trashed' => $trashedTeam->total()
        ];
    }
}