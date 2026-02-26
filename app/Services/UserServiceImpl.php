<?php

namespace App\Services;

use App\Repositories\UserRepository;
use Illuminate\Database\Eloquent\Collection;

class UserServiceImpl implements UserService
{

    public function __construct(private UserRepository $userRepository)
    {
    }

    public function getAllUsers():Collection
    {
        return $this->userRepository->getAllUsers();
    }
}
