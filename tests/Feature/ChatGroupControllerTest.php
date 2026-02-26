<?php

use App\Models\User;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group("chat-groups-controller")]
class ChatGroupControllerTest extends TestCase
{

    public function test_index_page_accessible()
    {
        $user = User::factory()->make();
        $response = $this
            ->actingAs($user)
            ->get(route('chat-groups.index'));
        $response->assertStatus(200);


    }

}
