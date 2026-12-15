---
title: Constructor arguments
---

Required class-typed parameters are normally looked up by their type name in
the container. Required built-in values such as strings need explicit
configuration. Constructor defaults are used for optional arguments when
nothing overrides them; an unconfigured variadic argument is empty.

Pass per-call overrides as `Injectable` objects keyed by constructor parameter
name. They take precedence over configured values:

```php
$other = $injector->createInstance(NotificationService::class, [
    'from' => new ScalarValue('other@example.test'),
]);
```

The included injectable values are:

| Class in `TuxRampage\Autowire\Injectable` | Value supplied |
| --- | --- |
| `ContainerService($id)` | The result of `get($id)` on the container. |
| `ProviderValue($id, $method)` | The result of calling the named no-argument method on a container service. |
| `ScalarValue($value)` | A string, integer, float, boolean, or null. |
| `DefaultValue($class, $parameterName)` | The declared PHP constructor default, read via reflection. |
| `VariadicValues($values)` | A list or string-keyed array of injectable values for a variadic parameter; nesting is not allowed. |

You can also implement `TuxRampage\Autowire\Injectable` and provide
`provideValue(ContainerInterface $container): mixed` for other values.
Values must match the PHP constructor's declared types.

For example, configure multiple variadic services with
`new VariadicValues([new ContainerService(First::class), new ContainerService(Second::class)])`.
Use an ordinary list for positional variadic arguments or a string-keyed array
for named variadic arguments; do not mix numeric and string keys.
