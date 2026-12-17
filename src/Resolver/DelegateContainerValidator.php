<?php

namespace TuxRampage\Autowire\Resolver;

use Override;
use Psr\Container\ContainerInterface;

final readonly class DelegateContainerValidator implements ContainerValidator
{
    public function __construct(private ContainerInterface|ContainerValidator|ProvidesContainerValidator|null $delegate = null)
    {
    }

    #[Override]
    public function has(string $id): bool
    {
        $delegate = $this->delegate instanceof ProvidesContainerValidator
            ? $this->delegate->getContainerValidator()
            : $this->delegate;

        return $delegate?->has($id) ?? false;
    }
}