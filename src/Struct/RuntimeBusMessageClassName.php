<?php

declare(strict_types=1);

namespace Engine\RuntimeBus;

use Engine\Core\ValueObject\ClassName;
use Engine\RuntimeBus\Contract\Message\RuntimeBusMessageInterface;
use InvalidArgumentException;

final readonly class RuntimeBusMessageClassName extends ClassName
{
    /**
     * @param class-string<RuntimeBusMessageInterface> $value
     *
     * @throws InvalidArgumentException
     */
    public function __construct(
        string $value,
    )
    {
        parent::__construct($value);

        if (!is_a($value, RuntimeBusMessageInterface::class, true)) {
            throw new InvalidArgumentException(
                sprintf(
                    'Class "%s" must implement %s.',
                    $value,
                    RuntimeBusMessageInterface::class,
                ),
            );
        }
    }
}
