<?php

declare(strict_types=1);

namespace Engine\RuntimeBus;

use Engine\Core\Collection\Exception\CollectionIntegrityException;
use Engine\Core\Collection\Exception\CollectionTypeException;
use Engine\Database\Exception\CoreDatabaseException;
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
     * @throws CollectionTypeException|CoreDatabaseException
     * @throws CollectionIntegrityException
     */
    public function consume(
        ?RuntimeBusConsumeCriteria $criteria = null,
    ): RuntimeBusDispatchedMessageInterfaceCollection
    {
        $particularChannel = null;
        if ($criteria?->channelName !== null) {
            $particularChannel = $this->channelRegistry->getByChannelName($criteria->channelName);
        }
        $channels = $particularChannel === null
            ? $this->channelRegistry->getAll()
            : new RuntimeBusChannelInterfaceCollection($particularChannel);

        $consumedMessages = new RuntimeBusDispatchedMessageInterfaceCollection();

        foreach ($channels as $channel) {
            $consumedMessages = $consumedMessages->mergeWith(
                $channel->consume($criteria),
            );
        }

        return $consumedMessages;
    }
}
