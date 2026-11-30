<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Contract\Handler;

use Engine\RuntimeBus\Contract\Message\RuntimeBusDispatchedMessageInterface;
use Engine\RuntimeBus\RuntimeBusMessageClassName;

interface RuntimeBusMessageHandlerInterface
{
    /**
     * Returns supported by handler message class name.
     *
     * Single handler should be registered for one message type.
     */
    public static function getSupportedMessageClassName(): RuntimeBusMessageClassName;

    /**
     * Executes a single business operation for the given message.
     */
    public function handle(
        RuntimeBusDispatchedMessageInterface $dispatchedMessage,
    ): RuntimeBusDispatchedMessageInterface;
}
