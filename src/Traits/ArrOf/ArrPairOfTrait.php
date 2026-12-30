<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\ArrOf;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait ArrPairOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @return bool
     * @phpstan-assert-if-true array{mixed, mixed} $value
     */
    public static function isArrPairOf(mixed $value, callable $validator): bool
    {
        if (!static::isArrPair($value)) {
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
     * @phpstan-assert-if-true array{bool, bool} $value
     */
    public static function isArrPairOfBool(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isBool(...));
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{int, int} $value
     */
    public static function isArrPairOfInt(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-int, non-negative-int} $value
     */
    public static function isArrPairOfUInt(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isUInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int, positive-int} $value
     */
    public static function isArrPairOfPosInt(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isPosInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-int, negative-int} $value
     */
    public static function isArrPairOfNegInt(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isNegInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int, positive-int} $value
     */
    public static function isArrPairOfIntId(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isIntId(...));
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{float, float} $value
     */
    public static function isArrPairOfFloat(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-float, non-negative-float} $value
     */
    public static function isArrPairOfUFloat(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isUFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-float, positive-float} $value
     */
    public static function isArrPairOfPosFloat(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isPosFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-float, negative-float} $value
     */
    public static function isArrPairOfNegFloat(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isNegFloat(...));
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{int|float, int|float} $value
     */
    public static function isArrPairOfNum(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-negative-int|non-negative-float, non-negative-int|non-negative-float} $value
     */
    public static function isArrPairOfUNum(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isUNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{positive-int|positive-float, positive-int|positive-float} $value
     */
    public static function isArrPairOfPosNum(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isPosNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{negative-int|negative-float, negative-int|negative-float} $value
     */
    public static function isArrPairOfNegNum(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isNegNum(...));
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{string, string} $value
     */
    public static function isArrPairOfStr(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isStr(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string, non-empty-string} $value
     */
    public static function isArrPairOfStrLen(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isStrLen(...));
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{resource, resource} $value
     */
    public static function isArrPairOfRes(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isRes(...));
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{object, object} $value
     */
    public static function isArrPairOfObj(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isObj(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{class-string, class-string} $value
     */
    public static function isArrPairOfCls(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isCls(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{interface-string, interface-string} $value
     */
    public static function isArrPairOfIfc(mixed $value): bool
    {
        return static::isArrPairOf($value, static::isIfc(...));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{TObject, TObject} $value
     */
    public static function isArrPairOfObjOf(mixed $value, string $class): bool
    {
        return static::isArrPairOf($value, static fn (mixed $v): bool => static::isObjOf($v, $class));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{class-string<TObject>, class-string<TObject>} $value
     */
    public static function isArrPairOfClsOf(mixed $value, string $class): bool
    {
        return static::isArrPairOf($value, static fn (mixed $v): bool => static::isClsOf($v, $class));
    }
}
