---
title: Current limitations
---

These are important when using the current implementation:

- `DefaultService` is declared but runtime introspection does not read it.
  Bind an interface explicitly using a parameter `ContainerService` or
  register the interface ID in the delegate container instead.
- A non-variadic `#[Inject]` is not reliably applied: ordinary optional
  parameters can be omitted before the attribute is evaluated. Use parameter
  configuration or a per-call override instead. `InjectVariadic` is supported
  as shown in [type preferences and attributes](../attributes/).
- Configured type aliases are not currently safe to instantiate: alias
  introspection recurses incorrectly, and the resolver retains the requested
  alias as the class name. Use real class names and container registrations.
- Reflection asserts that an introspected type is a class, although interfaces
  are discoverable. With PHP assertions enabled, resolving preferences that
  introspect an interface can fail. Explicit parameter bindings avoid that
  introspection path.
- The default instance map treats null as absent. Do not use a null container
  registration as a service; use `ScalarValue(null)` for a parameter instead.
- Autowiring does not guarantee cycle detection or validate the full dependency
  graph in advance. Ensure dependencies are available and avoid cycles.
