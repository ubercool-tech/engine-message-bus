<?php

declare(strict_types=1);

namespace Engine\RuntimeBus;

use Engine\Core\Collection\Exception\CollectionIntegrityException;
use Engine\Core\Collection\Exception\CollectionTypeException;
use Engine\RuntimeBus\Contract\Message\RuntimeBusMessageInterface;
use Engine\RuntimeBus\Contract\Registry\RuntimeBusChannelRegistryInterface;
use Engine\RuntimeBus\Contract\RuntimeBusInterface;
use Engine\RuntimeBus\Criteria\RuntimeBusConsumeCriteria;
use Throwable;

class EngineRuntimeBus implements RuntimeBusInterface
{
    public function __construct(
        private readonly RuntimeBusChannelRegistryInterface $channelRegistry,
    )
    {
    }

    /**
     * @throws CollectionIntegrityException
     * @throws CollectionTypeException
     * @throws Throwable
     */
    public function dispatch(
        RuntimeBusMessageInterface $message,
        ?RuntimeBusDispatchParameterCollection $parameters = null,
    ): RuntimeBusDispatchedMessageInterfaceCollection
    {
        $dispatchedMessages = new RuntimeBusDispatchedMessageInterfaceCollection();

        foreach ($this->channelRegistry->getByMessage($message) as $channel) {
            $dispatchedMessages = $dispatchedMessages->mergeWith(
                new RuntimeBusDispatchedMessageInterfaceCollection(
                    $channel->dispatch(
                        message: $message,
                        parameters: $parameters,
                    ),
                ),
            );
        }

        return $dispatchedMessages;
    }

    /**
     * @throws CollectionTypeException
     */
    public function consume(
        ?RuntimeBusConsumeCriteria $criteria = null,
    ): RuntimeBusDispatchedMessageInterfaceCollection
    {
        $consumedMessages = new RuntimeBusDispatchedMessageInterfaceCollection();

        foreach ($this->channelRegistry->getAll() as $channel) {
            $consumedMessages = $consumedMessages->mergeWith(
                $channel->consume($criteria),
            );
        }

        return $consumedMessages;
    }
}
