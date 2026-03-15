<?php

declare(strict_types=1);

namespace App\Modules\Products\Services\Products;

use App\Modules\Products\DTOs\Products\ProductData;
use App\Modules\Products\Repositories\Contracts\Products\ProductRepositoryInterface;
use App\Shared\Services\CrudService;
use App\Shared\Services\InputSanitizerService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

/**
 * Application service responsible for product business operations.
 *
 * This service sanitizes incoming DTO payloads and delegates persistence
 * operations to the shared CRUD flow and repository contract.
 *
 * @author David <github.com/DavidMarquesDev>
 */
class ProductService
{
    /**
     * Create a new service instance.
     *
     * @param  ProductRepositoryInterface  $repository  Product repository contract.
     * @param  InputSanitizerService  $sanitizer  Payload sanitization service.
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function __construct(
        private readonly ProductRepositoryInterface $repository,
        private readonly InputSanitizerService $sanitizer,
    ) {}

    /**
     * Return paginated products.
     *
     * @param  int  $perPage  Number of records per page.
     * @return LengthAwarePaginator Paginated product result set.
     *
     * @example
     * $products = $service->list(15);
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return (new CrudService($this->repository))->list($perPage);
    }

    /**
     * Create a product from DTO payload.
     *
     * @param  ProductData  $dto  Product input DTO.
     * @return Model Persisted product model instance.
     *
     * @example
     * $product = $service->create(ProductData::fromArray($payload));
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function create(ProductData $dto): Model
    {
        return (new CrudService($this->repository))->create($this->sanitizer->sanitize($dto->toArray()));
    }

    /**
     * Retrieve a product by identifier.
     *
     * @param  int  $id  Product identifier.
     * @return Model Product model instance.
     *
     * @example
     * $product = $service->show(10);
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function show(int $id): Model
    {
        return (new CrudService($this->repository))->show($id);
    }

    /**
     * Update a product using sanitized DTO payload.
     *
     * @param  int  $id  Product identifier.
     * @param  ProductData  $dto  Product update DTO.
     * @return Model Updated product model instance.
     *
     * @example
     * $product = $service->update(10, ProductData::fromArray($payload));
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function update(int $id, ProductData $dto): Model
    {
        return (new CrudService($this->repository))->update($id, $this->sanitizer->sanitize($dto->toArray()));
    }

    /**
     * Delete a product by identifier.
     *
     * @param  int  $id  Product identifier.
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
