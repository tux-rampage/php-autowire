---
title: Containers and object lifetime
---

`$container->get($id)` checks explicitly supplied instances, then the delegate,
then asks the injector to create the requested type. The built-in container
caches objects it creates under their requested IDs. Delegate services follow
the delegate's own lifetime rules. The container also supplies itself as
`Psr\Container\ContainerInterface` and the injector as
`TuxRampage\Autowire\Injector`.

Use `decorateContainer($delegate, $instances)` to wrap a PSR-11 container and
provide an array of pre-existing instances. The returned container becomes the
container used by the injector for future dependencies:

```php
$container = $injector->decorateContainer($delegate, [
    SmtpSender::class => new SmtpSender(),
]);
$validator->container = $container;
```

`$injector->createInstance(NotificationService::class)` creates a new root
object each time; its dependencies are still obtained from the injector's
container. `canCreate($id)` checks whether the type is known and constructible,
not whether every dependency can be resolved. Construction can still throw
when a dependency or required argument is missing. In particular, do not rely
on the built-in container to turn every failure into a PSR-11 exception.
