<?php

declare(strict_types=1);

namespace App\Shared\Services;

use Mews\Purifier\Facades\Purifier;

class InputSanitizerService
{
    public function sanitize(array $payload): array
    {
        $sanitized = [];

        foreach ($payload as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = $this->sanitize($value);

                continue;
            }

            if (! is_string($value)) {
                $sanitized[$key] = $value;

                continue;
            }

            $sanitized[$key] = trim(Purifier::clean($value));
        }

        return $sanitized;
    }
}
