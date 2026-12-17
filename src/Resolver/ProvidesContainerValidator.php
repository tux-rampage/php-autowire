<?php

namespace TuxRampage\Autowire\Resolver;

interface ProvidesContainerValidator
{
    public function getContainerValidator(): ContainerValidator;
}