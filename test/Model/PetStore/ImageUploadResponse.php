<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Test\Model\PetStore;

use Haeckel\Marshall\Json;

class ImageUploadResponse implements Json\BiMarshallableInterface
{
    use Json\BiMarshallableTrait;

    public function __construct(
        public readonly int $code,
        public readonly string $type,
        public readonly string $message,
    )
    {
    }
}
