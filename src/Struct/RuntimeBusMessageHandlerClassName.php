<?php

declare(strict_types=1);

namespace Engine\RuntimeBus;

use Engine\Core\ValueObject\ClassName;
use Engine\RuntimeBus\Contract\Handler\RuntimeBusMessageHandlerInterface;
use InvalidArgumentException;

final readonly class RuntimeBusMessageHandlerClassName extends ClassName
{
    /**
     * @param class-string<RuntimeBusMessageHandlerInterface> $value
     *
     * @throws InvalidArgumentException
     */
    public function __construct(
        string $value,
    )
    {
        parent::__construct($value);

        if (!is_a($value, RuntimeBusMessageHandlerInterface::class, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    'Class "%s" must implement %s.',
                    $value,
                    RuntimeBusMessageHandlerInterface::class,
                ),
            );
        }
    }
}
