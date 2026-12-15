---
title: Configuration
---

`Configuration::fromArray()` accepts:

- `types`: a map keyed by class name. Each entry can contain `parameters`
  (parameter names to `Injectable` objects or null), `preferences` (requested
  type names to service IDs), and `inherit` (boolean, default `true`).
- `preferences`: a map of requested type names to service IDs.

For example, to select a preferred transport for `Dispatcher`, include this
entry in `types` **before** constructing the injector:

```php
Dispatcher::class => [
    'preferences' => [Transport::class => FastTransport::class],
],
```

The bootstrap's `ResolverAggregate` tries configuration preferences before
attribute preferences. Per-call arguments take precedence over configured
parameters, which in turn take precedence over preferences. Type-specific
configuration can be inherited from supertypes; `inherit => false` stops
the configuration lookup at that type. For preference lookup, `'*'` requests
continued inheritance. A configured preference is a container service ID, not
an instance. `Configuration::toArray()` returns configuration containing the
same injectable objects, not a JSON-ready representation.

The current `ConfigResolver` only checks global preferences when the consuming
type has a `types` entry and its inheritance lookup reaches the global map.
Add an empty entry such as `Dispatcher::class => []` to enable that lookup.
See [current limitations](../limitations/) for aliases.
