<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Arr\Filter;

interface KV
{
    public function __invoke(mixed $value, int|string $key): bool;
}
