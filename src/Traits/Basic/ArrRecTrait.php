<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\Basic;

use function count;
use function is_array;

trait ArrRecTrait
{
    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, mixed> $value
     */
    public static function isArrRec(mixed $value): bool
    {
        if (!is_array($value)) {
            return false;
        }
        foreach ($value as $itemKey => $itemValue) {
            if (!static::isStrLen($itemKey)) {
                return false;
            }
        }
        return (bool)count($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, mixed> $value
     */
    public static function isArrRecLen(mixed $value): bool
    {
        return static::isArrRec($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{} $value
     */
    public static function isEmptyArrRec(mixed $value): bool
    {
        return false;
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: mixed} $value
     */
    public static function isArrRecSolo(mixed $value): bool
    {
        return static::isArrRec($value) && (count($value) === 1);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: mixed, non-empty-string: mixed} $value
     */
    public static function isArrRecPair(mixed $value): bool
    {
        return static::isArrRec($value) && (count($value) === 2);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed} $value
     */
    public static function isArrRecTrio(mixed $value): bool
    {
        return static::isArrRec($value) && (count($value) === 3);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed, non-empty-string: mixed} $value
     */
    public static function isArrRecQuad(mixed $value): bool
    {
        return static::isArrRec($value) && (count($value) === 4);
    }
}
