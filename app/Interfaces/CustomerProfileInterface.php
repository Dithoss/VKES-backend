<?php

namespace App\Interfaces;

use App\Models\User;

interface CustomerProfileInterface
{
    public function findById(string $id): ?User;

    public function update(User $user, array $data): User;
}