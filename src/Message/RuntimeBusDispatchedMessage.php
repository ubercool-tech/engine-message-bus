<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Message;

use DateTimeImmutable;
use Engine\RuntimeBus\Contract\Message\RuntimeBusDispatchedMessageInterface;
use Engine\RuntimeBus\Contract\Message\RuntimeBusMessageInterface;
use Engine\RuntimeBus\Enum\RuntimeBusDispatchedMessageStatusEnum;

final readonly class RuntimeBusDispatchedMessage implements RuntimeBusDispatchedMessageInterface
{
    public function __construct(
        private string $id,
        private RuntimeBusMessageInterface $message,
        private string $channelName,
        private DateTimeImmutable $dispatchedAt,
        private ?DateTimeImmutable $availableAt = null,
        private ?DateTimeImmutable $touchedAt = null,
        private ?DateTimeImmutable $consumedAt = null,
        private RuntimeBusDispatchedMessageStatusEnum $status = RuntimeBusDispatchedMessageStatusEnum::pending,
        private int $attemptCount = 0,
        private int $retryMaxAttempts = 3,
        private int $retryDelaySeconds = 60,
        private ?string $lastErrorMessage = null,
    )
    {
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getMessage(): RuntimeBusMessageInterface
    {
        return $this->message;
    }

    public function getStatus(): RuntimeBusDispatchedMessageStatusEnum
    {
        return $this->status;
    }

    public function markProcessing(DateTimeImmutable $touchedAt): RuntimeBusDispatchedMessageInterface
    {
        return new self(
            id: $this->id,
            message: $this->message,
            channelName: $this->channelName,
            dispatchedAt: $this->dispatchedAt,
            availableAt: $this->availableAt,
            touchedAt: $touchedAt,
            consumedAt: null,
            status: RuntimeBusDispatchedMessageStatusEnum::processing,
            attemptCount: $this->attemptCount + 1,
            retryMaxAttempts: $this->retryMaxAttempts,
            retryDelaySeconds: $this->retryDelaySeconds,
            lastErrorMessage: null,
        );
    }

    public function markCompleted(DateTimeImmutable $consumedAt): RuntimeBusDispatchedMessageInterface
    {
        return new self(
            id: $this->id,
            message: $this->message,
            channelName: $this->channelName,
            dispatchedAt: $this->dispatchedAt,
            availableAt: $this->availableAt,
            touchedAt: $this->touchedAt,
            consumedAt: $consumedAt,
            status: RuntimeBusDispatchedMessageStatusEnum::completed,
            attemptCount: $this->attemptCount,
            retryMaxAttempts: $this->retryMaxAttempts,
            retryDelaySeconds: $this->retryDelaySeconds,
            lastErrorMessage: null,
        );
    }

    public function scheduleRetry(
        DateTimeImmutable $availableAt,
        string $lastErrorMessage,
    ): RuntimeBusDispatchedMessageInterface
    {
        return new self(
            id: $this->id,
            message: $this->message,
            channelName: $this->channelName,
            dispatchedAt: $this->dispatchedAt,
            availableAt: $availableAt,
            touchedAt: $this->touchedAt,
            consumedAt: null,
            status: RuntimeBusDispatchedMessageStatusEnum::retryScheduled,
            attemptCount: $this->attemptCount,
            retryMaxAttempts: $this->retryMaxAttempts,
            retryDelaySeconds: $this->retryDelaySeconds,
            lastErrorMessage: $lastErrorMessage,
        );
    }

    public function markDead(
        string $lastErrorMessage,
        DateTimeImmutable $consumedAt,
    ): RuntimeBusDispatchedMessageInterface
    {
        return new self(
            id: $this->id,
            message: $this->message,
            channelName: $this->channelName,
            dispatchedAt: $this->dispatchedAt,
            availableAt: $this->availableAt,
            touchedAt: $this->touchedAt,
            consumedAt: $consumedAt,
            status: RuntimeBusDispatchedMessageStatusEnum::dead,
            attemptCount: $this->attemptCount,
            retryMaxAttempts: $this->retryMaxAttempts,
            retryDelaySeconds: $this->retryDelaySeconds,
            lastErrorMessage: $lastErrorMessage,
        );
    }

    public function getAttemptCount(): int
    {
        return $this->attemptCount;
    }

    public function setAvailableAt(DateTimeImmutable $availableAt): RuntimeBusDispatchedMessageInterface
    {
        return new self(
            id: $this->id,
            message: $this->message,
            channelName: $this->channelName,
            dispatchedAt: $this->dispatchedAt,
            availableAt: $availableAt,
            touchedAt: $this->touchedAt,
            consumedAt: $this->consumedAt,
            status: $this->status,
            attemptCount: $this->attemptCount,
            retryMaxAttempts: $this->retryMaxAttempts,
            retryDelaySeconds: $this->retryDelaySeconds,
            lastErrorMessage: $this->lastErrorMessage,
        );
    }

    public function setRetryMaxAttempts(int $retryMaxAttempts): RuntimeBusDispatchedMessageInterface
    {
        return new self(
            id: $this->id,
            message: $this->message,
            channelName: $this->channelName,
            dispatchedAt: $this->dispatchedAt,
            availableAt: $this->availableAt,
            touchedAt: $this->touchedAt,
            consumedAt: $this->consumedAt,
            status: $this->status,
            attemptCount: $this->attemptCount,
            retryMaxAttempts: $retryMaxAttempts,
            retryDelaySeconds: $this->retryDelaySeconds,
            lastErrorMessage: $this->lastErrorMessage,
        );
    }

    public function getRetryMaxAttempts(): int
    {
        return $this->retryMaxAttempts;
    }

    public function setRetryDelaySeconds(int $retryDelaySeconds): RuntimeBusDispatchedMessageInterface
    {
        return new self(
            id: $this->id,
            message: $this->message,
            channelName: $this->channelName,
            dispatchedAt: $this->dispatchedAt,
            availableAt: $this->availableAt,
            touchedAt: $this->touchedAt,
            consumedAt: $this->consumedAt,
            status: $this->status,
            attemptCount: $this->attemptCount,
            retryMaxAttempts: $this->retryMaxAttempts,
            retryDelaySeconds: $retryDelaySeconds,
            lastErrorMessage: $this->lastErrorMessage,
        );
    }

    public function getRetryDelaySeconds(): int
    {
        return $this->retryDelaySeconds;
    }

    public function getLastErrorMessage(): ?string
    {
        return $this->lastErrorMessage;
    }

    public function getChannelName(): string
    {
        return $this->channelName;
    }

    public function getDispatchedAt(): DateTimeImmutable
    {
        return $this->dispatchedAt;
    }

    public function getAvailableAt(): ?DateTimeImmutable
    {
        return $this->availableAt;
    }

    public function getTouchedAt(): ?DateTimeImmutable
    {
        return $this->touchedAt;
    }

    public function getConsumedAt(): ?DateTimeImmutable
    {
        return $this->consumedAt;
    }
}
