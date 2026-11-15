<?php

/*Pomáhalo AI*/

namespace App\Helpers;

/**
 * Class Format
 * Pomocné metódy na zobrazenie dátumov a čísel v pohľadoch.
 *
 * @package App\Helpers
 */
class Format
{
    /**
     * Dátum z DB (napr. 2026-10-02 09:15:00) v slovenskom tvare (2. 10. 2026 09:15).
     */
    public static function date(?string $value): string
    {
        if ($value === null) {
            return '';
        }
        return date('j. n. Y H:i', strtotime($value));
    }

    /**
     * Celé číslo s medzerou medzi tisícmi (napr. 18 900).
     */
    public static function number(?int $value): string
    {
        return number_format((int)$value, 0, ',', ' ');
    }
}
