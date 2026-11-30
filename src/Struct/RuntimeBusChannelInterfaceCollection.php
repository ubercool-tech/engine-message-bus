<?php

declare(strict_types=1);

namespace Engine\RuntimeBus;

use Engine\Core\Collection\AbstractCollection;
use Engine\Core\Collection\Exception\CollectionIntegrityException;
use Engine\RuntimeBus\Contract\Channel\RuntimeBusChannelInterface;

/** @extends AbstractCollection<RuntimeBusChannelInterface> */
class RuntimeBusChannelInterfaceCollection extends AbstractCollection
{
    /**
     * @throws CollectionIntegrityException
     */
    public function __construct(
        RuntimeBusChannelInterface ...$elements
    )
    {
        parent::__construct(...$elements);
    }
}
