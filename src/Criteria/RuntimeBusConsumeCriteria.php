<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Criteria;

use Engine\RuntimeBus\RuntimeBusMessageClassName;
use InvalidArgumentException;

readonly class RuntimeBusConsumeCriteria
{
    /**
     * @throws InvalidArgumentException
     */
    public function __construct(
        public ?string $channelName = null,
        public ?RuntimeBusMessageClassName $messageClassName = null,
        public int $limit = 1,
    )
    {
        if ($this->limit < 1) {
            throw new InvalidArgumentException(
                'Consume limit must be greater than zero.',
            );
        }
    }
}
