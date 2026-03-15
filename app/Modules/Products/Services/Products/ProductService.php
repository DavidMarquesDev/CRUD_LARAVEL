<?php
declare(strict_types=1);

namespace App\Modules\Products\Services\Products;

use App\Modules\Products\DTOs\Products\ProductData;
use App\Modules\Products\Repositories\Contracts\Products\ProductRepositoryInterface;
use App\Shared\Services\CrudService;
use App\Shared\Services\InputSanitizerService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $repository,
        private readonly InputSanitizerService $sanitizer,
    )
    {
    }

    public function list(int $perPage = 15): LengthAwarePaginator
    {
        return (new CrudService($this->repository))->list($perPage);
    }

    public function create(ProductData $dto): Model
    {
        return (new CrudService($this->repository))->create($this->sanitizer->sanitize($dto->toArray()));
    }

    public function show(int $id): Model
    {
        return (new CrudService($this->repository))->show($id);
    }

    public function update(int $id, ProductData $dto): Model
    {
        return (new CrudService($this->repository))->update($id, $this->sanitizer->sanitize($dto->toArray()));
    }

    public function delete(int $id): void
    {
        (new CrudService($this->repository))->delete($id);
    }
}
