<?php

namespace App\Services;

use App\Models\Repositories\UserRepository;

class UserService
{
    public static function getUserByEmail(string $email)
    {
        return UserRepository::selectUserByEmail($email);
    }
}
