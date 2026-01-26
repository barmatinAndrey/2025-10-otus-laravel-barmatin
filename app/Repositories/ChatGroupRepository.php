<?php

namespace App\Repositories;

use App\Models\ChatGroup;
use Illuminate\Database\Eloquent\Collection;

class ChatGroupRepository
{
    public function getAllChatGroups(): Collection
    {
        return ChatGroup::orderBy("created_at")->get();
    }

    public function createChatGroup(string $chatGroupName): ChatGroup
    {
        return ChatGroup::create(["name" => $chatGroupName]);
    }
}
