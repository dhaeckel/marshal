<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Arr\Filter;

class FilterNull implements Value
{
    public function __invoke(mixed $val): bool
    {
        return $val !== null;
    }
}
