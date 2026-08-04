<?php

declare(strict_types=1);

namespace Locksmith\Exception;

final class LocksmithException extends \RuntimeException
{
    public static function because(string $message): self
    {
        return new self($message);
    }
}
