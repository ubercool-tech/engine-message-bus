<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Contract\Repository;

use DateTimeImmutable;
use Engine\Database\Exception\CoreDatabaseException;
use Engine\RuntimeBus\Contract\Message\RuntimeBusDispatchedMessageInterface;
use Engine\RuntimeBus\Criteria\RuntimeBusConsumeCriteria;
use Engine\RuntimeBus\RuntimeBusDispatchedMessageInterfaceCollection;

interface RuntimeBusChannelRepositoryInterface
{
    /**
     * Persists a dispatched message.
     *
     * @throws CoreDatabaseException
     */
    public function save(
        RuntimeBusDispatchedMessageInterface $message,
    ): RuntimeBusDispatchedMessageInterface;

    /**
     * @throws CoreDatabaseException
     */
    public function saveIfUnchanged(
        RuntimeBusDispatchedMessageInterface $expected,
        RuntimeBusDispatchedMessageInterface $updated,
    ): bool;

    /**
     * Returns dispatched messages matching the specified criteria.
     */
    public function findByCriteria(
        RuntimeBusConsumeCriteria $criteria,
        ?DateTimeImmutable $processingStartedBefore = null,
    ): RuntimeBusDispatchedMessageInterfaceCollection;

    /**
     * Deletes a dispatched message.
     */
    public function delete(
        RuntimeBusDispatchedMessageInterface $message,
    ): void;
}
