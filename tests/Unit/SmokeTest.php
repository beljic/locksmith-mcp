<?php

declare(strict_types=1);

namespace Locksmith\Tests\Unit;

use Locksmith\Exception\LocksmithException;
use PHPUnit\Framework\TestCase;

final class SmokeTest extends TestCase
{
    public function testExceptionCarriesMessage(): void
    {
        self::assertSame('boom', LocksmithException::because('boom')->getMessage());
    }
}
