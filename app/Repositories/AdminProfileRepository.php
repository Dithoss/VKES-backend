<?php

namespace App\Repositories;

use App\Interfaces\AdminProfileInterface;
use App\Models\User;

class AdminProfileRepository implements AdminProfileInterface
{
    public function findById(string $id): ?User
    {
        return User::find($id);
    }

    public function update(User $user, array $data): User
    {
        $user->fill($data);
        $user->save();
        return $user;
    }
}
