<?php declare(strict_types=1);

namespace Tests\Unit\Traits;

use ArrayAccess;
use ArrayObject;
use Tests\Samples\MyArrayObject1;
use Tests\Samples\MyArrayObject2;
use Vanchisto\Testing\PHPUnit\TestCase;

use function in_array;

abstract class BasicTraitsTestCase extends TestCase
{
    /**
     * @return list<mixed>
     */
    protected static function getAnyValues(): array
    {
        return [
            null,
            STDOUT,
            true,
            false,
            0,
            1,
            1000000,
            -1,
            -1000000,
            0.0,
            1.0,
            1000000.1,
            -1.0,
            -1000000.1,
            'true',
            'false',
            '0',
            '1',
            '-1',
            '0.0',
            '1.0',
            '-1.0',
            '',
            [null],
            ['STDOUT' => STDOUT],
            ['0' => false, '1' => true],
            ['a' => 0, 'b' => 1],
            [1 => 10, 10 => 100],
            [0.0, 1.0, -1.0],
            ['x' => '0.0', 'y' => '1.0', 'z' => '-1.0'],
            ['position', 'x' => 125, 'y' => 125],
            [null, false, -1.0, ['empty-string' => '']],
            ['STDOUT' => STDOUT, 'b' => 1, 'z' => '-1.0', 'empty-array' => []],
            ['type' => 'color', 255, 255, 255],
            ['' => ''],
            [''],
            [],
            static::getArrayObjectInstance(),
            static::getMyArrayObject1Instance(),
            static::getMyArrayObject2Instance(),
            ArrayObject::class,
            MyArrayObject1::class,
            MyArrayObject2::class,
            ArrayAccess::class
        ];
    }

    /**
     * @return ArrayObject<int|string, mixed>
     */
    protected static function getArrayObjectInstance(): ArrayObject
    {
        /** @var ArrayObject<int|string, mixed> $instance */
        static $instance = new ArrayObject();
        return $instance;
    }

    /**
     * @return MyArrayObject1<int|string, mixed>
     */
    protected static function getMyArrayObject1Instance(): MyArrayObject1
    {
        /** @var MyArrayObject1<int|string, mixed> $instance */
        static $instance = new MyArrayObject1();
        return $instance;
    }

    /**
     * @return MyArrayObject2<int|string, mixed>
     */
    protected static function getMyArrayObject2Instance(): MyArrayObject2
    {
        /** @var MyArrayObject2<int|string, mixed> $instance */
        static $instance = new MyArrayObject2();
        return $instance;
    }

    /**
     * @param list<mixed> $passingValues
     * @return list<mixed>
     */
    protected static function getFallingValues(array $passingValues): array
    {
        $fallingValues = [];
        foreach (static::getAnyValues() as $value) {
            if (!in_array($value, $passingValues, true)) {
                $fallingValues[] = $value;
            }
        }
        return $fallingValues;
    }

    /**
     * @param list<mixed> $passingValues
     * @return list<array{0: mixed, 1: bool}>
     */
    protected static function buildDataSet(array $passingValues): array
    {
        $fallingValues = static::getFallingValues($passingValues);
        return [
            ...array_map(static fn (mixed $v): array => [$v, true], $passingValues),
            ...array_map(static fn (mixed $v): array => [$v, false], $fallingValues)
        ];
    }
}
