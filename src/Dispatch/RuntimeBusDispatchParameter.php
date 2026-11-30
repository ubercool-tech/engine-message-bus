<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Dispatch;

use Engine\RuntimeBus\Contract\Dispatch\RuntimeBusDispatchParameterInterface;
use InvalidArgumentException;

final readonly class RuntimeBusDispatchParameter implements RuntimeBusDispatchParameterInterface
{
    /**
     * @throws InvalidArgumentException
     */
    public function __construct(
        private string $name,
        private mixed $value,
    )
    {
        if (trim($this->name) === '') {
            throw new InvalidArgumentException('Runtime bus dispatch parameter name cannot be empty.');
        }
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSetterName(): string
    {
        return 'set' . ucfirst($this->name);
    }

    public function getValue(): mixed
    {
        return $this->value;
    }
}
