<?php

namespace App\Controllers;

use App\Models\Car;
use App\Models\Favourite;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class FavouriteController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    public function index(Request $request): Response
    {
        return $this->html(['favouriteCars' => Car::getFavouriteCarsByUserId($this->user->getId())]);
    }

    public function addFavouriteCar(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $carId = (int)$request->post('carId');
        if (Car::getOne($carId) === null) {
            throw new HttpException(404);
        }

        $userId = $this->user->getId();
        if (Favourite::getCount('`userId` = ? AND `carId` = ?', [$userId, $carId]) === 0) {
            $favourite = new Favourite();
            $favourite->setUserId($userId);
            $favourite->setCarId($carId);
            $favourite->setCreatedAt(date('Y-m-d H:i:s'));
            $favourite->save();
        }

        if ($request->post('from') === 'compare') {
            return $this->redirect($this->url('car.compare'));
        }

        return $this->redirect($this->url('car.index'));
    }

    public function removeFavouriteCar(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $carId = (int)$request->post('carId');
        $userId = $this->user->getId();

        $favourite = Favourite::getAll('`userId` = ? AND `carId` = ?', [$userId, $carId])[0] ?? null;
        if ($favourite !== null) {
            $favourite->delete();
        }

        // Vrátime používateľa tam, odkiaľ klikol: na stránku obľúbených, na zoznam áut alebo do porovnávača
        if ($request->post('from') === 'favourite') {
            return $this->redirect($this->url('favourite.index'));
        }
        if ($request->post('from') === 'compare') {
            return $this->redirect($this->url('car.compare'));
        }

        return $this->redirect($this->url('car.index'));
    }
}