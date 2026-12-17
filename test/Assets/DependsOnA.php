<?php

namespace TuxRampage\AutowireTest\Assets;

final readonly class DependsOnA
{
    public function __construct(public A $a)
    {
    }
}