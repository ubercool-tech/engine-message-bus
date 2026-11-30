<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Contract\Handler;

use Engine\RuntimeBus\Exception\RuntimeBusException;
use Engine\RuntimeBus\RuntimeBusMessageHandlerClassName;

interface RuntimeBusMessageHandlerResolverInterface
{
    /**
     * @throws RuntimeBusException
     */
    public function resolve(
        RuntimeBusMessageHandlerClassName $messageHandlerClassName,
    ): RuntimeBusMessageHandlerInterface;
}
