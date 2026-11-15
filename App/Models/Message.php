<?php

/*Pomáhalo AI*/

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Message
 * Správa záujemcu predajcovi k ponuke auta (tabuľka `messages`).
 * Vzťahy: cars 1:N messages, users 1:N messages (odosielateľ aj príjemca).
 *
 * @package App\Models
 */
class Message extends Model
{
    protected ?int $id = null;
    protected ?int $carId = null;
    protected ?int $senderId = null;
    protected ?int $recipientId = null;
    protected ?string $text = null;
    protected ?string $createdAt = null;
    protected ?string $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCarId(): ?int
    {
        return $this->carId;
    }

    public function setCarId(?int $carId): void
    {
        $this->carId = $carId;
    }

    public function getSenderId(): ?int
    {
        return $this->senderId;
    }

    public function setSenderId(?int $senderId): void
    {
        $this->senderId = $senderId;
    }

    public function getRecipientId(): ?int
    {
        return $this->recipientId;
    }

    public function setRecipientId(?int $recipientId): void
    {
        $this->recipientId = $recipientId;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(?string $text): void
    {
        $this->text = $text;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?string $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }
}
