<?php

declare(strict_types=1);

namespace Engine\RuntimeBus;

use Engine\Core\Collection\AbstractCollection;
use Engine\Core\Collection\Exception\CollectionIntegrityException;
use Engine\RuntimeBus\Contract\Message\RuntimeBusDispatchedMessageInterface;

/** @extends AbstractCollection<RuntimeBusDispatchedMessageInterface> */
class RuntimeBusDispatchedMessageInterfaceCollection extends AbstractCollection
{
    /**
     * @throws CollectionIntegrityException
     */
    public function __construct(
        RuntimeBusDispatchedMessageInterface ...$elements
    )
    {
        parent::__construct(...$elements);
    }
}
