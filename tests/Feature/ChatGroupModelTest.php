<?php

use App\Models\ChatGroup;
use App\Models\User;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;


#[Group("chat-group-model")]
class ChatGroupModelTest extends TestCase
{

    public function test_chat_group_can_be_created()
    {
        $chatGroup = ChatGroup::create([
            'name' => 'Test Group',
        ]);

        $this->assertDatabaseHas('chat_groups', [
            'name' => 'Test Group',
        ]);
        $this->assertEquals('Test Group', $chatGroup->name);
    }

    public function test_chat_group_can_have_many_users()
    {
        $chatGroup = ChatGroup::factory()->create();
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        $chatGroup->users()->attach([$user1->id, $user2->id]);

        $this->assertCount(2, $chatGroup->fresh()->users);
        $this->assertTrue($chatGroup->users->contains($user1));
        $this->assertTrue($chatGroup->users->contains($user2));
    }

    public function test_user_can_have_many_chat_groups()
    {
        $user = User::factory()->create();
        $chatGroup1 = ChatGroup::factory()->create(['name' => 'Test Group 1']);
        $chatGroup2 = ChatGroup::factory()->create(['name' => 'Test Group 2']);

        $user->chatGroups()->attach([$chatGroup1->id, $chatGroup2->id]);

        $this->assertCount(2, $user->fresh()->chatGroups);
        $this->assertTrue($user->chatGroups->contains($chatGroup1));
        $this->assertTrue($user->chatGroups->contains($chatGroup2));
    }


}
