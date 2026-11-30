<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Contract\Message;

interface RuntimeBusMessageInterface
{
    /**
     * Returns the concurrent execution scope key.
     *
     * RuntimeBus guarantees that messages with the same key
     * will not be processed in parallel.
     *
     * Examples:
     * order:23
     * order:23:export
     * customer:15:balance
     */
    public function getConcurrencyKey(): string;

    /**
     * Serializes the message for persistent storage.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array;

    /**
     * Restores the message from the saved state.
     *
     * @param array<string, mixed> $payload
     */
    public static function buildFromArray(array $payload): static;
}
