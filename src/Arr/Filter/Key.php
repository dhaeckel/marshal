<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Arr\Filter;

interface Key
{
    public function __invoke(int|string $key): bool;
}
