<?php

/*Pomáhalo AI*/

/** @var \Framework\Support\LinkGenerator $link */
/** @var array $cars */
/** @var array $params */
/** @var array $best */

?>
<nav class="breadcrumb" aria-label="Navigačná cesta">
    <ol>
        <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
        <li><a href="<?= $link->url('car.index') ?>">Ponuky áut</a></li>
        <li>Porovnanie</li>
    </ol>
</nav>

<h1 class="page-title">Porovnanie automobilov <small><?= count($cars) ?> autá</small></h1>

<form class="compare-toolbar" action="#" aria-label="Nastavenia porovnania">
    <label class="switch">
        <input type="checkbox" name="len-rozdiely">
        Zobraziť len rozdiely
    </label>
    <label class="switch">
        <input type="checkbox" name="najlepsie" checked>
        Zvýrazniť najlepšie hodnoty ★
    </label>
    <div class="compare-toolbar__actions">
        <button type="button" class="btn">✕ Vymazať všetko</button>
    </div>
</form>

<section class="compare-wrapper" aria-label="Porovnávacia tabuľka">
    <table class="compare">
        <caption class="visually-hidden">Porovnanie parametrov vybraných automobilov</caption>
        <thead>
        <tr>
            <th scope="col" class="compare__param-col">Automobil</th>
            <?php foreach ($cars as $car) { ?>
                <th scope="col">
                    <article class="car">
                        <div class="car__photo">
                            <img src="<?= $link->asset('images/auto.jpg') ?>" alt="<?= e($car['name']) ?>"
                                 width="320" height="200">
                            <button type="button" class="btn btn--icon car__remove"
                                    title="Odobrať z porovnania">✕</button>
                        </div>
                        <h2 class="car__title"><a href="#"><?= e($car['name']) ?></a></h2>
                        <div class="car__meta">
                            <span class="car__price"><?= \App\Helpers\Format::number($car['price']) ?> €</span>
                            <?php if ($car['favorite']) { ?>
                                <button type="button" class="btn btn--icon car__fav" aria-pressed="true"
                                        title="Odobrať z obľúbených">♥</button>
                            <?php } else { ?>
                                <button type="button" class="btn btn--icon car__fav" aria-pressed="false"
                                        title="Pridať medzi obľúbené">♡</button>
                            <?php } ?>
                        </div>
                    </article>
                </th>
            <?php } ?>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($params as $param) { ?>
            <tr>
                <th scope="row"><?= e($param['label']) ?></th>
                <?php foreach ($cars as $car) { ?>
                    <?php
                    $value = $car[$param['key']];
                    $isBest = isset($best[$param['key']]) && $value === $best[$param['key']];
                    ?>
                    <td data-car="<?= e($car['short']) ?>"<?= $isBest ? ' class="best"' : '' ?>>
                        <?= is_int($value) && $param['unit'] !== '' ? \App\Helpers\Format::number($value) : e($value) ?>
                        <?= e($param['unit']) ?>
                    </td>
                <?php } ?>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</section>
