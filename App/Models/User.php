<?php

/*Pomáhalo AI*/

namespace App\Models;

use Framework\Core\IIdentity;
use Framework\Core\Model;

/**
 * Class User
 * Používateľ aplikácie (tabuľka `users`). Slúži aj ako identita prihláseného používateľa.
 *
 * @package App\Models
 */
class User extends Model implements IIdentity
{
    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';

    protected ?int $id = null;
    protected ?string $login = null;
    protected ?string $name = null;
    protected ?string $email = null;
    protected ?string $password = null; // hash hesla, nie heslo
    protected ?string $role = null;
    protected ?string $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(?string $login): void
    {
        $this->login = $login;
    }

    /**
     * Zobrazované meno (vyžaduje rozhranie IIdentity).
     */
    public function getName(): string
    {
        return (string)$this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $passwordHash): void
    {
        $this->password = $passwordHash;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): void
    {
        $this->role = $role;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }
}
