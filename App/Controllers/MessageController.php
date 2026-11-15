<?php

/*Pomáhalo AI*/

namespace App\Controllers;

use App\Models\Car;
use App\Models\Message;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class MessageController
 * Správy medzi záujemcom a predajcom k ponuke auta (CRUD), zobrazené ako konverzácie.
 *
 * Konverzáciu určuje auto a záujemca. Druhou stranou konverzácie je vždy predajca auta.
 *
 * @package App\Controllers
 */
class MessageController extends BaseController
{
    /**
     * Správy sú len pre prihlásených. Upraviť a zmazať správu môže len jej odosielateľ.
     */
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            $this->app->getSession()->set('returnUrl', $request->server('REQUEST_URI'));
            return false;
        }

        switch ($action) {
            case 'index':
            case 'conversation': // účastníka konverzácie kontroluje akcia
            case 'add':
                return true;
            case 'edit':
            case 'save':
            case 'delete':
                $id = (int)$request->value('id');
                if ($id === 0) {
                    return $action === 'save'; // nová správa
                }
                $message = Message::getOne($id);
                // neexistujúcu správu povolíme, akcia sama vráti chybu 404
                return $message === null || $message->getSenderId() === $this->user->getId();
            default:
                return false;
        }
    }

    /**
     * Zoznam konverzácií prihláseného používateľa, najnovšie hore (Read).
     */
    public function index(Request $request): Response
    {
        $myId = $this->user->getId();
        $messages = Message::getAll('`senderId` = ? OR `recipientId` = ?', [$myId, $myId], '`createdAt` DESC');

        // Správy zoskupíme do konverzácií. Prvá správa konverzácie v zozname je zároveň najnovšia.
        $conversations = [];
        foreach ($messages as $message) {
            $car = Car::getOne($message->getCarId());
            $buyerId = $this->buyerOf($message, $car);
            $key = $car->getId() . '-' . $buyerId;

            if (!isset($conversations[$key])) {
                $otherId = $myId === $car->getUserId() ? $buyerId : $car->getUserId();
                $conversations[$key] = [
                    'car' => $car,
                    'buyerId' => $buyerId,
                    'other' => User::getOne($otherId),
                    'iAmSeller' => $myId === $car->getUserId(),
                    'last' => $message,
                    'count' => 0,
                ];
            }
            $conversations[$key]['count']++;
        }

        return $this->html(['conversations' => $conversations]);
    }

    /**
     * Detail konverzácie: správy k autu medzi záujemcom a predajcom a pole na novú správu.
     * Parametre: carId a buyerId (ak chýba, záujemcom je prihlásený používateľ).
     */
    public function conversation(Request $request): Response
    {
        $car = $this->getCarOr404((int)$request->value('carId'));
        $buyerId = (int)$request->value('buyerId') ?: $this->user->getId();
        $myId = $this->user->getId();

        if ($myId !== $buyerId && $myId !== $car->getUserId()) {
            throw new HttpException(403); // konverzáciu vidia len jej účastníci
        }
        if ($buyerId === $car->getUserId() || User::getOne($buyerId) === null) {
            throw new HttpException(404);
        }

        return $this->showConversation($car, $buyerId, new Message(), []);
    }

    /**
     * Formulár na novú správu s výberom auta (Create).
     */
    public function add(Request $request): Response
    {
        $message = new Message();
        $message->setCarId((int)$request->value('carId') ?: null);
        return $this->showForm($message, []);
    }

    /**
     * Formulár na úpravu vlastnej správy (Update).
     */
    public function edit(Request $request): Response
    {
        return $this->showForm($this->getMessageOr404((int)$request->value('id')), []);
    }

    /**
     * Uloží novú správu (z formulára alebo z konverzácie) alebo upravenú správu.
     * Po uložení presmeruje do konverzácie, do ktorej správa patrí.
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        $message = $id > 0 ? $this->getMessageOr404($id) : new Message();
        $message->setText(trim((string)$request->post('text')));
        $myId = $this->user->getId();
        $errors = [];

        $car = Car::getOne((int)$request->post('carId'));
        if ($id === 0) {
            // Nová správa: príjemcom je druhá strana konverzácie
            $buyerId = (int)$request->post('buyerId') ?: $myId;
            if ($car === null || !$this->canWrite($car, $buyerId)) {
                $errors[] = 'K tejto ponuke nemôžete poslať správu.';
            } else {
                $message->setCarId($car->getId());
                $message->setRecipientId($myId === $car->getUserId() ? $buyerId : $car->getUserId());
                $message->setSenderId($myId);
                $message->setCreatedAt(date('Y-m-d H:i:s'));
            }
        } else {
            // Úprava: správu záujemcu je možné presunúť k inému autu, odpoveď predajcu zostáva pri svojom aute
            $oldCar = Car::getOne($message->getCarId());
            if ($oldCar->getUserId() !== $myId) {
                if ($car === null || !$car->isValid() || $car->getUserId() === $myId) {
                    $errors[] = 'Vyberte platnú ponuku auta zo zoznamu.';
                } else {
                    $message->setCarId($car->getId());
                    $message->setRecipientId($car->getUserId());
                }
            }
            $message->setUpdatedAt(date('Y-m-d H:i:s'));
        }

        if (mb_strlen($message->getText()) < 1 || mb_strlen($message->getText()) > 2000) {
            $errors[] = 'Text správy je povinný a môže mať najviac 2000 znakov.';
        }

        if (count($errors) > 0) {
            // Správa písaná v konverzácii sa vráti do konverzácie, inak sa znova zobrazí formulár
            if ($request->post('buyerId') !== null && $car !== null) {
                return $this->showConversation($car, (int)$request->post('buyerId'), $message, $errors);
            }
            return $this->showForm($message, $errors);
        }

        $message->save();
        return $this->redirect($this->conversationUrl($message));
    }

    /**
     * Zmaže správu (Delete) a vráti používateľa do konverzácie. Mazanie je povolené len metódou POST.
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $message = $this->getMessageOr404((int)$request->post('id'));
        $url = $this->conversationUrl($message);
        $message->delete();

        return $this->redirect($url);
    }

    private function showConversation(Car $car, int $buyerId, Message $draft, array $errors): Response
    {
        $sellerId = $car->getUserId();
        $messages = Message::getAll(
            '`carId` = ? AND ((`senderId` = ? AND `recipientId` = ?) OR (`senderId` = ? AND `recipientId` = ?))',
            [$car->getId(), $buyerId, $sellerId, $sellerId, $buyerId],
            '`createdAt` ASC'
        );

        return $this->html([
            'car' => $car,
            'buyer' => User::getOne($buyerId),
            'seller' => User::getOne($sellerId),
            'messages' => $messages,
            'draft' => $draft,
            'errors' => $errors,
            'canWrite' => $this->canWrite($car, $buyerId),
        ], 'conversation');
    }

    /**
     * Formulár správy. Auto je možné vybrať pri novej správe a pri úprave správy záujemcu.
     */
    private function showForm(Message $message, array $errors): Response
    {
        $car = Car::getOne((int)$message->getCarId());
        $canChangeCar = $message->getId() === null || $car->getUserId() !== $this->user->getId();

        return $this->html([
            'message' => $message,
            'errors' => $errors,
            'canChangeCar' => $canChangeCar,
            'car' => $car,
            'recipient' => User::getOne((int)$message->getRecipientId()),
            'cars' => Car::getAll('`isValid` = 1 AND `userId` <> ?', [$this->user->getId()], '`brand`, `model`'),
        ], 'form');
    }

    /**
     * Písať do konverzácie môže záujemca (k platnej ponuke alebo do už začatej konverzácie)
     * a predajca, ak mu záujemca už napísal.
     */
    private function canWrite(Car $car, int $buyerId): bool
    {
        $myId = $this->user->getId();
        $sellerId = $car->getUserId();
        if ($buyerId === $sellerId) {
            return false;
        }

        $buyerWrote = Message::getCount(
            '`carId` = ? AND `senderId` = ? AND `recipientId` = ?',
            [$car->getId(), $buyerId, $sellerId]
        ) > 0;

        if ($myId === $buyerId) {
            return $car->isValid() || $buyerWrote;
        }
        return $myId === $sellerId && $buyerWrote;
    }

    /**
     * Záujemca je ten z dvojice odosielateľ/príjemca, ktorý nie je predajcom auta.
     */
    private function buyerOf(Message $message, Car $car): int
    {
        if ($message->getSenderId() === $car->getUserId()) {
            return $message->getRecipientId();
        }
        return $message->getSenderId();
    }

    private function conversationUrl(Message $message): string
    {
        $car = Car::getOne($message->getCarId());
        return $this->url('message.conversation', [
            'carId' => $car->getId(),
            'buyerId' => $this->buyerOf($message, $car),
        ]);
    }

    private function getMessageOr404(int $id): Message
    {
        $message = Message::getOne($id);
        if ($message === null) {
            throw new HttpException(404);
        }
        return $message;
    }

    private function getCarOr404(int $id): Car
    {
        $car = Car::getOne($id);
        if ($car === null) {
            throw new HttpException(404);
        }
        return $car;
    }
}
