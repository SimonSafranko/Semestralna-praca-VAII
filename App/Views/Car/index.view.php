<?php

/*Pomáhalo AI*/

/** @var \App\Models\Car[] $cars */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

?>
<nav class="breadcrumb" aria-label="Navigačná cesta">
    <ol>
        <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
        <li>Ponuky áut</li>
    </ol>
</nav>

<div class="page-header">
    <h1 class="page-title">Ponuky áut <small><?= count($cars) ?> ponúk</small></h1>
    <a class="btn btn--primary" href="<?= $link->url('car.add') ?>">＋ Pridať ponuku</a>
</div>

<?php if (count($cars) === 0) { ?>
    <p class="empty-state">Zatiaľ tu nie sú žiadne ponuky. Pridajte prvú.</p>
<?php } else { ?>
    <section class="table-wrapper" aria-label="Zoznam ponúk">
        <table class="data-table">
            <thead>
            <tr>
                <th scope="col">Automobil</th>
                <th scope="col">Rok</th>
                <th scope="col">Najazdené</th>
                <th scope="col">Palivo</th>
                <th scope="col">Prevodovka</th>
                <th scope="col">Výkon</th>
                <th scope="col">Cena</th>
                <th scope="col">Predajca</th>
                <th scope="col"><span class="visually-hidden">Akcie</span></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($cars as $car) { ?>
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
                    <td data-label="Prevodovka"><?= e($car->getTransmission()) ?></td>
                    <td data-label="Výkon"><?= e($car->getPower()) ?>&nbsp;kW</td>
                    <td data-label="Cena" class="data-table__price">
                        <?= \App\Helpers\Format::number($car->getPrice()) ?>&nbsp;€
                    </td>
                    <td data-label="Predajca"><?= e($car->getSeller()->getName()) ?></td>
                    <td class="data-table__actions">
                        <?php
                        // Upraviť a zmazať môže predajca ponuky alebo administrátor
                        $canManage = $user->isLoggedIn()
                            && ($car->getUserId() === $user->getId() || $user->isAdmin());
                        ?>
                        <?php if ($canManage) { ?>
                            <a class="btn btn--small" href="<?= $link->url('car.edit', ['id' => $car->getId()]) ?>">
                                Upraviť
                            </a>
                            <form method="post" action="<?= $link->url('car.delete') ?>"
                                  data-confirm="Naozaj chcete zmazať ponuku <?= e($car->getName()) ?>?">
                                <input type="hidden" name="id" value="<?= e($car->getId()) ?>">
                                <button type="submit" class="btn btn--small btn--danger">Zmazať</button>
                            </form>
                        <?php } elseif ($car->isValid()) { ?>
                            <a class="btn btn--small"
                               href="<?= $link->url('message.conversation', ['carId' => $car->getId()]) ?>">
                                ✉ Napísať predajcovi
                            </a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </section>
<?php } ?>
