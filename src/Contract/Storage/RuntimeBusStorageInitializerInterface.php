<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Contract\Storage;

use Engine\Database\Exception\CoreDatabaseException;

interface RuntimeBusStorageInitializerInterface
{
    /**
     * @throws CoreDatabaseException
     */
    public function isInitialized(): bool;

    /**
     * @throws CoreDatabaseException
     */
    public function initialize(): void;
}
