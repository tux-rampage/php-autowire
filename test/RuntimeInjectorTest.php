<?php

namespace TuxRampage\AutowireTest;

use Override;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use TuxRampage\Autowire\Introspection\ClassDefinition;
use TuxRampage\Autowire\Introspection\ConstructableClass;
use TuxRampage\Autowire\Introspection\IntrospectionStrategy;
use TuxRampage\Autowire\Introspection\ParameterList;
use TuxRampage\Autowire\Introspection\TypeAlias;
use TuxRampage\Autowire\Introspection\TypeDefinition;
use TuxRampage\Autowire\Resolver\DependencyResolver;
use TuxRampage\Autowire\RuntimeInjector;

final class RuntimeInjectorTest extends TestCase
{
    private MockObject&IntrospectionStrategy $introspection;

    private DependencyResolver&MockObject $resolver;

    private MockObject&ContainerInterface $container;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->resolver = $this->createMock(DependencyResolver::class);
        $this->introspection = $this->createMock(IntrospectionStrategy::class);
        $this->container = $this->createMock(ContainerInterface::class);
    }

    protected function creatInjector(bool $withContainer = true): RuntimeInjector
    {
        return new RuntimeInjector(
            $this->introspection,
            $this->resolver,
            $withContainer ? $this->container : null,
        );
    }

    public function testCanTestReturnsFalseWhenNotIntrospectable(): void
    {
        $className = 'SomeClass';
        $injector = $this->creatInjector();

        $this->introspection
            ->expects($this->once())
            ->method('hasType')
            ->with($className)
            ->willReturn(false);

        $this->introspection
            ->expects($this->never())
            ->method('introspect');

        self::assertFalse($injector->canCreate($className));
    }

    /**
     * @param class-string $name
     */
    private static function createConstructableClass(string $name): ConstructableClass
    {
        return new ConstructableClass($name, new ParameterList($name));
    }

    /**
     * @param class-string $name
     */
    private static function createAbstractClass(string $name): ClassDefinition
    {
        return new ClassDefinition($name, new ParameterList($name));
    }

    private static function createAliasType(string $name, ConstructableClass $class): TypeAlias
    {
        return new TypeAlias($name, $class);
    }

    /**
     * @return iterable<string, array{TypeDefinition, bool}>
     */
    public static function provideCanCreateTypeDefinitions(): iterable
    {
        return [
            'Constructible class' => [
                self::createConstructableClass('SomeClass'),
                true,
            ],
            'Alias of concrete class' => [
                self::createAliasType('SomeAlias', self::createConstructableClass('AnotherClass')),
                true,
            ],
            'Abstract class' => [
                self::createAbstractClass('AbstractClass'),
                false,
            ],
            'Alias of abstract class'=> [
                self::createAliasType('AbstractClass'),
                false,
            ],
        ];
    }

    public function testCanCreateShouldUseIntrospection(TypeDefinition $definitionFixture, bool $expected): void
    {
        $className = 'SomeClass';
        $injector = $this->creatInjector();

        $this->introspection
            ->expects($this->once())
            ->method('hasType')
            ->with($className)
            ->willReturn(true);

        $this->introspection
            ->expects($this->once())
            ->method('introspect')
            ->with($className)
            ->willReturn($definitionFixture);

        self::assertSame($expected, $injector->canCreate($className));
    }

}
