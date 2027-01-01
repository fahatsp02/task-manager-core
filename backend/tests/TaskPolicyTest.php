<?php

declare(strict_types=1);
use PHPUnit\Framework\TestCase;
use TaskManager\Policies\TaskPolicy;

final class TaskPolicyTest extends TestCase
{
    public function testUserCanOnlyUpdateOwnTask(): void
    {
        $policy = new TaskPolicy();
        $user = ['id' => 5, 'role' => 'user'];
        self::assertTrue($policy->update($user, ['user_id' => 5]));
        self::assertFalse($policy->update($user, ['user_id' => 6]));
    }
    public function testAdminCanUpdateAnotherUsersTask(): void
    {
        $policy = new TaskPolicy();
        self::assertTrue($policy->update(['id' => 1, 'role' => 'admin'], ['user_id' => 6]));
    }
}
