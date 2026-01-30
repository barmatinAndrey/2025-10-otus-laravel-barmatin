<?php

namespace App\Http\Controllers;

use App\Services\ChatGroupService;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChatGroupCreateController extends Controller
{
    private ChatGroupService $chatGroupService;
    private UserService $userService;
    public function __construct(ChatGroupService $chatGroupService, UserService $userService)
    {
        $this->chatGroupService = $chatGroupService;
        $this->userService = $userService;
    }

    public function index()
    {
        $chatGroups = $this->chatGroupService->getAllChatGroups();
        $chatUsers = $this->userService->getAllUsers();
        return view('layout.chat-group-create', compact('chatGroups', 'chatUsers'));
    }

    public function createChatGroup(Request $request): RedirectResponse
    {
        $groupName = $request->input('groupName');
        $users = $request->input('users');
        $this->chatGroupService->createChatGroup($groupName, $users);
        return redirect()->back();
    }
}
