<?php

namespace App\Core\Notify\Tests\Integration;

use App\Core\User\Entities\User;
use Imanghafoori\EloquentMockery\FakeDB;
use Tests\TestCase;

class UserFinderTest extends TestCase
{
    /** @test */
    public function get_user_info(): void
    {
        FakeDB::mockQueryBuilder();

        // ...
        FakeDB::addRow('users', ['id' => 1, 'username' => 'faky', 'password' => '12345']);
        FakeDB::addRow('users', ['id' => 1, 'username' => 'maky', 'password' => '54321']);

        $user = User::query()->first();

        dd($user);
    }
}
