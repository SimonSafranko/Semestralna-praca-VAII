<?php

/*Pomáhalo AI*/

namespace App\Controllers;

use App\Models\Car;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Favourite;

/**
 * Class CarController
 * Správa ponúk automobilov (CRUD) a porovnanie automobilov.
 *
 * @package App\Controllers
 */
class CarController extends BaseController
{
    /**
     * Zoznam a porovnanie vidí každý. Pridávať môže prihlásený používateľ,
     * upravovať a mazať len predajca danej ponuky alebo administrátor.
     */
    public function authorize(Request $request, string $action): bool
    {
        if ($action === 'index' || $action === 'compare') {
            return true;
        }
        if (!$this->user->isLoggedIn()) {
            $this->app->getSession()->set('returnUrl', $request->server('REQUEST_URI'));
            return false;
        }

        switch ($action) {
            case 'add':
                return true;
            case 'edit':
            case 'save':
            case 'delete':
                $id = (int)$request->value('id');
                if ($id === 0) {
                    return $action === 'save'; // nová ponuka
                }
                $car = Car::getOne($id);
                // neexistujúcu ponuku povolíme, akcia sama vráti chybu 404
                return $car === null || $this->canManage($car);
            default:
                return false;
        }
    }

    /**
     * Zoznam všetkých ponúk automobilov (Read), najnovšie ako prvé.
     */
    public function index(Request $request): Response
    {
        $favouriteIds = [];
        if ($this->user->isLoggedIn()) {
            foreach (Favourite::getAll('`userId` = ?', [$this->user->getId()]) as $favourite) {
                $favouriteIds[] = $favourite->getCarId();
            }
        }

        return $this->html([
            'cars' => Car::getAll(null, [], '`createdAt` DESC'),
            'favouriteIds' => $favouriteIds,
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
        $userName = $this->user->getName();
        if ($car->getId() === null) {
            $car->setUserId($this->user->getId()); // predajcom je prihlásený používateľ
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

        // Porovnávané parametre. 'best' určuje, či je lepšia najnižšia (min) alebo najvyššia (max) hodnota.
        $params = [
            ['key' => 'price', 'label' => 'Cena', 'unit' => '€', 'best' => 'min'],
            ['key' => 'year', 'label' => 'Rok výroby', 'unit' => '', 'best' => 'max'],
            ['key' => 'mileage', 'label' => 'Najazdené km', 'unit' => 'km', 'best' => 'min'],
            ['key' => 'fuel', 'label' => 'Palivo', 'unit' => '', 'best' => null],
            ['key' => 'transmission', 'label' => 'Prevodovka', 'unit' => '', 'best' => null],
            ['key' => 'power', 'label' => 'Výkon', 'unit' => 'kW', 'best' => 'max'],
            ['key' => 'engine', 'label' => 'Objem motora', 'unit' => 'cm³', 'best' => null],
            ['key' => 'body', 'label' => 'Karoséria', 'unit' => '', 'best' => null],
            ['key' => 'seller', 'label' => 'Predajca', 'unit' => '', 'best' => null],
        ];

        // Pre každý číselný parameter nájdeme najlepšiu hodnotu spomedzi áut
        $best = [];
        foreach ($params as $param) {
            if ($param['best'] === null) {
                continue;
            }
            $values = [];
            foreach ($cars as $car) {
                $values[] = $car[$param['key']];
            }
            $best[$param['key']] = $param['best'] === 'min' ? min($values) : max($values);
        }

        return $this->html([
            'cars' => $cars,
            'params' => $params,
            'best' => $best,
        ]);
    }

    /**
     * Môže prihlásený používateľ upravovať a mazať danú ponuku? (predajca alebo administrátor)
     */
    private function canManage(Car $car): bool
    {
        return $car->getUserId() === $this->user->getId() || $this->user->isAdmin();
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

        // Číselné polia: toInt() vráti null, ak hodnota nie je celé číslo
        $car->setYear($this->toInt($request->post('year')));
        $car->setPrice($this->toInt($request->post('price')));
        $car->setMileage($this->toInt($request->post('mileage')));
        $car->setPower($this->toInt($request->post('power')));
        $car->setEngine($this->toInt($request->post('engine')));

        $maxYear = (int)date('Y') + 1;
        if ($car->getYear() === null || $car->getYear() < 1950 || $car->getYear() > $maxYear) {
            $errors[] = "Rok výroby musí byť celé číslo od 1950 do $maxYear.";
        }
        if ($car->getPrice() === null || $car->getPrice() < 1 || $car->getPrice() > 10000000) {
            $errors[] = 'Cena musí byť celé číslo od 1 do 10 000 000.';
        }
        if ($car->getMileage() === null || $car->getMileage() < 0 || $car->getMileage() > 2000000) {
            $errors[] = 'Najazdené km musia byť celé číslo od 0 do 2 000 000.';
        }
        if ($car->getPower() === null || $car->getPower() < 1 || $car->getPower() > 1500) {
            $errors[] = 'Výkon musí byť celé číslo od 1 do 1500.';
        }
        // Objem motora je nepovinný (elektromobil), ak je vyplnený, musí byť v rozsahu
        $engineFilled = trim((string)$request->post('engine')) !== '';
        if ($engineFilled && ($car->getEngine() === null || $car->getEngine() < 50 || $car->getEngine() > 10000)) {
            $errors[] = 'Objem motora musí byť celé číslo od 50 do 10 000.';
        }

        return $errors;
    }

    /**
     * Prevedie hodnotu z formulára na celé číslo. Ak to nie je celé číslo (alebo je prázdna), vráti null.
     */
    private function toInt(mixed $value): ?int
    {
        $number = filter_var(trim((string)$value), FILTER_VALIDATE_INT);
        return $number === false ? null : $number;
    }
}
