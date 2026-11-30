<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Channel;

use DateMalformedStringException;
use DateTimeImmutable;
use Engine\Core\Collection\Exception\CollectionIntegrityException;
use Engine\Database\Exception\CoreDatabaseException;
use Engine\Lock\Contract\LockRepositoryInterface;
use Engine\RuntimeBus\Contract\Channel\RuntimeBusChannelInterface;
use Engine\RuntimeBus\Contract\Handler\RuntimeBusMessageHandlerResolverInterface;
use Engine\RuntimeBus\Contract\Message\RuntimeBusDispatchedMessageInterface;
use Engine\RuntimeBus\Contract\Message\RuntimeBusMessageInterface;
use Engine\RuntimeBus\Contract\Repository\RuntimeBusChannelRepositoryInterface;
use Engine\RuntimeBus\Criteria\RuntimeBusConsumeCriteria;
use Engine\RuntimeBus\Enum\RuntimeBusDispatchedMessageStatusEnum;
use Engine\RuntimeBus\Exception\RuntimeBusException;
use Engine\RuntimeBus\Message\RuntimeBusDispatchedMessage;
use Engine\RuntimeBus\RuntimeBusDispatchParameterCollection;
use Engine\RuntimeBus\RuntimeBusDispatchedMessageInterfaceCollection;
use Engine\RuntimeBus\RuntimeBusMessageClassName;
use Engine\RuntimeBus\RuntimeBusMessageHandlerClassNameCollection;
use Engine\RuntimeBus\Exception\DuplicateRuntimeBusMessageHandlerException;
use Engine\RuntimeBus\Exception\InvalidRuntimeBusChannelNameException;
use Engine\RuntimeBus\Exception\RuntimeBusMessageHandlerNotFoundException;
use Throwable;

