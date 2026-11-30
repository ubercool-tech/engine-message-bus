<?php

declare(strict_types=1);

namespace Engine\RuntimeBus\Handler;

use Engine\Core\App\Contract\ClassResolverInterface;
use Engine\RuntimeBus\Contract\Handler\RuntimeBusMessageHandlerInterface;
use Engine\RuntimeBus\Contract\Handler\RuntimeBusMessageHandlerResolverInterface;
use Engine\RuntimeBus\Exception\RuntimeBusException;
use Engine\RuntimeBus\RuntimeBusMessageHandlerClassName;
use Throwable;

final readonly class RuntimeBusMessageHandlerResolver implements RuntimeBusMessageHandlerResolverInterface
{
    public function __construct(
        private ClassResolverInterface $classResolver,
    )
    {
    }

    /**
     * @throws RuntimeBusException
     */
    public function resolve(
        RuntimeBusMessageHandlerClassName $messageHandlerClassName,
    ): RuntimeBusMessageHandlerInterface
    {
        try {
            $handler = $this->classResolver->resolveClass($messageHandlerClassName);
        } catch (Throwable $exception) {
            throw new RuntimeBusException(
                message: 'Runtime bus message handler cannot be resolved.',
                sourceClass: self::class,
                previous: $exception,
                context: [
                    'messageHandlerClassName' => $messageHandlerClassName->value,
                ],
            );
        }

        if (!$handler instanceof RuntimeBusMessageHandlerInterface) {
            throw new RuntimeBusException(
                message: 'Runtime bus message handler resolver returned invalid handler.',
                sourceClass: self::class,
                context: [
                    'messageHandlerClassName' => $messageHandlerClassName->value,
                    'resolvedClassName' => $handler::class,
                ],
            );
        }

        return $handler;
    }
}
