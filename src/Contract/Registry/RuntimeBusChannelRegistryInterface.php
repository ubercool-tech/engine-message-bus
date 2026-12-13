<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Contract\Registry;

use Engine\RuntimeBus\Contract\Channel\RuntimeBusChannelInterface;
use Engine\RuntimeBus\Contract\Message\RuntimeBusMessageInterface;
use Engine\RuntimeBus\RuntimeBusChannelInterfaceCollection;

interface RuntimeBusChannelRegistryInterface
{
    /**
     * Returns all channels capable of accepting the given message.
     */
    public function getByMessage(
        RuntimeBusMessageInterface $message,
    ): RuntimeBusChannelInterfaceCollection;

    public function getByChannelName(string $channel): ?RuntimeBusChannelInterface;

    /**
     * Returns all registered channels.
     */
    public function getAll(): RuntimeBusChannelInterfaceCollection;
}
