<?php
declare(strict_types=1);

namespace App\Modules\Customers\Services\Customers;

use App\Modules\Customers\DTOs\Customers\CustomerData;
use App\Modules\Customers\Repositories\Contracts\Customers\CustomerRepositoryInterface;
use App\Shared\Services\CrudService;
use App\Shared\Services\InputSanitizerService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class CustomerService
{
    public function __construct(
        private readonly CustomerRepositoryInterface $repository,
        private readonly InputSanitizerService $sanitizer,
    )
    {
    }

    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return (new CrudService($this->repository))->list($perPage);
    }

    public function create(CustomerData $dto): Model
    {
        return (new CrudService($this->repository))->create($this->sanitizer->sanitize($dto->toArray()));
    }

    public function show(int $id): Model
    {
        return (new CrudService($this->repository))->show($id);
    }

    public function update(int $id, CustomerData $dto): Model
    {
        return (new CrudService($this->repository))->update($id, $this->sanitizer->sanitize($dto->toArray()));
    }

    public function delete(int $id): void
    {
        (new CrudService($this->repository))->delete($id);
    }
}
