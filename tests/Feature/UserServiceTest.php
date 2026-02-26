<?php

use App\Services\UserService;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;


#[Group("user-service")]
class UserServiceTest extends TestCase
{

    public function test_get_all_users()
    {
        $users = resolve(UserService::class)->getAllUsers();
        $this->assertInstanceOf(Collection::class, $users);
    }


}
