<?php

namespace PUXT;

use Laminas\ServiceManager\ServiceManager;

final readonly class Injector
{
    public function __construct(private ServiceManager $services)
    {
    }

    public function canCreate(string $name): bool
    {
        return $this->services->has($name);
    }

    public function create(string $name, array $options = []): object
    {
        return $this->services->build($name, $options);
    }
}
