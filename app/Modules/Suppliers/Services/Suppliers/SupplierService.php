<?php
declare(strict_types=1);

namespace App\Modules\Suppliers\Services\Suppliers;

use App\Modules\Suppliers\DTOs\Suppliers\SupplierData;
use App\Modules\Suppliers\Repositories\Contracts\Suppliers\SupplierRepositoryInterface;
use App\Shared\Services\CrudService;
use App\Shared\Services\InputSanitizerService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class SupplierService
{
    public function __construct(
        private readonly SupplierRepositoryInterface $repository,
        private readonly InputSanitizerService $sanitizer,
    )
    {
    }

    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return (new CrudService($this->repository))->list($perPage);
    }

    public function create(SupplierData $dto): Model
    {
        return (new CrudService($this->repository))->create($this->sanitizer->sanitize($dto->toArray()));
    }

    public function show(int $id): Model
    {
        return (new CrudService($this->repository))->show($id);
    }

    public function update(int $id, SupplierData $dto): Model
    {
        return (new CrudService($this->repository))->update($id, $this->sanitizer->sanitize($dto->toArray()));
    }

    public function delete(int $id): void
    {
        (new CrudService($this->repository))->delete($id);
    }
}
