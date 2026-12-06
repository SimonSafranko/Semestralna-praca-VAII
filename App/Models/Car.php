<?php

/*Pomáhalo AI*/

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Car
 * Automobil ponúkaný na predaj (tabuľka `cars`).
 *
 * @package App\Models
 */
class Car extends Model
{
    /** Povolené hodnoty pre výberové polia formulára */
    public const FUELS = ['Benzín', 'Diesel', 'Hybrid', 'Elektro', 'LPG'];
    public const TRANSMISSIONS = ['Manuálna', 'Automatická'];
    public const BODY_TYPES = ['Hatchback', 'Sedan', 'Kombi', 'SUV', 'MPV', 'Kupé', 'Kabriolet', 'Pick-up'];

    /** Textové atribúty, ktoré je možné nastaviť z formulára metódou setFromRequest() */
    protected static ?array $fillable = ['brand', 'model', 'fuel', 'transmission', 'bodyType', 'description'];

    protected ?int $id = null;
    protected ?int $userId = null; // predajca (cudzí kľúč na users), nastavuje kontrolér
    protected ?string $brand = null;
    protected ?string $model = null;
    protected ?int $year = null;
    protected ?int $price = null;
    protected ?int $mileage = null;
    protected ?string $fuel = null;
    protected ?string $transmission = null;
    protected ?int $power = null;
    protected ?int $engine = null;
    protected ?string $bodyType = null;
    protected ?string $description = null;

    // Informačné (auditné) atribúty, nastavuje ich kontrolér, nie formulár
    protected ?int $isValid = 1;
    protected ?string $createdAt = null;
    protected ?string $createdBy = null;
    protected ?string $updatedAt = null;
    protected ?string $updatedBy = null;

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

    /**
     * Predajca auta (vzťah users 1:N cars).
     */
    public function getSeller(): ?User
    {
        return $this->userId === null ? null : User::getOne($this->userId);
    }

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function setBrand(?string $brand): void
    {
        $this->brand = $brand;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(?string $model): void
    {
        $this->model = $model;
    }

    /**
     * Celý názov auta, napr. „Škoda Octavia Combi“.
     */
    public function getName(): string
    {
        return trim($this->brand . ' ' . $this->model);
    }

    public function getYear(): ?int
    {
        return $this->year;
    }

    public function setYear(?int $year): void
    {
        $this->year = $year;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function setPrice(?int $price): void
    {
        $this->price = $price;
    }

    public function getMileage(): ?int
    {
        return $this->mileage;
    }

    public function setMileage(?int $mileage): void
    {
        $this->mileage = $mileage;
    }

    public function getFuel(): ?string
    {
        return $this->fuel;
    }

    public function setFuel(?string $fuel): void
    {
        $this->fuel = $fuel;
    }

    public function getTransmission(): ?string
    {
        return $this->transmission;
    }

    public function setTransmission(?string $transmission): void
    {
        $this->transmission = $transmission;
    }

    public function getPower(): ?int
    {
        return $this->power;
    }

    public function setPower(?int $power): void
    {
        $this->power = $power;
    }

    public function getEngine(): ?int
    {
        return $this->engine;
    }

    public function setEngine(?int $engine): void
    {
        $this->engine = $engine;
    }

    public function getBodyType(): ?string
    {
        return $this->bodyType;
    }

    public function setBodyType(?string $bodyType): void
    {
        $this->bodyType = $bodyType;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    /**
     * Je ponuka platná? V DB je uložené ako 0/1.
     */
    public function isValid(): bool
    {
        return $this->isValid === 1;
    }

    public function setValid(bool $valid): void
    {
        $this->isValid = $valid ? 1 : 0;
    }

    public function getCreatedBy(): ?string
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?string $createdBy): void
    {
        $this->createdBy = $createdBy;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?string $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }

    public function getUpdatedBy(): ?string
    {
        return $this->updatedBy;
    }

    public function setUpdatedBy(?string $updatedBy): void
    {
        $this->updatedBy = $updatedBy;
    }

    public static function getFavouriteCarsByUserId(int $userId): array
    {
        $cars = [];
        foreach (Favourite::getAll('`userId` = ?', [$userId]) as $favourite) {
            $cars[] = Car::getOne($favourite->getCarId());
        }
        return $cars;
    }
}
