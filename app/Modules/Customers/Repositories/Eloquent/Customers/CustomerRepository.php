<?php
declare(strict_types=1);

namespace App\Modules\Customers\Repositories\Eloquent\Customers;

use App\Modules\Customers\Models\Customer;
use App\Modules\Customers\Repositories\Contracts\Customers\CustomerRepositoryInterface;
use App\Shared\Repositories\Eloquent\CrudRepository;

class CustomerRepository extends CrudRepository implements CustomerRepositoryInterface
{
    public function __construct(Customer $model)
    {
        parent::__construct($model);
    }
}
