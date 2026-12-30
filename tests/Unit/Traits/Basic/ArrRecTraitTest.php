<?php declare(strict_types=1);

namespace Tests\Unit\Traits\Basic;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Unit\Traits\BasicTraitsTestCase;
use Vanchisto\Data\Validation\Validation as V;

class ArrRecTraitTest extends BasicTraitsTestCase
{
    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrRecDataProvider(): array
    {
        return static::buildDataSet([
            ['STDOUT' => STDOUT],
            ['a' => 0, 'b' => 1],
            ['x' => '0.0', 'y' => '1.0', 'z' => '-1.0'],
            ['STDOUT' => STDOUT, 'b' => 1, 'z' => '-1.0', 'empty-array' => []]
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $expected
     * @return void
     */
    #[DataProvider('isArrRecDataProvider')]
    public function testIsArrRec(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, V::isArrRec($value));
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrRecLenDataProvider(): array
    {
        return static::buildDataSet([
            ['STDOUT' => STDOUT],
            ['a' => 0, 'b' => 1],
            ['x' => '0.0', 'y' => '1.0', 'z' => '-1.0'],
            ['STDOUT' => STDOUT, 'b' => 1, 'z' => '-1.0', 'empty-array' => []]
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $expected
     * @return void
     */
    #[DataProvider('isArrRecLenDataProvider')]
    public function testIsArrRecLen(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, V::isArrRecLen($value));
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isEmptyArrRecDataProvider(): array
    {
        return static::buildDataSet([]);
    }

    /**
     * @param mixed $value
     * @param bool $expected
     * @return void
     */
    #[DataProvider('isEmptyArrRecDataProvider')]
    public function testIsEmptyArrRec(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, V::isEmptyArrRec($value));
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrRecSoloDataProvider(): array
    {
        return static::buildDataSet([
            ['STDOUT' => STDOUT]
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $expected
     * @return void
     */
    #[DataProvider('isArrRecSoloDataProvider')]
    public function testIsArrRecSolo(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, V::isArrRecSolo($value));
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrRecPairDataProvider(): array
    {
        return static::buildDataSet([
            ['a' => 0, 'b' => 1]
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $expected
     * @return void
     */
    #[DataProvider('isArrRecPairDataProvider')]
    public function testIsArrRecPair(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, V::isArrRecPair($value));
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrRecTrioDataProvider(): array
    {
        return static::buildDataSet([
            ['x' => '0.0', 'y' => '1.0', 'z' => '-1.0']
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $expected
     * @return void
     */
    #[DataProvider('isArrRecTrioDataProvider')]
    public function testIsArrRecTrio(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, V::isArrRecTrio($value));
    }

    /**
     * @return list<array{0: mixed, 1: bool}>
     */
    public static function isArrRecQuadDataProvider(): array
    {
        return static::buildDataSet([
            ['STDOUT' => STDOUT, 'b' => 1, 'z' => '-1.0', 'empty-array' => []]
        ]);
    }

    /**
     * @param mixed $value
     * @param bool $expected
     * @return void
     */
    #[DataProvider('isArrRecQuadDataProvider')]
    public function testIsArrRecQuad(mixed $value, bool $expected): void
    {
        $this->assertSame($expected, V::isArrRecQuad($value));
    }
}
