<?php

declare(strict_types=1);
use PHPUnit\Framework\TestCase;

final class PasswordHashTest extends TestCase
{
    public function testPasswordHashAndVerify(): void
    {
        $hash = password_hash('Admin@123', PASSWORD_DEFAULT);
        self::assertNotSame('Admin@123', $hash);
        self::assertTrue(password_verify('Admin@123', $hash));
    }
}
