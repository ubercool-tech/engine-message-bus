<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Contract\Channel;

use Engine\Database\Exception\CoreDatabaseException;
use Engine\RuntimeBus\Contract\Message\RuntimeBusDispatchedMessageInterface;
use Engine\RuntimeBus\Contract\Message\RuntimeBusMessageInterface;
use Engine\RuntimeBus\Criteria\RuntimeBusConsumeCriteria;
use Engine\RuntimeBus\RuntimeBusDispatchParameterCollection;
use Engine\RuntimeBus\RuntimeBusDispatchedMessageInterfaceCollection;
use Engine\RuntimeBus\RuntimeBusMessageHandlerClassNameCollection;

interface RuntimeBusChannelInterface
{
    /**
     * Returns the configured channel name.
     */
    public function getName(): string;

    /**
     * Determines whether the channel accepts the given message.
     */
    public function supports(
        RuntimeBusMessageInterface $message,
    ): bool;

    /**
     * Persists the message for future processing.
     *
     * @throws CoreDatabaseException
     */
    public function dispatch(
        RuntimeBusMessageInterface $message,
        ?RuntimeBusDispatchParameterCollection $parameters = null,
    ): RuntimeBusDispatchedMessageInterface;

    /**
     * Runs a channel's consumers that match filtering criteria.
     *
     * @throws CoreDatabaseException
     */
    public function consume(
        ?RuntimeBusConsumeCriteria $criteria = null,
    ): RuntimeBusDispatchedMessageInterfaceCollection;

    /**
     * Returns all handlers registered in the channel.
     */
    public function getMessageHandlerClassNameCollection(): RuntimeBusMessageHandlerClassNameCollection;
}
