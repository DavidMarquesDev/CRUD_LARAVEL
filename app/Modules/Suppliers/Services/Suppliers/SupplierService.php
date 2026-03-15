<?php

declare(strict_types=1);

namespace App\Modules\Suppliers\Services\Suppliers;

use App\Modules\Suppliers\DTOs\Suppliers\SupplierData;
use App\Modules\Suppliers\Repositories\Contracts\Suppliers\SupplierRepositoryInterface;
use App\Shared\Services\CrudService;
use App\Shared\Services\InputSanitizerService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

/**
 * Application service responsible for supplier business operations.
 *
 * This service sanitizes incoming DTO payloads and delegates persistence
 * operations to the shared CRUD flow and repository contract.
 *
 * @author David <github.com/DavidMarquesDev>
 */
class SupplierService
{
    /**
     * Create a new service instance.
     *
     * @param  SupplierRepositoryInterface  $repository  Supplier repository contract.
     * @param  InputSanitizerService  $sanitizer  Payload sanitization service.
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function __construct(
        private readonly SupplierRepositoryInterface $repository,
        private readonly InputSanitizerService $sanitizer,
    ) {}

    /**
     * Return paginated suppliers.
     *
     * @param  int  $perPage  Number of records per page.
     * @return LengthAwarePaginator Paginated supplier result set.
     *
     * @example
     * $suppliers = $service->list(15);
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return (new CrudService($this->repository))->list($perPage);
    }

    /**
     * Create a supplier from DTO payload.
     *
     * @param  SupplierData  $dto  Supplier input DTO.
     * @return Model Persisted supplier model instance.
     *
     * @example
     * $supplier = $service->create(SupplierData::fromArray($payload));
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function create(SupplierData $dto): Model
    {
        return (new CrudService($this->repository))->create($this->sanitizer->sanitize($dto->toArray()));
    }

    /**
     * Retrieve a supplier by identifier.
     *
     * @param  int  $id  Supplier identifier.
     * @return Model Supplier model instance.
     *
     * @example
     * $supplier = $service->show(10);
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function show(int $id): Model
    {
        return (new CrudService($this->repository))->show($id);
    }

    /**
     * Update a supplier using sanitized DTO payload.
     *
     * @param  int  $id  Supplier identifier.
     * @param  SupplierData  $dto  Supplier update DTO.
     * @return Model Updated supplier model instance.
     *
     * @example
     * $supplier = $service->update(10, SupplierData::fromArray($payload));
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function update(int $id, SupplierData $dto): Model
    {
        return (new CrudService($this->repository))->update($id, $this->sanitizer->sanitize($dto->toArray()));
    }

    /**
     * Delete a supplier by identifier.
     *
     * @param  int  $id  Supplier identifier.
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
