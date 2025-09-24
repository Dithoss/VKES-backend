<?php

namespace App\Http\Handler;

use Exception;
use App\Enums\UserRoleEnum;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class UserHandler
{
    protected $repository;

    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
    }

    public function createUser(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        unset($data['password_confirmation']);

        $user = $this->repository->store($data);
        if (!$user) {
            throw new Exception('Gagal menambah user');
        }

        $roleValue = $data['role'];
        if ($roleValue instanceof UserRoleEnum) {
            $roleValue = $roleValue->value;
        }

        $user->syncRoles([$roleValue]);

        return $user;
    }

    public function updateUser(string $id, array $data)
    {
        $user = $this->repository->show($id);
        if (!$user) {
            throw new Exception('User tidak ditemukan');
        }

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return $user->fresh();
    }
}