<?php

declare(strict_types=1);

namespace Engine\RuntimeBus;

use Engine\Core\Collection\AbstractCollection;
use Engine\Core\Collection\Exception\CollectionIntegrityException;

/** @extends AbstractCollection<RuntimeBusMessageHandlerClassName> */
class RuntimeBusMessageHandlerClassNameCollection extends AbstractCollection
{
    /**
     * @throws CollectionIntegrityException
     */
    public function __construct(
        RuntimeBusMessageHandlerClassName ...$elements
    )
    {
        parent::__construct(...$elements);
    }
}
