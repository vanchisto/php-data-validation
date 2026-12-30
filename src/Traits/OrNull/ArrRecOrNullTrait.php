<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\OrNull;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait ArrRecOrNullTrait
{
    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, mixed>|null $value
     */
    public static function isArrRecOrNull(mixed $value): bool
    {
        return static::isNull($value) || static::isArrRec($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, mixed>|null $value
     */
    public static function isArrRecLenOrNull(mixed $value): bool
    {
        return static::isNull($value) || static::isArrRecLen($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{}|null $value
     */
    public static function isEmptyArrRecOrNull(mixed $value): bool
    {
        return static::isNull($value) || static::isEmptyArrRec($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: mixed}|null $value
     */
    public static function isArrRecSoloOrNull(mixed $value): bool
    {
        return static::isNull($value) || static::isArrRecSolo($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: mixed, non-empty-string: mixed}|null $value
     */
    public static function isArrRecPairOrNull(mixed $value): bool
    {
        return static::isNull($value) || static::isArrRecPair($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed}|null $value
     */
    public static function isArrRecTrioOrNull(mixed $value): bool
    {
        return static::isNull($value) || static::isArrRecTrio($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed}|null $value
     */
    public static function isArrRecQuadOrNull(mixed $value): bool
    {
        return static::isNull($value) || static::isArrRecQuad($value);
    }
}
