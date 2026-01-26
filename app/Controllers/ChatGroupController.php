<?php

namespace App\Controllers;

use App\Repositories\UserRepository;
use App\Services\ChatGroupService;
use Illuminate\Http\Request;

class ChatGroupController
{
    private ChatGroupService $chatGroupService;
    private UserRepository $userRepository;

    public function __construct(ChatGroupService $chatGroupService, UserRepository $userRepository)
    {
        $this->chatGroupService = $chatGroupService;
        $this->userRepository = $userRepository;
    }

    public function index()
    {
        $chatGroups = $this->chatGroupService->getAllChatGroups();
        $chatUsers = $this->userRepository->getAllUsers();
        return view('layout.chat-groups', compact('chatGroups', 'chatUsers'));
    }

    public function createChatGroup(Request $request)
    {
        $groupName = $request->input('groupName');
        $users = $request->input('users');
        $this->chatGroupService->createChatGroup($groupName, $users);
        return redirect()->back();
    }
}
