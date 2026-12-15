---
title: Type preferences and attributes
---

`#[TypePreference($type, $serviceId)]` selects a container service for a
matching constructor type in the annotated class. It can be repeated:

```php
use TuxRampage\Autowire\Attributes\TypePreference;

class Transport {}
class FastTransport extends Transport {}

#[TypePreference(Transport::class, FastTransport::class)]
class Dispatcher
{
    public function __construct(public Transport $transport) {}
}

$dispatcher = $container->get(Dispatcher::class);
```

`#[InjectVariadic([...])]` specifies services for a variadic parameter:

```php
use TuxRampage\Autowire\Attributes\Inject;
use TuxRampage\Autowire\Attributes\InjectVariadic;

class Handler {}
class FirstHandler extends Handler {}
class SecondHandler extends Handler {}
class HandlerCollection
{
    public array $handlers;

    public function __construct(
        #[InjectVariadic([new Inject(FirstHandler::class), new Inject(SecondHandler::class)])]
        Handler ...$handlers,
    ) {
        $this->handlers = $handlers;
    }
}

$handlers = $container->get(HandlerCollection::class);
```

An `Inject` inside `InjectVariadic` accepts a service ID and an optional
provider method name, e.g. `new Inject(SettingsProvider::class, 'getValue')`.
See [current limitations](../limitations/) before using `Inject` on a
non-variadic parameter or `DefaultService`.
