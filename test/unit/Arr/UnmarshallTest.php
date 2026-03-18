<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Test\Unit\Arr;

use Haeckel\Marshall\Arr\UnmarshallableTrait;
use Haeckel\Marshall\Arr\UnmarshalResult;
use Haeckel\Marshall\Json\BiMarshallableTrait;
use Haeckel\Marshall\Test\Model\PetStore\Category;
use Haeckel\Marshall\Test\Model\PetStore\ImageUploadResponse;
use Haeckel\Marshall\Test\Model\PetStore\PhotoUrls;
use Haeckel\Marshall\Test\Model\PetStore\Tag;
use Haeckel\Marshall\Test\Model\PetStore\Tags;
use Haeckel\Marshall\Test\Model\PetStore\PetResponse;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\CoversTrait;
use PHPUnit\Framework\TestCase;

#[CoversTrait(BiMarshallableTrait::class)]
#[CoversClass(UnmarshalResult::class)]
#[CoversTrait(UnmarshallableTrait::class)]
class UnmarshallTest extends TestCase
{
    public function testPetstoreResponseUnmarshall(): void
    {
        $json = (
            <<<'JSON'
            {
                "id": 1,
                "name": "doggie",
                "category": {
                    "id": 1,
                    "name": "Dogs"
                },
                "photoUrls": [
                    "string"
                ],
                "tags": [
                    {
                        "id": 0,
                        "name": "string"
                    }
                ],
                "status": "available"
            }
            JSON
        );
        $response = PetResponse::unmarshallFromJson($json);

        $this->assertEquals(
            new PetResponse(
                id: 1,
                name: "doggie",
                category: new Category(id: 1, name: "Dogs"),
                photoUrls: new PhotoUrls("string"),
                tags: new Tags(new Tag(id: 0, name: "string")),
                status: "available",
            ),
            $response,
        );
    }

    public function testUploadImageReponseUnmarshal(): void
    {
        $json = (
            <<<'JSON'
            {
                "code": 0,
                "type": "string",
                "message": "string"
            }
            JSON
        );

        $this->assertEquals(
            new ImageUploadResponse(code: 0, type: "string", message: "string"),
            ImageUploadResponse::unmarshallFromJson($json)
        );
    }
}
