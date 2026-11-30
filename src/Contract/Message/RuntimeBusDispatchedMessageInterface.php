<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Contract\Message;

use DateTimeImmutable;
use Engine\RuntimeBus\Enum\RuntimeBusDispatchedMessageStatusEnum;

interface RuntimeBusDispatchedMessageInterface
{
    /**
     * Returns the unique identifier assigned by the RuntimeBus.
     */
    public function getId(): string;

    /**
     * Returns the original application message.
     */
    public function getMessage(): RuntimeBusMessageInterface;

    /**
     * Returns current status of dispatched message.
     */
    public function getStatus(): RuntimeBusDispatchedMessageStatusEnum;

    public function markProcessing(DateTimeImmutable $touchedAt): self;

    public function markCompleted(DateTimeImmutable $consumedAt): self;

    public function scheduleRetry(
        DateTimeImmutable $availableAt,
        string $lastErrorMessage,
    ): self;

    public function markDead(
        string $lastErrorMessage,
        DateTimeImmutable $consumedAt,
    ): self;

    /**
     * Returns how many processing attempts were made.
     */
    public function getAttemptCount(): int;

    public function setAvailableAt(DateTimeImmutable $availableAt): self;

    public function setRetryMaxAttempts(int $retryMaxAttempts): self;

    public function getRetryMaxAttempts(): int;

    public function setRetryDelaySeconds(int $retryDelaySeconds): self;

    public function getRetryDelaySeconds(): int;

    /**
     * Returns the last processing error message.
     */
    public function getLastErrorMessage(): ?string;

    /**
     * Returns the channel receiving this message.
     */
    public function getChannelName(): string;

    /**
     * Returns the time when this message was dispatched.
     */
    public function getDispatchedAt(): DateTimeImmutable;

    /**
     * Returns the earliest time when this message may be consumed.
     */
    public function getAvailableAt(): ?DateTimeImmutable;

    /**
     * Returns time when message was passed to consumer.
     */
    public function getTouchedAt(): ?DateTimeImmutable;

    /**
     * Returns time when consumer finished processing of the message.
     */
    public function getConsumedAt(): ?DateTimeImmutable;
}
