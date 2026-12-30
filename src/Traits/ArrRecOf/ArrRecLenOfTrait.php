<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\ArrRecOf;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait ArrRecLenOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, mixed> $value
     */
    public static function isArrRecLenOf(mixed $value, callable $validator): bool
    {
        if (!static::isArrRecLen($value)) {
            return false;
        }
        foreach ($value as $itemValue) {
            if (!$validator($itemValue)) {
                return false;
            }
        }
        return true;
    }

    // ========== BOOL ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, bool> $value
     */
    public static function isArrRecLenOfBool(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isBool(...));
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, int> $value
     */
    public static function isArrRecLenOfInt(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, non-negative-int> $value
     */
    public static function isArrRecLenOfUInt(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isUInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, positive-int> $value
     */
    public static function isArrRecLenOfPosInt(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isPosInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, negative-int> $value
     */
    public static function isArrRecLenOfNegInt(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isNegInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, positive-int> $value
     */
    public static function isArrRecLenOfIntId(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isIntId(...));
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, float> $value
     */
    public static function isArrRecLenOfFloat(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, non-negative-float> $value
     */
    public static function isArrRecLenOfUFloat(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isUFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, positive-float> $value
     */
    public static function isArrRecLenOfPosFloat(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isPosFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, negative-float> $value
     */
    public static function isArrRecLenOfNegFloat(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isNegFloat(...));
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, int|float> $value
     */
    public static function isArrRecLenOfNum(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, non-negative-int|non-negative-float> $value
     */
    public static function isArrRecLenOfUNum(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isUNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, positive-int|positive-float> $value
     */
    public static function isArrRecLenOfPosNum(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isPosNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, negative-int|negative-float> $value
     */
    public static function isArrRecLenOfNegNum(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isNegNum(...));
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, string> $value
     */
    public static function isArrRecLenOfStr(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isStr(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, non-empty-string> $value
     */
    public static function isArrRecLenOfStrLen(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isStrLen(...));
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, resource> $value
     */
    public static function isArrRecLenOfRes(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isRes(...));
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, object> $value
     */
    public static function isArrRecLenOfObj(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isObj(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, class-string> $value
     */
    public static function isArrRecLenOfCls(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isCls(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, interface-string> $value
     */
    public static function isArrRecLenOfIfc(mixed $value): bool
    {
        return static::isArrRecLenOf($value, static::isIfc(...));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, TObject> $value
     */
    public static function isArrRecLenOfObjOf(mixed $value, string $class): bool
    {
        return static::isArrRecLenOf($value, static fn (mixed $v): bool => static::isObjOf($v, $class));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, class-string<TObject>> $value
     */
    public static function isArrRecLenOfClsOf(mixed $value, string $class): bool
    {
        return static::isArrRecLenOf($value, static fn (mixed $v): bool => static::isClsOf($v, $class));
    }
}
