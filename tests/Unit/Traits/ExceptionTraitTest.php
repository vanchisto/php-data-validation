<?php declare(strict_types=1);

namespace Tests\Unit\Traits;

use InvalidArgumentException;
use Mockery;
use ReflectionClass;
use ReflectionMethod;
use UnexpectedValueException;
use Vanchisto\Data\Validation\Exceptions\ArgumentException;
use Vanchisto\Data\Validation\Exceptions\VariableException;
use Vanchisto\Data\Validation\Traits\ExceptionTrait;
use Vanchisto\Data\Validation\Validation as V;
use Vanchisto\Testing\PHPUnit\MockeryTestCase;

class ExceptionTraitTest extends MockeryTestCase
{
    /**
     * @return void
     */
    public function testNewVariableException1(): void
    {
        $exception = V::newVariableException('name1');
        $expectedLine = __LINE__ - 1;
        $this->assertInstanceOf(VariableException::class, $exception);

        $this->assertSame('Variable "name1" is invalid.', $exception->getMessage());
        $this->assertSame(0, $exception->getCode());
        $this->assertSame(__FILE__, $exception->getFile());
        $this->assertSame($expectedLine, $exception->getLine());
        $this->assertNull($exception->getPrevious());

        $this->assertSame('name1', $exception->getValueInfo());
    }

    /**
     * @return void
     */
    public function testNewVariableException2(): void
    {
        $exception = V::newVariableException(['first_name2', 'second_name2'], 32);
        $expectedLine = __LINE__ - 1;
        $this->assertInstanceOf(VariableException::class, $exception);

        $this->assertSame('One or more variables (first_name2, second_name2) are invalid.', $exception->getMessage());
        $this->assertSame(32, $exception->getCode());
        $this->assertSame(__FILE__, $exception->getFile());
        $this->assertSame($expectedLine, $exception->getLine());
        $this->assertNull($exception->getPrevious());

        $this->assertSame(['first_name2', 'second_name2'], $exception->getValueInfo());
    }

    /**
     * @return void
     */
    public function testNewVariableException3(): void
    {
        /** @var \Mockery\MockInterface&ExceptionTraitObject $mock */
        $mock = Mockery::mock(ExceptionTraitObject::class)->makePartial();

        $previous = new UnexpectedValueException();
        $mock->expects('fixExceptionFileAndLine')->once()->withArgs(static function (mixed $arg) use ($previous): bool {
            return ($arg instanceof VariableException)
                && ($arg->getMessage() === 'Variable "name3" is invalid.')
                && ($arg->getCode() === 0)
                && ($arg->getPrevious() === $previous)
                && ($arg->getValueInfo() === ['name3' => 'Sailor Moon']);
        });
        $mock->expects('fixExceptionFileAndLine')->never();

        $mock::newVariableException(['name3' => 'Sailor Moon'], previous: $previous);
    }

    /**
     * @return void
     */
    public function testNewArgumentException1(): void
    {
        $exception = V::newArgumentException('name1');
        $expectedLine = __LINE__ - 1;
        $this->assertInstanceOf(ArgumentException::class, $exception);

        $this->assertSame('Argument "name1" is invalid.', $exception->getMessage());
        $this->assertSame(0, $exception->getCode());
        $this->assertSame(__FILE__, $exception->getFile());
        $this->assertSame($expectedLine, $exception->getLine());
        $this->assertNull($exception->getPrevious());

        $this->assertSame('name1', $exception->getValueInfo());
    }

    /**
     * @return void
     */
    public function testNewArgumentException2(): void
    {
        $exception = V::newArgumentException(['first_name2', 'second_name2'], 32);
        $expectedLine = __LINE__ - 1;
        $this->assertInstanceOf(ArgumentException::class, $exception);

        $this->assertSame('One or more arguments (first_name2, second_name2) are invalid.', $exception->getMessage());
        $this->assertSame(32, $exception->getCode());
        $this->assertSame(__FILE__, $exception->getFile());
        $this->assertSame($expectedLine, $exception->getLine());
        $this->assertNull($exception->getPrevious());

        $this->assertSame(['first_name2', 'second_name2'], $exception->getValueInfo());
    }

    /**
     * @return void
     */
    public function testNewArgumentException3(): void
    {
        /** @var \Mockery\MockInterface&ExceptionTraitObject $mock */
        $mock = Mockery::mock(ExceptionTraitObject::class)->makePartial();

        $previous = new InvalidArgumentException();
        $mock->expects('fixExceptionFileAndLine')->once()->withArgs(static function (mixed $arg) use ($previous): bool {
            return ($arg instanceof ArgumentException)
                && ($arg->getMessage() === 'Argument "name3" is invalid.')
                && ($arg->getCode() === 0)
                && ($arg->getPrevious() === $previous)
                && ($arg->getValueInfo() === ['name3' => 'Sailor Moon']);
        });
        $mock->expects('fixExceptionFileAndLine')->never();

        $mock::newArgumentException(['name3' => 'Sailor Moon'], previous: $previous);
    }

    /**
     * @return void
     */
    public function testFixExceptionFileAndLine(): void
    {
        $mock = Mockery::mock(ExceptionTrait::class);
        $mock->makePartial();
        $method = new ReflectionMethod($mock, 'fixExceptionFileAndLine');

        $exception = ExceptionTraitObject::newException();
        $expectedLine = __LINE__ - 1;

        $this->assertSame((new ReflectionClass(ExceptionTraitObject::class))->getFileName(), $exception->getFile());
        $this->assertSame(23, $exception->getLine());

        $method->invoke(null, $exception);

        $this->assertSame(__FILE__, $exception->getFile());
        $this->assertSame($expectedLine, $exception->getLine());
    }
}
