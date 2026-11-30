<?php

declare(strict_types=1);

namespace Engine\RuntimeBus;

use Engine\Core\Collection\AbstractCollection;
use Engine\Core\Collection\Exception\CollectionIntegrityException;
use Engine\RuntimeBus\Contract\Dispatch\RuntimeBusDispatchParameterInterface;

/** @extends AbstractCollection<RuntimeBusDispatchParameterInterface> */
class RuntimeBusDispatchParameterCollection extends AbstractCollection
{
    /**
     * @throws CollectionIntegrityException
     */
    public function __construct(
        RuntimeBusDispatchParameterInterface ...$elements
    )
    {
        parent::__construct(...$elements);
    }
}
