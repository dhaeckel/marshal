<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Json;

use Haeckel\Marshall\{Arr, Arr\Filter};

trait MarshallableTrait
{
    use Arr\MarshallableTrait;

    /** @return array<string,mixed> */
    public function jsonSerialize(): array
    {
        return $this->marshallToArray($this->getFilter());
    }

    public function getFilter(): null|Filter\KV|Filter\Key|Filter\Value
    {
        return null;
    }
}
