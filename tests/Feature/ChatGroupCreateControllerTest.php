<?php

use App\Models\User;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group("chat-group-create-controller")]
class ChatGroupCreateControllerTest extends TestCase
{

    public function test_index_page_forbidden()
    {
        $user = User::factory()->make();
        $response = $this
            ->actingAs($user)
            ->get(route('chat-group-create.index'));
        $response->assertStatus(403);


    }

    public function test_index_page_accessible()
    {
        $user = User::factory()->make();
        $user->is_admin = true;
        $response = $this
            ->actingAs($user)
            ->get(route('chat-group-create.index'));
        $response->assertStatus(200);


    }

}
