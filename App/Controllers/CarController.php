<?php

/*Pomáhalo AI*/

namespace App\Controllers;

use App\Models\Car;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class CarController
 * Správa ponúk automobilov (CRUD) a porovnanie automobilov.
 *
 * @package App\Controllers
 */
class CarController extends BaseController
{
    /**
     * Zoznam všetkých ponúk automobilov (Read), najnovšie ako prvé.
     */
    public function index(Request $request): Response
    {
        return $this->html([
            'cars' => Car::getAll(orderBy: '`createdAt` DESC, `id` DESC'),
        ]);
    }

    /**
     * Formulár na pridanie novej ponuky (Create).
     */
    public function add(Request $request): Response
    {
        return $this->html(['car' => new Car(), 'errors' => []], 'form');
    }

    /**
     * Formulár na úpravu existujúcej ponuky (Update).
     */
    public function edit(Request $request): Response
    {
        $car = $this->getCarOr404((int)$request->value('id'));
        return $this->html(['car' => $car, 'errors' => []], 'form');
    }

    /**
     * Uloží novú alebo upravenú ponuku. Po úspešnom uložení presmeruje na zoznam (Post/Redirect/Get).
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        // Nová ponuka, alebo úprava existujúcej? Rozhoduje skryté pole id.
        $id = (int)$request->post('id');
        $car = $id > 0 ? $this->getCarOr404($id) : new Car();

        $errors = $this->fillAndValidate($car, $request);
        if (count($errors) > 0) {
            // Znova zobrazíme formulár s chybami a s údajmi, ktoré používateľ zadal
            return $this->html(['car' => $car, 'errors' => $errors], 'form');
        }

        // Informačné údaje: kto a kedy záznam vytvoril, resp. naposledy zmenil
        $now = date('Y-m-d H:i:s');
        $userName = $this->user->isLoggedIn() ? $this->user->getName() : 'anonym';
        if ($car->getId() === null) {
            $car->setCreatedAt($now);
            $car->setCreatedBy($userName);
        } else {
            $car->setUpdatedAt($now);
            $car->setUpdatedBy($userName);
        }
        $car->save();

        return $this->redirect($this->url('car.index'));
    }

    /**
     * Zmaže ponuku (Delete). Mazanie mení dáta, preto je povolené len metódou POST.
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $car = $this->getCarOr404((int)$request->post('id'));
        $car->delete();

        return $this->redirect($this->url('car.index'));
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

    /**
     * Načíta ponuku podľa id, alebo skončí chybou 404, ak neexistuje.
     */
    private function getCarOr404(int $id): Car
    {
        $car = Car::getOne($id);
        if ($car === null) {
            throw new HttpException(404);
        }
        return $car;
    }

    /**
     * Naplní model údajmi z formulára a skontroluje ich. Vráti zoznam chybových hlásení (prázdny = všetko v poriadku).
     *
     * @return string[]
     */
    private function fillAndValidate(Car $car, Request $request): array
    {
        $errors = [];

        // Textové polia (povolené v Car::$fillable), odstránime medzery na okrajoch
        $car->setFromRequest($request);
        $car->setBrand(trim((string)$car->getBrand()));
        $car->setModel(trim((string)$car->getModel()));
        $description = trim((string)$car->getDescription());
        $car->setDescription($description === '' ? null : $description);

        // Nezaškrtnuté zaškrtávacie pole prehliadač vôbec neodošle
        $car->setValid($request->post('isValid') !== null);

        if ($car->getBrand() === '' || mb_strlen($car->getBrand()) > 50) {
            $errors[] = 'Značka je povinná a môže mať najviac 50 znakov.';
        }
        if ($car->getModel() === '' || mb_strlen($car->getModel()) > 80) {
            $errors[] = 'Model je povinný a môže mať najviac 80 znakov.';
        }
        if (!in_array($car->getFuel(), Car::FUELS, true)) {
            $errors[] = 'Vyberte palivo zo zoznamu.';
        }
        if (!in_array($car->getTransmission(), Car::TRANSMISSIONS, true)) {
            $errors[] = 'Vyberte prevodovku zo zoznamu.';
        }
        if (!in_array($car->getBodyType(), Car::BODY_TYPES, true)) {
            $errors[] = 'Vyberte typ karosérie zo zoznamu.';
        }
        if ($car->getDescription() !== null && mb_strlen($car->getDescription()) > 2000) {
            $errors[] = 'Popis môže mať najviac 2000 znakov.';
        }

        // Číselné polia kontrolujeme pred nastavením do modelu (atribúty sú typu ?int)
        $maxYear = (int)date('Y') + 1;
        $car->setYear($this->readInt($request, 'year', 'Rok výroby', 1950, $maxYear, $errors));
        $car->setPrice($this->readInt($request, 'price', 'Cena', 1, 10000000, $errors));
        $car->setMileage($this->readInt($request, 'mileage', 'Najazdené km', 0, 2000000, $errors));
        $car->setPower($this->readInt($request, 'power', 'Výkon', 1, 1500, $errors));
        $car->setEngine($this->readInt($request, 'engine', 'Objem motora', 50, 10000, $errors, false));

        return $errors;
    }

    /**
     * Prečíta celé číslo z formulára a overí jeho rozsah. Pri chybe pridá hlásenie do $errors a vráti null.
     */
    private function readInt(
        Request $request,
        string $key,
        string $label,
        int $min,
        int $max,
        array &$errors,
        bool $required = true
    ): ?int {
        $raw = trim((string)$request->post($key));
        if ($raw === '') {
            if ($required) {
                $errors[] = "Pole „{$label}“ je povinné.";
            }
            return null;
        }

        $value = filter_var($raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
        if ($value === false) {
            $errors[] = "Pole „{$label}“ musí byť celé číslo od {$min} do {$max}.";
            return null;
        }
        return $value;
    }
}
