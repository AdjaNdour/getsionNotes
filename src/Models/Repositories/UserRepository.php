<?php

namespace App\Models\Repositories;

use App\Core\Database;
use App\Models\Entities\Utilisateur;

class UserRepository
{
    public static function selectUserByEmail(string $email): ?Utilisateur
    {
        $sql = "SELECT  u.id, u.nom_complet, u.login, u.password, u.role_id,
                        r.nom AS nom_role
            FROM utilisateurs u
            INNER JOIN roles r ON r.id = u.role_id
            WHERE u.login = :email
        ";

        $result = Database::executeQuery($sql, ['email' => $email], true);

        if (empty($result)) {
            return null;
        }
        return Utilisateur::toEntity($result);
    }
}
