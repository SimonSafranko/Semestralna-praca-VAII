<?php

/** @var \App\Models\Car[] $favouriteCars obľúbené autá prihláseného používateľa */
/** @var \Framework\Support\LinkGenerator $link */
?>
<nav class="breadcrumb" aria-label="Navigačná cesta">
    <ol>
        <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
        <li>Obľúbené</li>
    </ol>
</nav>

<div class="page-header">
    <h1 class="page-title">Obľúbené autá <small><?= count($favouriteCars) ?></small></h1>
    <a class="btn" href="<?= $link->url('car.index') ?>">Prezrieť ponuky áut</a>
</div>

<?php if (count($favouriteCars) === 0) { ?>
    <p class="empty-state">
        Zatiaľ nemáte žiadne obľúbené autá. V zozname ponúk ich pridáte tlačidlom ♡.
    </p>
<?php } else { ?>
    <section class="table-wrapper" aria-label="Zoznam obľúbených áut">
        <table class="data-table">
            <thead>
            <tr>
                <th scope="col">Automobil</th>
                <th scope="col">Rok</th>
                <th scope="col">Najazdené</th>
                <th scope="col">Palivo</th>
                <th scope="col">Cena</th>
                <th scope="col">Predajca</th>
                <th scope="col"><span class="visually-hidden">Akcie</span></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($favouriteCars as $car) { ?>
                <tr<?= $car->isValid() ? '' : ' class="is-invalid"' ?>>
                    <th scope="row" class="data-table__title">
                        <?= e($car->getName()) ?>
                        <?php if (!$car->isValid()) { ?>
                            <span class="status-badge">Neplatná</span>
                        <?php } ?>
                        <small><?= e($car->getBodyType()) ?></small>
                    </th>
                    <td data-label="Rok"><?= e($car->getYear()) ?></td>
                    <td data-label="Najazdené"><?= \App\Helpers\Format::number($car->getMileage()) ?>&nbsp;km</td>
                    <td data-label="Palivo"><?= e($car->getFuel()) ?></td>
                    <td data-label="Cena" class="data-table__price">
                        <?= \App\Helpers\Format::number($car->getPrice()) ?>&nbsp;€
                    </td>
                    <td data-label="Predajca"><?= e($car->getSeller()->getName()) ?></td>
                    <td class="data-table__actions">
                        <?php if ($car->isValid()) { ?>
                            <a class="btn btn--small"
                               href="<?= $link->url('message.conversation', ['carId' => $car->getId()]) ?>">
                                ✉ Napísať predajcovi
                            </a>
                        <?php } ?>
                        <form method="post" action="<?= $link->url('favourite.removeFavouriteCar') ?>">
                            <input type="hidden" name="carId" value="<?= $car->getId() ?>">
                            <input type="hidden" name="from" value="favourite">
                            <button type="submit" class="btn btn--small btn--danger">♥ Odobrať</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </section>
<?php } ?>
