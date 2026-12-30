<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\Basic;

trait NumTrait
{
    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true int|float $value
     */
    public static function isNum(mixed $value): bool
    {
        return static::isInt($value) || static::isFloat($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-negative-int|non-negative-float $value
     */
    public static function isUNum(mixed $value): bool
    {
        return static::isUInt($value) || static::isUFloat($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true positive-int|positive-float $value
     */
    public static function isPosNum(mixed $value): bool
    {
        return static::isPosInt($value) || static::isPosFloat($value);
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true negative-int|negative-float $value
     */
    public static function isNegNum(mixed $value): bool
    {
        return static::isNegInt($value) || static::isNegFloat($value);
    }
}
