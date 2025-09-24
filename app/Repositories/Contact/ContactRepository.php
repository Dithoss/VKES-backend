<?php

namespace App\Repositories\Contact;

use App\Helpers\QueryFilterHelper;
use App\Interfaces\Contact\ContactInterface;
use App\Models\Contact;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactRepository extends BaseRepository implements ContactInterface
{
    public function __construct(Contact $model)
    {
        $this->model = $model;
    }

    public function paginate(int $pagination = 10): LengthAwarePaginator
    {
        return $this->model->orderBy('created_at', 'desc')->paginate($pagination);
    }

    public function getAll(): mixed
    {
        return $this->model->orderBy('created_at', 'desc')->get();
    }

    public function getAllContacts(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery();
        $searchColumns = ['full_name', 'email', 'phone_number'];

        QueryFilterHelper::applyFilters($query, $filters, $searchColumns);
        QueryFilterHelper::applySorting($query, $filters);

        return $query->paginate($perPage);
    }

    public function getContatcById(mixed $id): ?Contact
    {
        return $this->model->find($id);
    }

    public function createContact(array $data): Contact
    {
        return $this->model->create($data);
    }

    public function deleteContact(int $id): bool
    {
        $contact = $this->getContatcById($id);
        if (!$contact) {
            return false;
        }

        return $contact->delete();
    }

    public function getTrashedContacts(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->onlyTrashed()->orderBy('deleted_at', 'desc')->paginate($perPage);
    }

    public function searchContacts(string $keyword, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_lengkap', 'LIKE', "%{$keyword}%")
                        ->orWhere('email', 'LIKE', "%{$keyword}%")
                        ->orWhere('no_telp', 'LIKE', "%{$keyword}%")
                        ->orWhere('pesan', 'LIKE', "%{$keyword}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
