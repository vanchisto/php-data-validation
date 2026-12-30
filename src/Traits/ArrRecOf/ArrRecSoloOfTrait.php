<?php declare(strict_types=1);

namespace Vanchisto\Data\Validation\Traits\ArrRecOf;

/**
 * @mixin \Vanchisto\Data\Validation\Traits\BasicTraits
 */
trait ArrRecSoloOfTrait
{
    /**
     * @param mixed $value
     * @param callable(mixed): bool $validator
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: mixed} $value
     */
    public static function isArrRecSoloOf(mixed $value, callable $validator): bool
    {
        if (!static::isArrRecSolo($value)) {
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
     * @phpstan-assert-if-true array{non-empty-string: bool} $value
     */
    public static function isArrRecSoloOfBool(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isBool(...));
    }

    // ========== INT =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: int} $value
     */
    public static function isArrRecSoloOfInt(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: non-negative-int} $value
     */
    public static function isArrRecSoloOfUInt(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isUInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: positive-int} $value
     */
    public static function isArrRecSoloOfPosInt(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isPosInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: negative-int} $value
     */
    public static function isArrRecSoloOfNegInt(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isNegInt(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: positive-int} $value
     */
    public static function isArrRecSoloOfIntId(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isIntId(...));
    }

    // ========== FLOAT ========================================================= //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: float} $value
     */
    public static function isArrRecSoloOfFloat(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: non-negative-float} $value
     */
    public static function isArrRecSoloOfUFloat(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isUFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: positive-float} $value
     */
    public static function isArrRecSoloOfPosFloat(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isPosFloat(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: negative-float} $value
     */
    public static function isArrRecSoloOfNegFloat(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isNegFloat(...));
    }

    // ========== NUM =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: int|float} $value
     */
    public static function isArrRecSoloOfNum(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: non-negative-int|non-negative-float} $value
     */
    public static function isArrRecSoloOfUNum(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isUNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: positive-int|positive-float} $value
     */
    public static function isArrRecSoloOfPosNum(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isPosNum(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: negative-int|negative-float} $value
     */
    public static function isArrRecSoloOfNegNum(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isNegNum(...));
    }

    // ========== STR =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: string} $value
     */
    public static function isArrRecSoloOfStr(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isStr(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: non-empty-string} $value
     */
    public static function isArrRecSoloOfStrLen(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isStrLen(...));
    }

    // ========== MISC ========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: resource} $value
     */
    public static function isArrRecSoloOfRes(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isRes(...));
    }

    // ========== OBJ =========================================================== //

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: object} $value
     */
    public static function isArrRecSoloOfObj(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isObj(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: class-string} $value
     */
    public static function isArrRecSoloOfCls(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isCls(...));
    }

    /**
     * @param mixed $value
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: interface-string} $value
     */
    public static function isArrRecSoloOfIfc(mixed $value): bool
    {
        return static::isArrRecSoloOf($value, static::isIfc(...));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: TObject} $value
     */
    public static function isArrRecSoloOfObjOf(mixed $value, string $class): bool
    {
        return static::isArrRecSoloOf($value, static fn (mixed $v): bool => static::isObjOf($v, $class));
    }

    /**
     * @template TObject of object
     * @param mixed $value
     * @param class-string<TObject> $class
     * @return bool
     * @phpstan-assert-if-true array{non-empty-string: class-string<TObject>} $value
     */
    public static function isArrRecSoloOfClsOf(mixed $value, string $class): bool
    {
        return static::isArrRecSoloOf($value, static fn (mixed $v): bool => static::isClsOf($v, $class));
    }
}
