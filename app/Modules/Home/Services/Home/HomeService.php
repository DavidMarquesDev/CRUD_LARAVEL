<?php
declare(strict_types=1);

namespace App\Modules\Home\Services\Home;

class HomeService
{
    public function payload(): array
    {
        return [
            'name' => 'crud-vendas',
            'status' => 'ok',
            'version' => 'v1',
        ];
    }
}
