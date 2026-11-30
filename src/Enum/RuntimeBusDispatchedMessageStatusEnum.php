<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Enum;

enum RuntimeBusDispatchedMessageStatusEnum: string
{
    case pending = 'pending';
    case processing = 'processing';
    case completed = 'completed';
    case retryScheduled = 'retryScheduled';
    case dead = 'dead';
}
