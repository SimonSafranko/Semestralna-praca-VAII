<?php

/*Pomáhalo AI*/

/** @var \Framework\Support\LinkGenerator $link */
/** @var array $cars */
/** @var array $params */
/** @var array $best */

// Číselné hodnoty s jednotkou formátujeme s oddeľovačom tisícov (rok výroby nie)
$format = function (mixed $value, string $unit): string {
    if (is_int($value) && $unit !== '') {
        $value = number_format($value, 0, ',', "\u{00A0}");
    }
    return $unit !== '' ? $value . "\u{00A0}" . $unit : (string)$value;
};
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
                            <span class="car__price"><?= e($format($car['price'], '€')) ?></span>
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
        <?php foreach ($params as $key => [$label, $unit]) { ?>
            <tr>
                <th scope="row"><?= e($label) ?></th>
                <?php foreach ($cars as $car) { ?>
                    <?php $isBest = isset($best[$key]) && $car[$key] === $best[$key]; ?>
                    <td data-car="<?= e($car['short']) ?>"<?= $isBest ? ' class="best"' : '' ?>>
                        <?= e($format($car[$key], $unit)) ?>
                    </td>
                <?php } ?>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</section>
