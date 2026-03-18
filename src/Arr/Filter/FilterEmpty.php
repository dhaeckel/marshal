<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Arr\Filter;

class FilterEmpty implements Value
{
    public function __invoke(mixed $val): bool
    {
        return ! empty($val);
    }
}
