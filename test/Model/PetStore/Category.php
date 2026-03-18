<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Test\Model\PetStore;

use Haeckel\Marshall\Json;

class Category implements Json\BiMarshallableInterface
{
    use Json\MarshallableTrait;
    use Json\UnmarshallableTrait;

    public function __construct(
        public readonly int $id,
        public readonly string $name,
    ) {
    }
}
