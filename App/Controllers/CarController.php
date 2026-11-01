<?php

/*Pomáhalo AI*/

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class CarController
 * Akcie súvisiace s automobilmi (zatiaľ porovnanie automobilov so statickými dátami).
 *
 * @package App\Controllers
 */
class CarController extends BaseController
{
    /**
     * Zoznam automobilov zatiaľ nie je implementovaný, preto presmeruje na porovnanie.
     */
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('car.compare'));
    }

    /**
     * Zobrazí porovnanie vybraných automobilov.
     *
     * Dáta sú zatiaľ statické, neskôr sa budú načítavať z databázy podľa výberu používateľa.
     */
    public function compare(Request $request): Response
    {
        $cars = [
            [
                'name' => 'Škoda Octavia Combi', 'short' => 'Octavia', 'favorite' => false,
                'price' => 18900, 'year' => 2020, 'mileage' => 98000, 'fuel' => 'Diesel',
                'transmission' => 'Automatická (DSG)', 'power' => 110, 'engine' => 1968,
                'body' => 'Kombi', 'seller' => 'Peter K. · Žilina',
            ],
            [
                'name' => 'VW Golf VIII', 'short' => 'Golf', 'favorite' => true,
                'price' => 21500, 'year' => 2022, 'mileage' => 41000, 'fuel' => 'Benzín',
                'transmission' => 'Manuálna', 'power' => 96, 'engine' => 1498,
                'body' => 'Hatchback', 'seller' => 'AutoCentrum s.r.o. · Martin',
            ],
            [
                'name' => 'Hyundai i30 Wagon', 'short' => 'i30', 'favorite' => false,
                'price' => 16700, 'year' => 2019, 'mileage' => 76500, 'fuel' => 'Benzín',
                'transmission' => 'Manuálna', 'power' => 88, 'engine' => 1482,
                'body' => 'Kombi', 'seller' => 'Jana M. · Trnava',
            ],
        ];

        // Porovnávané parametre: kľúč => [popis, jednotka, čo je najlepšia hodnota (min/max/null)]
        $params = [
            'price' => ['Cena', '€', 'min'],
            'year' => ['Rok výroby', '', 'max'],
            'mileage' => ['Najazdené km', 'km', 'min'],
            'fuel' => ['Palivo', '', null],
            'transmission' => ['Prevodovka', '', null],
            'power' => ['Výkon', 'kW', 'max'],
            'engine' => ['Objem motora', 'cm³', null],
            'body' => ['Karoséria', '', null],
            'seller' => ['Predajca', '', null],
        ];

        // Pre každý číselný parameter nájdeme najlepšiu hodnotu
        $best = [];
        foreach ($params as $key => [, , $rule]) {
            if ($rule !== null) {
                $values = array_column($cars, $key);
                $best[$key] = $rule === 'min' ? min($values) : max($values);
            }
        }

        return $this->html([
            'cars' => $cars,
            'params' => $params,
            'best' => $best,
        ]);
    }
}
