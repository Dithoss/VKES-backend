<?php

namespace App\Repositories\Interfaces;

interface BaseRepositoryInterface
{
    public function getAll(array $columns = ['*']);
    public function findById(int|string $id);
    public function store(array $data);
    public function update(int|string $id, array $data);
    public function delete(int|string $id);
}
