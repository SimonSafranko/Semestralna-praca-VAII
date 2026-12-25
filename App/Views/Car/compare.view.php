<?php

/*Pomáhalo AI*/

/** @var \Framework\Support\LinkGenerator $link */
/** @var array $cars */
/** @var array $params */
/** @var array $best */
/** @var \Framework\Auth\AppUser $user */
?>
<nav class="breadcrumb" aria-label="Navigačná cesta">
    <ol>
        <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
        <li><a href="<?= $link->url('car.index') ?>">Ponuky áut</a></li>
        <li>Porovnanie</li>
    </ol>
</nav>

<h1 class="page-title">Porovnanie automobilov <small><?= count($cars) ?> autá</small></h1>

<div class="compare-toolbar" aria-label="Nastavenia porovnania">
    <label class="switch">
        <input type="checkbox" name="len-rozdiely">
        Zobraziť len rozdiely
    </label>
    <label class="switch">
        <input type="checkbox" name="najlepsie" checked>
        Zvýrazniť najlepšie hodnoty ★
    </label>
    <div class="compare-toolbar__actions">
        <form method="post" action="<?= $link->url('car.clearCompare') ?>">
            <button type="submit" class="btn">✕ Vymazať všetko</button>
        </form>
    </div>
</div>

<section class="compare-wrapper" aria-label="Porovnávacia tabuľka">
    <table class="compare">
        <caption class="visually-hidden">Porovnanie parametrov vybraných automobilov</caption>
        <thead>
        <tr>
            <th scope="col" class="compare__param-col">Automobil</th>
            <?php
            foreach ($cars as $car) { ?>
                <th scope="col">
                    <article class="car">
                        <div class="car__photo">
                            <img src="<?= $link->asset('images/auto.jpg') ?>" alt="<?= e($car['name']) ?>"
                                 width="320" height="200">
                            <form method="post" action="<?= $link->url('car.removeFromCompare') ?>">
                                <input type="hidden" name="carId" value="<?= e($car['id']) ?>">
                                <button type="submit" class="btn btn--icon car__remove"
                                        title="Odobrať z porovnania">✕
                                </button>
                            </form>
                        </div>
                        <h2 class="car__title"><a href="#"><?= e($car['name']) ?></a></h2>
                        <div class="car__meta">
                            <span class="car__price"><?= \App\Helpers\Format::number($car['price']) ?> €</span>
                            <?php
                            if ($user->isLoggedIn() && $car['favorite']) { ?>
                                <form method="post" action="<?= $link->url('favourite.removeFavouriteCar') ?>">
                                    <input type="hidden" name="carId" value="<?= e($car['id']) ?>">
                                    <input type="hidden" name="from" value="compare">
                                    <button type="submit" class="btn btn--icon car__fav" title="Odobrať z obľúbených">
                                        ♥
                                    </button>
                                </form>
                                <?php
                            } elseif ($user->isLoggedIn()) { ?>
                                <form method="post" action="<?= $link->url('favourite.addFavouriteCar') ?>">
                                    <input type="hidden" name="carId" value="<?= e($car['id']) ?>">
                                    <input type="hidden" name="from" value="compare">
                                    <button type="submit" class="btn btn--icon car__fav" title="Pridať do obľúbených">
                                        ♡
                                    </button>
                                </form>
                                <?php
                            } ?>
                        </div>
                    </article>
                </th>
                <?php
            } ?>
        </tr>
        </thead>
        <tbody>
        <?php
        foreach ($params as $param) { ?>
            <tr>
                <th scope="row"><?= e($param['label']) ?></th>
                <?php
                foreach ($cars as $car) { ?>
                    <?php
                    $value = $car[$param['key']];
                    $isBest = isset($best[$param['key']]) && $value === $best[$param['key']];
                    ?>
                    <td data-car="<?= e($car['short']) ?>"<?= $isBest ? ' class="best"' : '' ?>>
                        <?= is_int($value) && $param['unit'] !== '' ? \App\Helpers\Format::number($value) : e($value) ?>
                        <?= e($param['unit']) ?>
                    </td>
                    <?php
                } ?>
            </tr>
            <?php
        } ?>
        </tbody>
    </table>
</section>
