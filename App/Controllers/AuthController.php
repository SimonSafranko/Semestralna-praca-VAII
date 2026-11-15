<?php

/*Pomáhalo AI*/

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AuthController
 * Prihlásenie, registrácia a odhlásenie používateľa.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    /**
     * Prihlasovací formulár a jeho spracovanie.
     */
    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $login = trim((string)$request->post('login'));
        $error = null;
        if ($request->isPost()) {
            if ($this->app->getAuthenticator()->login($login, (string)$request->post('password'))) {
                return $this->redirectBack();
            }
            $error = 'Nesprávny login alebo heslo.';
        }

        return $this->html(['login' => $login, 'error' => $error]);
    }

    /**
     * Registrácia nového používateľa. Po úspešnej registrácii je používateľ rovno prihlásený.
     */
    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $newUser = new User();
        $errors = [];
        if ($request->isPost()) {
            $password = (string)$request->post('password');
            $newUser->setLogin(trim((string)$request->post('login')));
            $newUser->setName(trim((string)$request->post('name')));
            $newUser->setEmail(trim((string)$request->post('email')));

            $errors = $this->validateRegistration($newUser, $password, (string)$request->post('password2'));
            if (count($errors) === 0) {
                $newUser->setPassword(password_hash($password, PASSWORD_DEFAULT));
                $newUser->setRole(User::ROLE_USER);
                $newUser->setCreatedAt(date('Y-m-d H:i:s'));
                $newUser->save();

                $this->app->getAuthenticator()->login($newUser->getLogin(), $password);
                return $this->redirectBack();
            }
        }

        return $this->html(['newUser' => $newUser, 'errors' => $errors]);
    }

    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }

    /**
     * Po prihlásení vráti používateľa na stránku, ktorú chcel otvoriť (uložená v session), inak na úvodnú stránku.
     */
    private function redirectBack(): Response
    {
        $session = $this->app->getSession();
        $returnUrl = $session->get('returnUrl');
        $session->remove('returnUrl');

        // Povolíme len adresu v rámci aplikácie (ochrana pred presmerovaním na cudziu stránku)
        if (is_string($returnUrl) && str_starts_with($returnUrl, '/') && !str_starts_with($returnUrl, '//')) {
            return $this->redirect($returnUrl);
        }
        return $this->redirect($this->url('home.index'));
    }

    /**
     * @return string[] chybové hlásenia
     */
    private function validateRegistration(User $newUser, string $password, string $password2): array
    {
        $errors = [];

        if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $newUser->getLogin())) {
            $errors[] = 'Login musí mať 3 až 50 znakov a môže obsahovať len písmená bez diakritiky, '
                . 'číslice a podčiarnik.';
        } elseif (User::getCount('`login` = ?', [$newUser->getLogin()]) > 0) {
            $errors[] = 'Používateľ s týmto loginom už existuje.';
        }

        $nameLength = mb_strlen($newUser->getName());
        if ($nameLength < 2 || $nameLength > 100) {
            $errors[] = 'Meno musí mať 2 až 100 znakov.';
        }

        $email = $newUser->getEmail();
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 100) {
            $errors[] = 'Zadajte platný e-mail (najviac 100 znakov).';
        } elseif (User::getCount('`email` = ?', [$newUser->getEmail()]) > 0) {
            $errors[] = 'Používateľ s týmto e-mailom už existuje.';
        }

        // bcrypt berie do úvahy najviac 72 bajtov hesla
        if (mb_strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = 'Heslo musí mať 8 až 72 znakov.';
        } elseif ($password !== $password2) {
            $errors[] = 'Heslá sa nezhodujú.';
        }

        return $errors;
    }
}
