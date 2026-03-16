<?php

declare(strict_types=1);

namespace App\Modules\Companies\Services\Companies;

use App\Modules\Companies\DTOs\Companies\CompanyData;
use App\Modules\Companies\Repositories\Contracts\Companies\CompanyRepositoryInterface;
use App\Shared\Services\CrudService;
use App\Shared\Services\InputSanitizerService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

/**
 * Application service responsible for company business operations.
 *
 * This service sanitizes incoming DTO payloads and delegates persistence
 * operations to the shared CRUD flow and repository contract.
 *
 * @author David <github.com/DavidMarquesDev>
 */
class CompanyService
{
    /**
     * Create a new service instance.
     *
     * @param  CompanyRepositoryInterface  $repository  Company repository contract.
     * @param  InputSanitizerService  $sanitizer  Payload sanitization service.
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function __construct(
        private readonly CompanyRepositoryInterface $repository,
        private readonly InputSanitizerService $sanitizer,
    ) {}

    /**
     * Return paginated companies.
     *
     * @param  int  $perPage  Number of records per page.
     * @return LengthAwarePaginator Paginated company result set.
     *
     * @example
     * $companies = $service->list(15);
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return (new CrudService($this->repository))->list($perPage);
    }

    /**
     * Create a company from DTO payload.
     *
     * @param  CompanyData  $dto  Company input DTO.
     * @return Model Persisted company model instance.
     *
     * @example
     * $company = $service->create(CompanyData::fromArray($payload));
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function create(CompanyData $dto): Model
    {
        return (new CrudService($this->repository))->create($this->sanitizer->sanitize($dto->toArray()));
    }

    /**
     * Retrieve a company by identifier.
     *
     * @param  int  $id  Company identifier.
     * @return Model Company model instance.
     *
     * @example
     * $company = $service->show(10);
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function show(int $id): Model
    {
        return (new CrudService($this->repository))->show($id);
    }

    /**
     * Update a company using sanitized DTO payload.
     *
     * @param  int  $id  Company identifier.
     * @param  CompanyData  $dto  Company update DTO.
     * @return Model Updated company model instance.
     *
     * @example
     * $company = $service->update(10, CompanyData::fromArray($payload));
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function update(int $id, CompanyData $dto): Model
    {
        return (new CrudService($this->repository))->update($id, $this->sanitizer->sanitize($dto->toArray()));
    }

    /**
     * Delete a company by identifier.
     *
     * @param  int  $id  Company identifier.
     *
     * @example
     * $service->delete(10);
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function delete(int $id): void
    {
        (new CrudService($this->repository))->delete($id);
    }
}
