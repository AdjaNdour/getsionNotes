<?php
require_once PATHBASE . "/src/Models/Repositories/UserRepository.php";

class UserService
{
    public static function getUserByEmail(string $email)
    {
        return UserRepository::selectUserByEmail($email);
    }
}
