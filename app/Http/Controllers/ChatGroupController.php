<?php

namespace App\Http\Controllers;

use App\Services\ChatGroupService;

class ChatGroupController
{
    private ChatGroupService $chatGroupService;

    public function __construct(ChatGroupService $chatGroupService)
    {
        $this->chatGroupService = $chatGroupService;
    }

    public function index()
    {
        $chatGroups = $this->chatGroupService->getAllChatGroups();
        return view('layout.chat-groups', compact('chatGroups'));
    }

}
