<?php
declare(strict_types=1);

namespace App\Modules\Companies\Repositories\Eloquent\Companies;

use App\Modules\Companies\Models\Company;
use App\Modules\Companies\Repositories\Contracts\Companies\CompanyRepositoryInterface;
use App\Shared\Repositories\Eloquent\CrudRepository;

class CompanyRepository extends CrudRepository implements CompanyRepositoryInterface
{
    public function __construct(Company $model)
    {
        parent::__construct($model);
    }
}
