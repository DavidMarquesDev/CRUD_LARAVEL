<?php
declare(strict_types=1);

namespace App\Modules\Companies\Services\Companies;

use App\Modules\Companies\DTOs\Companies\CompanyData;
use App\Modules\Companies\Repositories\Contracts\Companies\CompanyRepositoryInterface;
use App\Shared\Services\CrudService;
use App\Shared\Services\InputSanitizerService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class CompanyService
{
    public function __construct(
        private readonly CompanyRepositoryInterface $repository,
        private readonly InputSanitizerService $sanitizer,
    )
    {
    }

    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return (new CrudService($this->repository))->list($perPage);
    }

    public function create(CompanyData $dto): Model
    {
        return (new CrudService($this->repository))->create($this->sanitizer->sanitize($dto->toArray()));
    }

    public function show(int $id): Model
    {
        return (new CrudService($this->repository))->show($id);
    }

    public function update(int $id, CompanyData $dto): Model
    {
        return (new CrudService($this->repository))->update($id, $this->sanitizer->sanitize($dto->toArray()));
    }

    public function delete(int $id): void
    {
        (new CrudService($this->repository))->delete($id);
    }
}
