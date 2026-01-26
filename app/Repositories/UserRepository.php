<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserRepository
{

    public function getAllUsers():Collection
    {
        return User::all()->sortBy("name");
    }

}