readonly class RuntimeBusChannel implements RuntimeBusChannelInterface
{
    private const LOCK_TTL_PARAMETER_NAME = 'lockTtl';
    private const DEFAULT_LOCK_TTL = 60;

    private string $channelName;

    private RuntimeBusMessageHandlerClassNameCollection $messageHandlerClassNameCollection;

    /**
     * @throws DuplicateRuntimeBusMessageHandlerException
     * @throws InvalidRuntimeBusChannelNameException|CollectionIntegrityException
     */
    public function __construct(
        string $channelName,
        private RuntimeBusChannelRepositoryInterface $repository,
        private LockRepositoryInterface $lockRepository,
        private RuntimeBusMessageHandlerResolverInterface $messageHandlerResolver,
        private ?RuntimeBusDispatchParameterCollection $dispatchParameters = null,
        ?RuntimeBusMessageHandlerClassNameCollection $messageHandlerClassNameCollection = null,
    )
    {
        $this->channelName = trim($channelName);
        $this->messageHandlerClassNameCollection = $messageHandlerClassNameCollection
            ?? new RuntimeBusMessageHandlerClassNameCollection();

        if ($this->channelName === '') {
            throw new InvalidRuntimeBusChannelNameException(
                message: 'Runtime bus channel name cannot be empty.',
                sourceClass: self::class,
            );
        }

        $messageClassNames = [];

        foreach ($this->messageHandlerClassNameCollection as $messageHandlerClassName) {
            $messageClassName = (string) $messageHandlerClassName->value::getSupportedMessageClassName();

            if (isset($messageClassNames[$messageClassName])) {
                throw new DuplicateRuntimeBusMessageHandlerException(
                    message: 'Runtime bus channel cannot contain duplicate message handlers.',
                    sourceClass: self::class,
                    context: [
                        'messageClassName' => $messageClassName,
                    ],
                );
            }

            $messageClassNames[$messageClassName] = true;
        }
    }

    public function getName(): string
    {
        return $this->channelName;
    }

    public function supports(
        RuntimeBusMessageInterface $message,
    ): bool
    {
        $messageClassName = new RuntimeBusMessageClassName($message::class);

        foreach ($this->messageHandlerClassNameCollection as $messageHandlerClassName) {
            if ((string) $messageHandlerClassName->value::getSupportedMessageClassName() === (string) $messageClassName) {
                return true;
            }
        }

        return false;
    }

    /**
     * @throws CoreDatabaseException
     * @throws RuntimeBusException
     * @throws RuntimeBusMessageHandlerNotFoundException
     */
    public function dispatch(
        RuntimeBusMessageInterface $message,
        ?RuntimeBusDispatchParameterCollection $parameters = null,
    ): RuntimeBusDispatchedMessageInterface
    {
        if (!$this->supports($message)) {
            throw new RuntimeBusMessageHandlerNotFoundException(
                message: 'Runtime bus channel handler was not found.',
                sourceClass: self::class,
                context: [
                    'messageClassName' => $message::class,
                ],
            );
        }

        $dispatchedMessage = new RuntimeBusDispatchedMessage(
            id: '',
            message: $message,
            channelName: $this->getName(),
            dispatchedAt: new DateTimeImmutable(),
        );

        $parameterMap = [];

        foreach ($this->dispatchParameters ?? new RuntimeBusDispatchParameterCollection() as $parameter) {
            $parameterMap[$parameter->getName()] = $parameter;
        }

        foreach ($parameters ?? new RuntimeBusDispatchParameterCollection() as $parameter) {
            $parameterMap[$parameter->getName()] = $parameter;
        }

        foreach ($parameterMap as $parameter) {
            if ($parameter->getName() === self::LOCK_TTL_PARAMETER_NAME) {
                continue;
            }

            $setterName = $parameter->getSetterName();

            if (!method_exists(RuntimeBusDispatchedMessageInterface::class, $setterName)) {
                throw new RuntimeBusException(
                    message: 'Runtime bus dispatch parameter is not supported.',
                    sourceClass: self::class,
                    context: [
                        'parameterName' => $parameter->getName(),
                        'setterName' => $setterName,
                    ],
                );
            }

            $dispatchedMessage = $dispatchedMessage->{$setterName}($parameter->getValue());
        }

        return $this->repository->save($dispatchedMessage);
    }

    /**
     * @throws CollectionIntegrityException
     * @throws CoreDatabaseException|DateMalformedStringException
     */
    public function consume(
        ?RuntimeBusConsumeCriteria $criteria = null,
    ): RuntimeBusDispatchedMessageInterfaceCollection
    {
        if (
            $criteria?->channelName !== null
            && $criteria->channelName !== $this->getName()
        ) {
            return new RuntimeBusDispatchedMessageInterfaceCollection();
        }

        $claimLockKey = 'runtime-bus:claim:' . $this->getName();
        $lockTtlParameter = $this->dispatchParameters?->getElementBy(
            key: 'name',
            value: self::LOCK_TTL_PARAMETER_NAME,
        );
        $lockTtl = $lockTtlParameter === null
            ? self::DEFAULT_LOCK_TTL
            : (int) $lockTtlParameter->getValue();

        if (!$this->lockRepository->acquire($claimLockKey, $lockTtl)) {
            return new RuntimeBusDispatchedMessageInterfaceCollection();
        }

        try {
            $messages = $this->repository->findByCriteria(
                criteria: new RuntimeBusConsumeCriteria(
                    channelName: $this->getName(),
                    messageClassName: $criteria?->messageClassName,
                    limit: $criteria?->limit ?? 1,
                ),
                processingStartedBefore: new DateTimeImmutable(sprintf('%+d seconds', -$lockTtl)),
            );
        } finally {
            $this->lockRepository->release($claimLockKey);
        }

        $processedMessages = [];

        foreach ($messages as $message) {
            $concurrencyLockKey = 'runtime-bus:concurrency:'
                . $message->getMessage()->getConcurrencyKey();

            if (!$this->lockRepository->acquire($concurrencyLockKey, $lockTtl)) {
                continue;
            }

            try {
                $processingMessage = $message;
                if ($message->getStatus() === RuntimeBusDispatchedMessageStatusEnum::processing) {
                    $lastErrorMessage = 'Runtime bus message processing timed out.';
                } else {
                    $processingMessage = $message->markProcessing(new DateTimeImmutable());
                    if (!$this->repository->saveIfUnchanged($message, $processingMessage)) {
                        continue;
                    }

                    $lastErrorMessage = null;
                    try {
                        $handler = null;
                        foreach ($this->messageHandlerClassNameCollection as $messageHandlerClassName) {
                            if (
                                (string) $messageHandlerClassName->value::getSupportedMessageClassName()
                                === $message->getMessage()::class
                            ) {
                                $handler = $this->messageHandlerResolver->resolve($messageHandlerClassName);
                                break;
                            }
                        }

                        if ($handler === null) {
                            throw new RuntimeBusMessageHandlerNotFoundException(
                                message: 'Runtime bus message handler was not found.',
                                sourceClass: self::class,
                                context: [
                                    'messageClassName' => $message->getMessage()::class,
                                ],
                            );
                        }

                        $handler->handle($processingMessage);
                    } catch (Throwable $exception) {
                        $lastErrorMessage = $exception->getMessage();
                    }
                }

                if ($lastErrorMessage === null) {
                    $processedMessage = $processingMessage->markCompleted(new DateTimeImmutable());
                } elseif ($processingMessage->getAttemptCount() >= $processingMessage->getRetryMaxAttempts()) {
                    $processedMessage = $processingMessage->markDead(
                        lastErrorMessage: $lastErrorMessage,
                        consumedAt: new DateTimeImmutable(),
                    );
                } else {
                    $processedMessage = $processingMessage->scheduleRetry(
                        availableAt: new DateTimeImmutable(
                            '+' . $processingMessage->getRetryDelaySeconds() . ' seconds',
                        ),
                        lastErrorMessage: $lastErrorMessage,
                    );
                }

                if ($this->repository->saveIfUnchanged($processingMessage, $processedMessage)) {
                    $processedMessages[] = $processedMessage;
                }
            } finally {
                $this->lockRepository->release($concurrencyLockKey);
            }
        }

        return new RuntimeBusDispatchedMessageInterfaceCollection(...$processedMessages);
    }

    public function getMessageHandlerClassNameCollection(): RuntimeBusMessageHandlerClassNameCollection
    {
        return $this->messageHandlerClassNameCollection;
    }
}
