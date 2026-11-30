<?php

declare(strict_types=1);

namespace Engine\RuntimeBus;

use Engine\Core\Collection\AbstractCollection;
use Engine\Core\Collection\Exception\CollectionIntegrityException;
use Engine\RuntimeBus\Contract\Handler\RuntimeBusMessageHandlerInterface;

/** @extends AbstractCollection<RuntimeBusMessageHandlerInterface> */
class RuntimeBusMessageHandlerInterfaceCollection extends AbstractCollection
{
    /**
     * @throws CollectionIntegrityException
     */
    public function __construct(
        RuntimeBusMessageHandlerInterface ...$elements
    )
    {
        parent::__construct(...$elements);
    }
}
