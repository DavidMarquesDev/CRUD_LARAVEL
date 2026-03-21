<?php

declare(strict_types=1);

namespace App\Modules\Customers\Services\Customers;

use App\Modules\Customers\DTOs\Customers\CustomerData;
use App\Modules\Customers\Repositories\Contracts\Customers\CustomerRepositoryInterface;
use App\Shared\Services\CrudService;
use App\Shared\Services\InputSanitizerService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

/**
 * Application service responsible for customer business operations.
 *
 * This service sanitizes incoming DTO payloads and delegates persistence
 * operations to the shared CRUD flow and repository contract.
 *
 * @author David <github.com/DavidMarquesDev>
 */
class CustomerService
{
    /**
     * Create a new service instance.
     *
     * @param  CustomerRepositoryInterface  $repository  Customer repository contract.
     * @param  InputSanitizerService  $sanitizer  Payload sanitization service.
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function __construct(
        private readonly CustomerRepositoryInterface $repository,
        private readonly InputSanitizerService $sanitizer,
    ) {}

    /**
     * Return paginated customers.
     *
     * @param  int  $perPage  Number of records per page.
     * @return LengthAwarePaginator Paginated customer result set.
     *
     * @example
     * $customers = $service->list(15);
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return (new CrudService($this->repository))->list($perPage);
    }

    /**
     * Create a customer from DTO payload.
     *
     * @param  CustomerData  $dto  Customer input DTO.
     * @return Model Persisted customer model instance.
     *
     * @example
     * $customer = $service->create(CustomerData::fromArray($payload));
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function create(CustomerData $dto): Model
    {
        return (new CrudService($this->repository))->create($this->sanitizer->sanitize($dto->toArray()));
    }

    /**
     * Retrieve a customer by identifier.
     *
     * @param  int  $id  Customer identifier.
     * @return Model Customer model instance.
     *
     * @example
     * $customer = $service->show(10);
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function show(int $id): Model
    {
        return (new CrudService($this->repository))->show($id);
    }

    /**
     * Update a customer using sanitized DTO payload.
     *
     * @param  int  $id  Customer identifier.
     * @param  CustomerData  $dto  Customer update DTO.
     * @return Model Updated customer model instance.
     *
     * @example
     * $customer = $service->update(10, CustomerData::fromArray($payload));
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function update(int $id, CustomerData $dto): Model
    {
        return (new CrudService($this->repository))->update($id, $this->sanitizer->sanitize($dto->toArray()));
    }

    /**
     * Delete a customer by identifier.
     *
     * @param  int  $id  Customer identifier.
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
