<?php

namespace App\Services;

use App\Models\ChatGroup;
use App\Repositories\ChatGroupRepository;
use Illuminate\Database\Eloquent\Collection;

class ChatGroupServiceImpl implements ChatGroupService
{

    public function __construct(
        private ChatGroupRepository $chatGroupRepository)
    {
    }

    public function getAllChatGroups(): Collection
    {
        return $this->chatGroupRepository->getAllChatGroups();
    }

    public function createChatGroup(string $groupName, array $usersIds): ChatGroup
    {
        $chatGroup = $this->chatGroupRepository->createChatGroup($groupName);
        foreach ($usersIds as $userId) {
            $chatGroup->users()->attach($userId);
        }
        return $chatGroup;
    }
}
