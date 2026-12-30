<?php declare(strict_types=1);

namespace Tests\Unit\Exceptions;

use InvalidArgumentException;
use UnexpectedValueException;
use Vanchisto\Data\Validation\Exceptions\VariableException;
use Vanchisto\Testing\PHPUnit\TestCase;

class VariableExceptionTest extends TestCase
{
    /**
     * @return void
     */
    public function testVariableException1(): void
    {
        $exception = new VariableException('name1');

        $this->assertSame('Variable "name1" is invalid.', $exception->getMessage());
        $this->assertSame(0, $exception->getCode());
        $this->assertNull($exception->getPrevious());

        $this->assertSame('name1', $exception->getValueInfo());
    }

    /**
     * @return void
     */
    public function testVariableException2(): void
    {
        $exception = new VariableException(['name2'], 2);

        $this->assertSame('Variable "name2" is invalid.', $exception->getMessage());
        $this->assertSame(2, $exception->getCode());
        $this->assertNull($exception->getPrevious());

        $this->assertSame(['name2'], $exception->getValueInfo());
    }

    /**
     * @return void
     */
    public function testVariableException3(): void
    {
        $previous = new UnexpectedValueException();
        $exception = new VariableException(['first_name3', 'second_name3'], previous: $previous);

        $this->assertSame('One or more variables (first_name3, second_name3) are invalid.', $exception->getMessage());
        $this->assertSame(0, $exception->getCode());
        $this->assertSame($previous, $exception->getPrevious());

        $this->assertSame(['first_name3', 'second_name3'], $exception->getValueInfo());
    }

    /**
     * @return void
     */
    public function testVariableException4(): void
    {
        $exception = new VariableException(['name4' => 'Sailor Moon'], 4);

        $this->assertSame('Variable "name4" is invalid.', $exception->getMessage());
        $this->assertSame(4, $exception->getCode());
        $this->assertNull($exception->getPrevious());

        $this->assertSame(['name4' => 'Sailor Moon'], $exception->getValueInfo());
    }

    /**
     * @return void
     */
    public function testVariableException5(): void
    {
        $previous = new UnexpectedValueException();
        $exception = new VariableException(['first_name5' => 'Sailor', 'second_name5' => 'Moon'], previous: $previous);

        $this->assertSame('One or more variables (first_name5, second_name5) are invalid.', $exception->getMessage());
        $this->assertSame(0, $exception->getCode());
        $this->assertSame($previous, $exception->getPrevious());

        $this->assertSame(['first_name5' => 'Sailor', 'second_name5' => 'Moon'], $exception->getValueInfo());
    }

    /**
     * @return void
     */
    public function testVariableException6(): void
    {
        $this->expectExceptionObjectOnCall(
            new InvalidArgumentException('Argument "valueInfo" is invalid.'),
            static function (): void {
                new VariableException('');
            }
        );

        $this->expectExceptionObjectOnCall(
            new InvalidArgumentException('Argument "valueInfo" is invalid.'),
            static function (): void {
                new VariableException([]);
            }
        );

        $this->expectExceptionObjectOnCall(
            new InvalidArgumentException('Argument "valueInfo" is invalid.'),
            static function (): void {
                new VariableException(['']);
            }
        );

        $this->expectExceptionObjectOnCall(
            new InvalidArgumentException('Argument "valueInfo" is invalid.'),
            static function (): void {
                new VariableException(['' => 'Sailor Moon']);
            }
        );
    }
}
