<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\ListOf;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait ListPairOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @return bool
     * @phpstan-assert-if-true array{0: mixed, 1: mixed} $value
     */
    public static function isListPairOf(mixed $value, callable $validator): bool
    {
        if (!static::isListPair($value)) {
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
     * @phpstan-assert-if-true array{0: bool, 1: bool} $value
     */
    public static function isListPairOfBool(mixed $value): bool
    {
        return static::isListPairOf($value, static::isBool(...));
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: int, 1: int} $value
     */
    public static function isListPairOfInt(mixed $value): bool
    {
        return static::isListPairOf($value, static::isInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: non-negative-int, 1: non-negative-int} $value
     */
    public static function isListPairOfUInt(mixed $value): bool
    {
        return static::isListPairOf($value, static::isUInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: positive-int, 1: positive-int} $value
     */
    public static function isListPairOfPosInt(mixed $value): bool
    {
        return static::isListPairOf($value, static::isPosInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: negative-int, 1: negative-int} $value
     */
    public static function isListPairOfNegInt(mixed $value): bool
    {
        return static::isListPairOf($value, static::isNegInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: positive-int, 1: positive-int} $value
     */
    public static function isListPairOfIntId(mixed $value): bool
    {
        return static::isListPairOf($value, static::isIntId(...));
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: float, 1: float} $value
     */
    public static function isListPairOfFloat(mixed $value): bool
    {
        return static::isListPairOf($value, static::isFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: non-negative-float, 1: non-negative-float} $value
     */
    public static function isListPairOfUFloat(mixed $value): bool
    {
        return static::isListPairOf($value, static::isUFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: positive-float, 1: positive-float} $value
     */
    public static function isListPairOfPosFloat(mixed $value): bool
    {
        return static::isListPairOf($value, static::isPosFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: negative-float, 1: negative-float} $value
     */
    public static function isListPairOfNegFloat(mixed $value): bool
    {
        return static::isListPairOf($value, static::isNegFloat(...));
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: int|float, 1: int|float} $value
     */
    public static function isListPairOfNum(mixed $value): bool
    {
        return static::isListPairOf($value, static::isNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: non-negative-int|non-negative-float, 1: non-negative-int|non-negative-float} $value
     */
    public static function isListPairOfUNum(mixed $value): bool
    {
        return static::isListPairOf($value, static::isUNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: positive-int|positive-float, 1: positive-int|positive-float} $value
     */
    public static function isListPairOfPosNum(mixed $value): bool
    {
        return static::isListPairOf($value, static::isPosNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: negative-int|negative-float, 1: negative-int|negative-float} $value
     */
    public static function isListPairOfNegNum(mixed $value): bool
    {
        return static::isListPairOf($value, static::isNegNum(...));
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: string, 1: string} $value
     */
    public static function isListPairOfStr(mixed $value): bool
    {
        return static::isListPairOf($value, static::isStr(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: non-empty-string, 1: non-empty-string} $value
     */
    public static function isListPairOfStrLen(mixed $value): bool
    {
        return static::isListPairOf($value, static::isStrLen(...));
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: resource, 1: resource} $value
     */
    public static function isListPairOfRes(mixed $value): bool
    {
        return static::isListPairOf($value, static::isRes(...));
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: object, 1: object} $value
     */
    public static function isListPairOfObj(mixed $value): bool
    {
        return static::isListPairOf($value, static::isObj(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: class-string, 1: class-string} $value
     */
    public static function isListPairOfCls(mixed $value): bool
    {
        return static::isListPairOf($value, static::isCls(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{0: interface-string, 1: interface-string} $value
     */
    public static function isListPairOfIfc(mixed $value): bool
    {
        return static::isListPairOf($value, static::isIfc(...));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{0: TObject, 1: TObject} $value
     */
    public static function isListPairOfObjOf(mixed $value, string $class): bool
    {
        return static::isListPairOf($value, static fn (mixed $v): bool => static::isObjOf($v, $class));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{0: class-string<TObject>, 1: class-string<TObject>} $value
     */
    public static function isListPairOfClsOf(mixed $value, string $class): bool
    {
        return static::isListPairOf($value, static fn (mixed $v): bool => static::isClsOf($v, $class));
    }
}
