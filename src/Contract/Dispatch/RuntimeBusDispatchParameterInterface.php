<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Contract\Dispatch;

interface RuntimeBusDispatchParameterInterface
{
    public function getName(): string;

    public function getSetterName(): string;

    public function getValue(): mixed;
}
