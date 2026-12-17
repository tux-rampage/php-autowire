<?php

namespace TuxRampage\AutowireTest\Functional;

use PHPUnit\Framework\TestCase;
use Throwable;
use TuxRampage\Autowire\Configuration;
use TuxRampage\Autowire\Factory;
use TuxRampage\AutowireTest\Assets;

final class RuntimeAutowireTest extends TestCase
{
    public function factory(Configuration|null $config = null): Factory
    {
        return new Factory($config ?? new Configuration());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function provideClassNames(): iterable
    {
        $classes = [
            Assets\A::class,
            Assets\B::class,
            Assets\DependsOnA::class,
        ];

        foreach ($classes as $class) {
            yield $class => [$class];
        }
    }

    /**
     * @param class-string $class
     */
    protected function testShouldCreateInstanceFromClass(string $class): void
    {
        $injector = $this->factory()->createRuntimeInjector();

        self::assertTrue($injector->canCreate($class));
        self::assertInstanceOf($class, $injector->createInstance($class));
    }
}
