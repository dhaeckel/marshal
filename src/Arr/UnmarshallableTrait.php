<?php

declare(strict_types=1);

namespace Haeckel\Marshall\Arr;

use Haeckel\Marshall\{SerializedName, UnmarshalEx, UnmarshalFactoryMethod};

trait UnmarshallableTrait
{
    /** @var array<string,mixed> */
    public static function unmarshallFromArray(array $data): static
    {
        $refClass = new \ReflectionClass(self::class);
        $method = self::getUnmarshalFactoryMethod($refClass);
        if ($method === null) {
            throw new UnmarshalEx(
                'No unmarshal factory method found for class ' . self::class,
            );
        }
        $args = self::createArgs($data, $method->getParameters());
        $lastParam = \end($method->getParameters());
        // flatten variadic args if last param is variadic and provided arg is iterable (e.g. array)
        // TODO: needs handling when type hint is array or union containing array
        if ($lastParam !== false && $lastParam->isVariadic() && \is_iterable(end(($args)))) {
            $lastArg = array_pop($args);
            foreach ($lastArg as $item) {
                $args[] = $item;
            }
        }

        if ($method->isConstructor()) {
            return $refClass->newInstanceArgs($args);
        }

        return $method->invokeArgs(null, $args);
    }

    private static function getUnmarshalFactoryMethod(\ReflectionClass $refClass): ?\ReflectionMethod
    {
        foreach ($refClass->getMethods(\ReflectionMethod::IS_PUBLIC) as $method) {
            $attributes = $method->getAttributes(UnmarshalFactoryMethod::class);
            if ($attributes !== []) {
                if (! $method->isStatic()) {
                    throw new UnmarshalEx(
                        'Unmarshal factory method ' . $method->getName() . ' must be static',
                    );
                }
                return $method;
            }
        }

        return $refClass->getConstructor();
    }

    /**
     * @param \ReflectionParameter[] $params
     *
     * @return mixed[]
     */
    private static function createArgs(array $data, array $params): array
    {
        $args = [];

        foreach ($params as $param) {
            $attrs = $param->getAttributes(SerializedName::class);
            $key = $attrs !== [] ? $attrs[0]->newInstance()->name : $param->getName();
            $val = $param->isVariadic() ? $data : $data[$key] ?? null; // for variadic params, pass whole data to handle unpacking in unmarshalParam
            $args[$param->getPosition()] = self::unmarshalParam($param, $val);
        }

        return $args;
    }

    /** @throws UnmarshalEx */
    private static function unmarshalParam(\ReflectionParameter $param, mixed $val): mixed
    {
        $type = $param->getType();
        if ($type instanceof \ReflectionIntersectionType) {
            throw new UnmarshalEx(
                'intersection types are not supported: ' . $param->getName(),
            );
        }

        if ($type === null) {
            return $val; // cannot infer requested type, handle same as mixed: return as-is
        }

        if ($val === null) {
            if ($type->allowsNull()) {
                return $val;
            }
            if ($param->isDefaultValueAvailable()) {
                return $param->getDefaultValue();
            }

            throw new UnmarshalEx(
                'Null value provided for non-nullable parameter ' . $param->getName(),
            );
        }

        $isSingleType = $type instanceof \ReflectionNamedType;

        if ($isSingleType) {
            $res = self::unmarshalSingleType($param, $type, $val);
            if (! $res->ok) {
                throw new UnmarshalEx($res->error);
            }

            return $res->data;
        }

        // try all types of union type, if any matches return, otherwise throw error
        foreach ($type->getTypes() as $singleType) {
            if ($singleType instanceof \ReflectionIntersectionType) {
                continue; // skip intersection types, as they are not supported
            }
            $res = self::unmarshalSingleType($param, $singleType, $val);
            if ($res->ok) {
                return $res->data;
            }
        }

        throw new UnmarshalEx(
            'Value provided for param ' . $param->getName() . ' did not match any of the expected types'
        );
    }

    private static function unmarshalSingleType(
        \ReflectionParameter $param,
        \ReflectionNamedType $type,
        mixed $val,
    ): UnmarshalResult {
        if ($type->isBuiltin()) {
            if ($type->getName() === 'mixed') {
                return new UnmarshalResult($val); // accept any type if requested type is mixed
            }

            if ($param->isVariadic()) {
                if (\is_iterable($val)) {
                    if (($type->getName() === 'array' && \is_array($val))) {
                        return new UnmarshalResult($val); // won't unpack arrays
                    }
                    $args = [];
                    foreach ($val as $item) {
                        if (! self::isOfBultinType($item, $type->getName())) {
                            return new UnmarshalResult(
                                null,
                                false,
                                'Invalid value provided for parameter, expected iterable of ' . $type->getName() . ': ' . $param->getName(),
                            );
                        }
                        $args[] = $item;
                    }

                    return new UnmarshalResult($args);
                }

                if (! self::isOfBultinType($val, $type->getName())) {
                    return new UnmarshalResult(
                        null,
                        false,
                        'Invalid value provided for parameter, expected iterable of ' . $type->getName() . ': ' . $param->getName(),
                    );
                }
                return new UnmarshalResult($val);
            }

            // scalar type matching
            $isOfType = self::isOfBultinType($val, $type->getName());

            if ($isOfType) {
                return new UnmarshalResult($val); // already of accepted builtin type
            }

            // array handling
            if ($type->getName() === 'array') {
                if ($val instanceof \stdClass) {
                    return new UnmarshalResult((array) $val); // cast objects to arrays if requested type is array
                }
            }

            // object handling
            if ($type->getName() === 'object') {
                if (\is_array($val)) {
                    return new UnmarshalResult((object) $val); // cast arrays to objects if requested type is object
                }
            }

            return new UnmarshalResult(
                null,
                false,
                'Invalid value provided for parameter, needs : ' . $param->getType(),
            );
        }

        $refClass = new \ReflectionClass($type->getName());
        if (! $refClass->implementsInterface(Unmarshallable::class)) {
            return new UnmarshalResult(
                null,
                false,
                'Class ' . $type->getName() . ' does not implement Unmarshallable interface',
            );
        }

        if ($param->isVariadic()) {
            if (\is_iterable($val)) {
                $args = [];
                foreach ($val as $item) {
                    $args[] = $refClass->getMethod('unmarshallFromArray')->invoke(null, $item);
                }

                return new UnmarshalResult($args);
            }
        }

        return new UnmarshalResult(
            $refClass->getMethod('unmarshallFromArray')->invoke(null, $val)
        );
    }

    private static function isOfBultinType(mixed $val, string $type): bool
    {
        return match ($type) {
            'bool' => \is_bool($val),
            'int' => \is_int($val),
            'float' => \is_float($val),
            'string' => \is_string($val),
            'array' => \is_array($val),
            'object' => \is_object($val),
            default => false,
        };
    }
}
