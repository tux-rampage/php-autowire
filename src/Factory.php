<?php

namespace TuxRampage\Autowire;

use Psr\Container\ContainerInterface;
use TuxRampage\Autowire\Introspection\ConfiguredIntrospection;
use TuxRampage\Autowire\Introspection\IntrospectionStrategy;
use TuxRampage\Autowire\Introspection\RuntimeIntrospection;
use TuxRampage\Autowire\Resolver\ContainerValidator;
use TuxRampage\Autowire\Resolver\DefaultResolver;
use TuxRampage\Autowire\Resolver\DelegateContainerValidator;
use TuxRampage\Autowire\Resolver\DependencyResolver;
use TuxRampage\Autowire\Resolver\Preference\ConfigResolver;
use TuxRampage\Autowire\Resolver\Preference\IntrospectionResolver;
use TuxRampage\Autowire\Resolver\Preference\ResolverAggregate;
use TuxRampage\Autowire\Resolver\ProvidesContainerValidator;


/**
 * A factory to create auto wiring instances
 *
 * @api
 */
final readonly class Factory
{
    public function __construct(
        public Configuration $config = new Configuration(),
        private IntrospectionStrategy|null $introspection = null,
    ) {
    }

    public function withConfig(Configuration $config): self
    {
        return clone($this, [
            'config' => $config,
        ]);
    }

    public function withIntrospectionStrategy(IntrospectionStrategy $strategy): self
    {
        return clone($this, [
            'introspection' => $strategy,
        ]);
    }

    public function createIntrospectionStrategy(): IntrospectionStrategy
    {
        return new ConfiguredIntrospection($this->config, $this->introspection ?? new RuntimeIntrospection());
    }

    public function createDependencyResolver(
        IntrospectionStrategy $introspection,
        ContainerInterface|ProvidesContainerValidator|ContainerValidator|null $validator
    ): DependencyResolver {
        $validator = $validator instanceof ProvidesContainerValidator
            ? $validator->getContainerValidator()
            : $validator;

        return new DefaultResolver(
            $introspection,
            new ResolverAggregate(
                new ConfigResolver($validator ?? new DelegateContainerValidator(), $introspection, $this->config),
                new IntrospectionResolver($introspection),
            ),
            $this->config,
        );
    }

    public function createRuntimeInjector(
        ContainerInterface|null $container = null,
        IntrospectionStrategy|null $introspection = null,
        DependencyResolver|null $dependencyResolver = null,
    ): RuntimeInjector {
        $introspection ??= $this->createIntrospectionStrategy();

        return new RuntimeInjector(
            $introspection,
            $dependencyResolver ?? $this->createDependencyResolver($introspection, $container),
            $container,
        );
    }

    /**
     * Create an autowiring container
     *
     * @param ContainerInterface|null $decorated A container that will be decorated and used as service provider
     */
    public function createContainer(ContainerInterface|null $decorated = null): ContainerInterface
    {
        $container = new Container(delegate: $decorated);
        $injector = $this->createRuntimeInjector($container);

        $container->setInjector($injector);

        return $container;
    }
}