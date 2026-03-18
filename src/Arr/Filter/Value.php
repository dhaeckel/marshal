<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Arr\Filter;

interface Value
{
    public function __invoke(mixed $val): bool;
}
