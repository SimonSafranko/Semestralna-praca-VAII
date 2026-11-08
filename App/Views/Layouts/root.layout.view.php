<?php

/*Pomáhalo AI*/

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

// Položka menu je aktívna, ak jej odkaz vedie na aktuálnu akciu kontroléra
$isActive = fn(string $destination): bool => $link->url([]) === $link->url($destination);
$navItem = function (string $destination, string $label, ?int $badge = null) use ($link, $isActive): string {
    $current = $isActive($destination) ? ' aria-current="page"' : '';
    $badgeHtml = $badge !== null ? ' <span class="badge">' . e($badge) . '</span>' : '';
    return '<li><a href="' . e($link->url($destination)) . '"' . $current . '>' . e($label) . $badgeHtml . '</a></li>';
};
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= App\Configuration::APP_NAME ?> – online autobazár</title>
    <link rel="icon" href="<?= $link->asset('images/logo.png') ?>" type="image/png">
    <link rel="stylesheet" href="<?= $link->asset('css/styl.css') ?>">
    <script src="<?= $link->asset('js/script.js') ?>" defer></script>
</head>
<body>

<header class="site-header">
    <div class="container site-header__inner">
        <a class="brand" href="<?= $link->url('home.index') ?>">
            <img src="<?= $link->asset('images/logo.png') ?>" alt="Logo <?= App\Configuration::APP_NAME ?>"
                 width="40" height="40">
            <span class="brand__name">CarSell<span>AndCompare</span></span>
        </a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Zobraziť menu">
        <label for="nav-toggle" class="nav-toggle-label" title="Menu"><span></span></label>

        <nav class="main-nav" aria-label="Hlavná navigácia">
            <ul>
                <?= $navItem('home.index', 'Domov') ?>
                <?= $navItem('car.index', 'Ponuky áut') ?>
                <?= $navItem('car.compare', 'Porovnanie', 3) ?>
                <?php if ($user->isLoggedIn()) { ?>
                    <li><a href="#">Obľúbené</a></li>
                    <li><a href="#">Správy <span class="badge">2</span></a></li>
                    <li><a href="#">Moje ponuky</a></li>
                    <?= $navItem('admin.index', 'Administrácia') ?>
                    <li class="nav-mobile-only"><a href="<?= $link->url('auth.logout') ?>">Odhlásiť</a></li>
                <?php } else { ?>
                    <li class="nav-mobile-only"><a href="<?= App\Configuration::LOGIN_URL ?>">Prihlásiť</a></li>
                <?php } ?>
            </ul>
        </nav>

        <div class="user-menu">
            <?php if ($user->isLoggedIn()) { ?>
                <span class="user-menu__avatar" aria-hidden="true">
                    <?= e(mb_strtoupper(mb_substr($user->getName(), 0, 2))) ?>
                </span>
                <span class="user-menu__name"><?= e($user->getName()) ?></span>
                <a class="btn btn--small" href="<?= $link->url('auth.logout') ?>">Odhlásiť</a>
            <?php } else { ?>
                <a class="btn btn--small btn--primary" href="<?= App\Configuration::LOGIN_URL ?>">Prihlásiť</a>
            <?php } ?>
        </div>
    </div>
</header>

<main class="site-main">
    <div class="container">
        <?= $contentHTML ?>
    </div>
</main>

<footer class="site-footer">
    <div class="container site-footer__inner">
        <span>© <?= date('Y') ?> <?= App\Configuration::APP_NAME ?></span>
        <nav aria-label="Odkazy v pätičke">
            <ul>
                <li><a href="#">O projekte</a></li>
                <li><a href="#">Kontakt</a></li>
            </ul>
        </nav>
        <span class="site-footer__author">Šimon Šafranko · VAII</span>
    </div>
</footer>

</body>
</html>
