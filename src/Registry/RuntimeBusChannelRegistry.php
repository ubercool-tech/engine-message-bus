<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Registry;

use Engine\Core\Collection\Exception\CollectionIntegrityException;
use Engine\RuntimeBus\Contract\Channel\RuntimeBusChannelInterface;
use Engine\RuntimeBus\Contract\Message\RuntimeBusMessageInterface;
use Engine\RuntimeBus\Contract\Registry\RuntimeBusChannelRegistryInterface;
use Engine\RuntimeBus\RuntimeBusChannelInterfaceCollection;
use Engine\RuntimeBus\Exception\DuplicateRuntimeBusChannelException;
use Engine\RuntimeBus\Exception\DuplicateRuntimeBusMessageHandlerException;

class RuntimeBusChannelRegistry implements RuntimeBusChannelRegistryInterface
{
    private RuntimeBusChannelInterfaceCollection $channelCollection;

    /**
     * @throws CollectionIntegrityException
     * @throws DuplicateRuntimeBusChannelException
     * @throws DuplicateRuntimeBusMessageHandlerException
     */
    public function __construct(
        RuntimeBusChannelInterface ...$channels
    )
    {
        $this->channelCollection = new RuntimeBusChannelInterfaceCollection(...$channels);
        $channelNames = [];

        foreach ($this->channelCollection as $channel) {
            $channelName = (string) $channel->getName();

            if (isset($channelNames[$channelName])) {
                throw new DuplicateRuntimeBusChannelException(
                    message: 'Runtime bus cannot contain duplicate channels.',
                    sourceClass: self::class,
                    context: [
                        'channelName' => $channelName,
                    ],
                );
            }

            $channelNames[$channelName] = true;
            $messageClassNames = [];

            foreach ($channel->getMessageHandlerClassNameCollection() as $messageHandlerClassName) {
                $messageClassName = (string) $messageHandlerClassName->value::getSupportedMessageClassName();

                if (isset($messageClassNames[$messageClassName])) {
                    throw new DuplicateRuntimeBusMessageHandlerException(
                        message: 'Runtime bus channel cannot contain duplicate message handlers.',
                        sourceClass: self::class,
                        context: [
                            'messageClassName' => $messageClassName,
                            'channelName' => (string) $channel->getName(),
                        ],
                    );
                }

                $messageClassNames[$messageClassName] = true;
            }
        }
    }

    /**
     * @throws CollectionIntegrityException
     */
    public function getByMessage(
        RuntimeBusMessageInterface $message,
    ): RuntimeBusChannelInterfaceCollection
    {
        $channels = [];

        foreach ($this->channelCollection as $channel) {
            if ($channel->supports($message)) {
                $channels[] = $channel;
            }
        }

        return new RuntimeBusChannelInterfaceCollection(...$channels);
    }

    public function getByChannelName(string $channel): ?RuntimeBusChannelInterface
    {
        return $this->channelCollection->getElementBy('name', $channel);
    }

    public function getAll(): RuntimeBusChannelInterfaceCollection
    {
        return $this->channelCollection;
    }
}
