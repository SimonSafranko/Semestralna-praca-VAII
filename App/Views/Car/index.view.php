<?php

/*Pomáhalo AI*/

/** @var \App\Models\Car[] $cars */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
/** @var int[] $favouriteIds */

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
    <!-- Filtrovanie a triedenie zabezpečuje JavaScript (trieda CarListFilter), bez neho zostane panel skrytý -->
    <form class="filter-bar" id="car-filter" role="search" aria-label="Filtrovanie ponúk" hidden>
        <div class="filter-bar__field">
            <label for="filter-search">Hľadať</label>
            <input type="search" id="filter-search" name="search" placeholder="Značka alebo model">
        </div>
        <div class="filter-bar__field">
            <label for="filter-fuel">Palivo</label>
            <select id="filter-fuel" name="fuel">
                <option value="">Všetky</option>
                <?php foreach (\App\Models\Car::FUELS as $fuel) { ?>
                    <option><?= e($fuel) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="filter-bar__field">
            <label for="filter-price">Max. cena (€)</label>
            <input type="number" id="filter-price" name="maxPrice" min="0" step="500" placeholder="bez limitu">
        </div>
        <div class="filter-bar__field">
            <label for="filter-sort">Zoradiť</label>
            <select id="filter-sort" name="sort">
                <option value="newest">Najnovšie</option>
                <option value="price-asc">Cena od najnižšej</option>
                <option value="price-desc">Cena od najvyššej</option>
                <option value="year-desc">Rok od najnovšieho</option>
                <option value="mileage-asc">Najmenej najazdené</option>
            </select>
        </div>
        <label class="switch">
            <input type="checkbox" name="onlyValid" checked="checked">
            Len platné
        </label>
        <button type="reset" class="btn btn--small">Zrušiť filtre</button>
    </form>
    <p class="filter-result" id="car-count" aria-live="polite"></p>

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
                <tr<?= $car->isValid() ? '' : ' class="is-invalid"' ?>
                    data-name="<?= e($car->getName()) ?>"
                    data-fuel="<?= e($car->getFuel()) ?>"
                    data-price="<?= e($car->getPrice()) ?>"
                    data-year="<?= e($car->getYear()) ?>"
                    data-mileage="<?= e($car->getMileage()) ?>"
                    data-created="<?= e($car->getCreatedAt()) ?>"
                    data-valid="<?= $car->isValid() ? '1' : '0' ?>">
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
                        $canManage = $user->isLoggedIn()
                            && ($car->getUserId() === $user->getId() || $user->isAdmin());
                        ?>
                        <?php if ($canManage) { ?>
                            <a class="btn btn--small" title="Upraviť"
                               href="<?= $link->url('car.edit', ['id' => $car->getId()]) ?>">✏️</a>
                            <form method="post" action="<?= $link->url('car.delete') ?>"
                                  data-confirm="Naozaj chcete zmazať ponuku <?= e($car->getName()) ?>?">
                                <input type="hidden" name="id" value="<?= e($car->getId()) ?>">
                                <button type="submit" class="btn btn--small btn--danger" title="Zmazať">🗑</button>
                            </form>
                        <?php } elseif ($car->isValid()) { ?>
                            <?php if (in_array($car->getId(), $favouriteIds, true) && $user->isLoggedIn() )   { ?>
                                <form method="post" action="<?= $link->url('favourite.removeFavouriteCar') ?>">
                                    <input type="hidden" name="carId" value="<?= $car->getId() ?>">
                                    <button type="submit" class="btn btn--small" title="Odobrať z obľúbených">♥</button>
                                </form>
                            <?php } elseif ($user->isLoggedIn()) { ?>
                                <form method="post" action="<?= $link->url('favourite.addFavouriteCar') ?>">
                                    <input type="hidden" name="carId" value="<?= $car->getId() ?>">
                                    <button type="submit" class="btn btn--small" title="Pridať do obľúbených">♡</button>
                                </form>
                            <?php } ?>
                            <a class="btn btn--small" title="Napísať predajcovi"
                               href="<?= $link->url('message.conversation', ['carId' => $car->getId()]) ?>">✉</a>
                            <form method="post" action="<?= $link->url('car.addToCompare') ?>">
                                <input type="hidden" name="carId" value="<?= e($car->getId()) ?>">
                                <button type="submit" class="btn btn--small" title="Pridať do porovnania">⚖️</button>
                            </form>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </section>
    <p class="empty-state" id="car-empty" hidden>Filtrom nevyhovuje žiadna ponuka.</p>
<?php } ?>
