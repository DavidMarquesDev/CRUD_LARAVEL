<?php
declare(strict_types=1);

namespace App\Modules\Suppliers\Repositories\Eloquent\Suppliers;

use App\Modules\Suppliers\Models\Supplier;
use App\Modules\Suppliers\Repositories\Contracts\Suppliers\SupplierRepositoryInterface;
use App\Shared\Repositories\Eloquent\CrudRepository;

class SupplierRepository extends CrudRepository implements SupplierRepositoryInterface
{
    public function __construct(Supplier $model)
    {
        parent::__construct($model);
    }
}
