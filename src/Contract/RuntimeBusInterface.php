<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Contract;

use Engine\RuntimeBus\Contract\Message\RuntimeBusMessageInterface;
use Engine\RuntimeBus\Criteria\RuntimeBusConsumeCriteria;
use Engine\RuntimeBus\RuntimeBusDispatchParameterCollection;
use Engine\RuntimeBus\RuntimeBusDispatchedMessageInterfaceCollection;

interface RuntimeBusInterface
{
    /**
     * Dispatches the message to every registered channel
     * that supports the given message.
     *
     * The method persists the message for future processing
     * and does not execute handlers synchronously.
     */
    public function dispatch(
        RuntimeBusMessageInterface $message,
        ?RuntimeBusDispatchParameterCollection $parameters = null,
    ): RuntimeBusDispatchedMessageInterfaceCollection;

    /**
     * Performs a single consumption cycle.
     *
     * When no criteria are provided, the bus may consume
     * any available message from any registered channel.
     */
    public function consume(
        ?RuntimeBusConsumeCriteria $criteria = null,
    ): RuntimeBusDispatchedMessageInterfaceCollection;
}
