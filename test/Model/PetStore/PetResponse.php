<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Test\Model\PetStore;

use Haeckel\Marshall\Json\BiMarshallableInterface;
use Haeckel\Marshall\Json\BiMarshallableTrait;

class PetResponse implements BiMarshallableInterface
{
    use BiMarshallableTrait;

    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly Category $category,
        public readonly PhotoUrls $photoUrls,
        public readonly Tags $tags,
        public readonly string $status,
    ){
    }
}
