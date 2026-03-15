<?php
declare(strict_types=1);

namespace App\Modules\Products\Repositories\Eloquent\Products;

use App\Modules\Products\Models\Product;
use App\Modules\Products\Repositories\Contracts\Products\ProductRepositoryInterface;
use App\Shared\Repositories\Eloquent\CrudRepository;

class ProductRepository extends CrudRepository implements ProductRepositoryInterface
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }
}
