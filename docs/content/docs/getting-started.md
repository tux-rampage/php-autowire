---
title: Getting started
---

Install the package in your application:

```sh
composer require tuxrampage/autowire
```

There is no injector factory: assemble the introspection strategy, resolver,
injector, and container explicitly. This complete example uses an empty
PSR-11 container as the delegate and configures an interface dependency and a
scalar argument:

```php
<?php

namespace Example;

require __DIR__ . '/vendor/autoload.php';

use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;
use RuntimeException;
use TuxRampage\Autowire\Configuration;
use TuxRampage\Autowire\Injectable\ContainerService;
use TuxRampage\Autowire\Injectable\ScalarValue;
use TuxRampage\Autowire\Introspection\ConfiguredIntrospection;
use TuxRampage\Autowire\Introspection\RuntimeIntrospection;
use TuxRampage\Autowire\Resolver\ContainerValidator;
use TuxRampage\Autowire\Resolver\DefaultResolver;
use TuxRampage\Autowire\Resolver\Preference\ConfigResolver;
use TuxRampage\Autowire\Resolver\Preference\IntrospectionResolver;
use TuxRampage\Autowire\Resolver\Preference\ResolverAggregate;
use TuxRampage\Autowire\RuntimeInjector;

interface Sender {}
class SmtpSender implements Sender {}
class NotificationService
{
    public function __construct(
        public Sender $sender,
        public string $from,
    ) {}
}

$config = Configuration::fromArray([
    'types' => [
        NotificationService::class => [
            'parameters' => [
                'sender' => new ContainerService(SmtpSender::class),
                'from' => new ScalarValue('notifications@example.test'),
            ],
        ],
    ],
]);

// Replace this delegate with an existing PSR-11 container if you have one.
$delegate = new class implements ContainerInterface {
    public function has(string $id): bool { return false; }
    public function get(string $id): mixed {
        throw new class("Service not found: $id") extends RuntimeException implements NotFoundExceptionInterface {};
    }
};

// The preference resolver needs the finished container, which needs the injector.
$validator = new class implements ContainerValidator {
    public ?ContainerInterface $container = null;
    public function has(string $id): bool {
        return $this->container?->has($id) ?? false;
    }
};

$introspection = new ConfiguredIntrospection($config, new RuntimeIntrospection());
$preferences = new ResolverAggregate(
    new ConfigResolver($validator, $introspection, $config),
    new IntrospectionResolver($introspection),
);
$resolver = new DefaultResolver($introspection, $preferences, $config);
$injector = new RuntimeInjector($introspection, $resolver, $delegate);
$container = $injector->decorateContainer();
$validator->container = $container;

$service = $container->get(NotificationService::class);
echo $service->from; // notifications@example.test
```

The examples on the following pages assume this bootstrap and its imports. When
using an existing container, pass it as `$delegate`; its registrations are
consulted before autowiring.
