<?php
declare(strict_types=1);

namespace App\Shared\Repositories\Eloquent;

use App\Shared\Repositories\Contracts\CrudRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class CrudRepository implements CrudRepositoryInterface
{
    public function __construct(private readonly Model $model)
    {
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->newQuery()->paginate($perPage);
    }

    public function create(array $payload): Model
    {
        return $this->model->newQuery()->create($payload);
    }

    public function findOrFail(int $id): Model
    {
        return $this->model->newQuery()->findOrFail($id);
    }

    public function update(int $id, array $payload): Model
    {
        $entity = $this->findOrFail($id);
        $entity->fill($payload);
        $entity->save();

        return $entity;
    }

    public function delete(int $id): void
    {
        $entity = $this->findOrFail($id);
        $entity->delete();
    }
}
