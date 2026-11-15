<?php

/*Pomáhalo AI*/

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Class DbAuthenticator
 * Overí login a heslo voči tabuľke `users`. Heslo je v DB uložené len ako hash.
 *
 * @package App\Auth
 */
class DbAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::getAll('`login` = ?', [$username])[0] ?? null;
        if ($user !== null && password_verify($password, (string)$user->getPassword())) {
            return $user;
        }
        return null;
    }
}
