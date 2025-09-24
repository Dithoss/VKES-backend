<?php

namespace App\Repositories;

use App\Interfaces\CustomerProfileInterface;
use App\Models\User;

class CustomerProfileRepository implements CustomerProfileInterface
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
