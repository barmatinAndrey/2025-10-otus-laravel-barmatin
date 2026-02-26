<?php

use App\Models\ChatGroup;
use App\Models\User;
use App\Services\ChatGroupService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;


#[Group("chat-group-service")]
class ChatGroupServiceTest extends TestCase
{
    use RefreshDatabase;
    private ChatGroupService $chatGroupService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->chatGroupService = resolve(ChatGroupService::class);
    }


    public function test_create_chat_group()
    {
        $users = User::factory(3)->create();

        $expectedUserIds = $users->pluck('id')->toArray();
        $expectedChatGroup = $this->chatGroupService->createChatGroup("Test Chat Group", $expectedUserIds);

        $actualChatGroup = ChatGroup::find($expectedChatGroup->id);
        $actualUserIds = $actualChatGroup->users()->pluck('id')->toArray();

        $this->assertJsonStringEqualsJsonString($expectedChatGroup->toJson(), $actualChatGroup->toJson());
        $this->assertEqualsCanonicalizing($expectedUserIds, $actualUserIds);
    }

    public function test_get_all_chat_groups()
    {
        $chatGroups = $this->chatGroupService->getAllChatGroups();
        $this->assertInstanceOf(Collection::class, $chatGroups);
    }


}
