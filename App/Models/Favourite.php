<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Favourite
 * Model pre obľúbené položky používateľa (tabuľka `favorite`).
 *
 * @package App\Models
 */
class Favourite extends Model
{
    protected ?int $id = null;
    protected ?int $userId = null;
    protected ?int $carId = null;
    protected ?string $createdAt = null;
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $userId): void
    {
        $this->userId = $userId;
    }

    public function getCarId(): ?int
    {
        return $this->carId;
    }

    public function setCarId(?int $carId): void
    {
        $this->carId = $carId;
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