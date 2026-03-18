<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Arr;

interface Marshallable
{
    /** @return array<string,mixed> */
    public function marshallToArray(
        null|Filter\KV|Filter\Key|Filter\Value $filter = null,
    ): array;
}
