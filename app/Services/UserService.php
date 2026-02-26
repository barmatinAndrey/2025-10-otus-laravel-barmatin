<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Collection;

interface UserService
{
    function getAllUsers():Collection;
}
