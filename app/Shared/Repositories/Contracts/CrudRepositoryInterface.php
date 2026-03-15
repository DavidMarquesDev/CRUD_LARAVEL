<?php
declare(strict_types=1);

namespace App\Shared\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

interface CrudRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function create(array $payload): Model;

    public function findOrFail(int $id): Model;

    public function update(int $id, array $payload): Model;

    public function delete(int $id): void;
}
