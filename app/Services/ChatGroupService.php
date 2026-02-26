<?php

namespace App\Services;

use App\Models\ChatGroup;
use Illuminate\Database\Eloquent\Collection;

interface ChatGroupService
{
    function getAllChatGroups(): Collection;

    function createChatGroup(string $groupName, array $usersIds) : ChatGroup;
}
