<?php
declare(strict_types=1);

namespace App\Shared\Services;

use App\Shared\Repositories\Contracts\CrudRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class CrudService
{
    public function __construct(private readonly CrudRepositoryInterface $repository)
    {
    }

    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage);
    }

    public function create(array $payload): Model
    {
        return $this->repository->create($payload);
    }

    public function show(int $id): Model
    {
        return $this->repository->findOrFail($id);
    }

    public function update(int $id, array $payload): Model
    {
        return $this->repository->update($id, $payload);
    }

    public function delete(int $id): void
    {
        $this->repository->delete($id);
    }
}
