<?php

declare(strict_types=1);

namespace App\Modules\Home\Services\Home;

/**
 * Application service for home endpoint payload generation.
 *
 * This service provides lightweight API metadata used as
 * a health-check style response.
 *
 * @author David <github.com/DavidMarquesDev>
 */
class HomeService
{
    /**
     * Build basic API metadata payload.
     *
     * @return array{name:string,status:string,version:string} Home endpoint payload.
     *
     * @example
     * $data = $service->payload();
     *
     * @author David <github.com/DavidMarquesDev>
     */
    public function payload(): array
    {
        return [
            'name' => 'crud-vendas',
            'status' => 'ok',
            'version' => 'v1',
        ];
    }
}
