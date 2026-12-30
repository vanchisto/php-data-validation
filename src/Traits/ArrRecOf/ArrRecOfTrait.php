<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\ArrRecOf;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait ArrRecOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, mixed> $value
     */
    public static function isArrRecOf(mixed $value, callable $validator): bool
    {
        if (!static::isArrRec($value)) {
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
    public static function isArrRecOfBool(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isBool(...));
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, int> $value
     */
    public static function isArrRecOfInt(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, non-negative-int> $value
     */
    public static function isArrRecOfUInt(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isUInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, positive-int> $value
     */
    public static function isArrRecOfPosInt(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isPosInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, negative-int> $value
     */
    public static function isArrRecOfNegInt(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isNegInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, positive-int> $value
     */
    public static function isArrRecOfIntId(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isIntId(...));
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, float> $value
     */
    public static function isArrRecOfFloat(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, non-negative-float> $value
     */
    public static function isArrRecOfUFloat(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isUFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, positive-float> $value
     */
    public static function isArrRecOfPosFloat(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isPosFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, negative-float> $value
     */
    public static function isArrRecOfNegFloat(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isNegFloat(...));
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, int|float> $value
     */
    public static function isArrRecOfNum(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, non-negative-int|non-negative-float> $value
     */
    public static function isArrRecOfUNum(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isUNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, positive-int|positive-float> $value
     */
    public static function isArrRecOfPosNum(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isPosNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, negative-int|negative-float> $value
     */
    public static function isArrRecOfNegNum(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isNegNum(...));
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, string> $value
     */
    public static function isArrRecOfStr(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isStr(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, non-empty-string> $value
     */
    public static function isArrRecOfStrLen(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isStrLen(...));
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, resource> $value
     */
    public static function isArrRecOfRes(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isRes(...));
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, object> $value
     */
    public static function isArrRecOfObj(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isObj(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, class-string> $value
     */
    public static function isArrRecOfCls(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isCls(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, interface-string> $value
     */
    public static function isArrRecOfIfc(mixed $value): bool
    {
        return static::isArrRecOf($value, static::isIfc(...));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, TObject> $value
     */
    public static function isArrRecOfObjOf(mixed $value, string $class): bool
    {
        return static::isArrRecOf($value, static fn (mixed $v): bool => static::isObjOf($v, $class));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true non-empty-array<non-empty-string, class-string<TObject>> $value
     */
    public static function isArrRecOfClsOf(mixed $value, string $class): bool
    {
        return static::isArrRecOf($value, static fn (mixed $v): bool => static::isClsOf($v, $class));
    }
}
