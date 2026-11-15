<?php

/*Pomáhalo AI*/

/** @var \App\Models\Car $car */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */

$isNew = $car->getId() === null;

?>
<nav class="breadcrumb" aria-label="Navigačná cesta">
    <ol>
        <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
        <li><a href="<?= $link->url('car.index') ?>">Ponuky áut</a></li>
        <li><?= $isNew ? 'Nová ponuka' : 'Úprava ponuky' ?></li>
    </ol>
</nav>

<h1 class="page-title"><?= $isNew ? 'Nová ponuka' : 'Úprava ponuky: ' . e($car->getName()) ?></h1>

<?php if (count($errors) > 0) { ?>
    <div class="alert alert--error" role="alert">
        <strong>Formulár obsahuje chyby:</strong>
        <ul>
            <?php foreach ($errors as $error) { ?>
                <li><?= e($error) ?></li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>

<form class="form" method="post" action="<?= $link->url('car.save') ?>">
    <input type="hidden" name="id" value="<?= e($car->getId()) ?>">

    <div class="form-grid">
        <div class="form-field">
            <label for="brand">Značka *</label>
            <input type="text" id="brand" name="brand" required maxlength="50" pattern=".*\S.*"
                   title="Zadajte značku (nesmie obsahovať len medzery)."
                   value="<?= e($car->getBrand()) ?>" placeholder="napr. Škoda">
        </div>
        <div class="form-field">
            <label for="model">Model *</label>
            <input type="text" id="model" name="model" required maxlength="80" pattern=".*\S.*"
                   title="Zadajte model (nesmie obsahovať len medzery)."
                   value="<?= e($car->getModel()) ?>" placeholder="napr. Octavia Combi 2.0 TDI">
        </div>
        <div class="form-field">
            <label for="year">Rok výroby *</label>
            <input type="number" id="year" name="year" required min="1950" max="<?= (int)date('Y') + 1 ?>"
                   value="<?= e($car->getYear()) ?>">
        </div>
        <div class="form-field">
            <label for="price">Cena (€) *</label>
            <input type="number" id="price" name="price" required min="1" max="10000000"
                   value="<?= e($car->getPrice()) ?>">
        </div>
        <div class="form-field">
            <label for="mileage">Najazdené km *</label>
            <input type="number" id="mileage" name="mileage" required min="0" max="2000000"
                   value="<?= e($car->getMileage()) ?>">
        </div>
        <div class="form-field">
            <label for="power">Výkon (kW) *</label>
            <input type="number" id="power" name="power" required min="1" max="1500"
                   value="<?= e($car->getPower()) ?>">
        </div>
        <div class="form-field">
            <label for="engine">Objem motora (cm³)</label>
            <input type="number" id="engine" name="engine" min="50" max="10000"
                   value="<?= e($car->getEngine()) ?>" placeholder="pri elektromobile nechajte prázdne">
        </div>
        <div class="form-field">
            <label for="fuel">Palivo *</label>
            <select id="fuel" name="fuel" required>
                <option value="">– vyberte –</option>
                <?php foreach (\App\Models\Car::FUELS as $value) { ?>
                    <option<?= $value === $car->getFuel() ? ' selected' : '' ?>><?= e($value) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="form-field">
            <label for="transmission">Prevodovka *</label>
            <select id="transmission" name="transmission" required>
                <option value="">– vyberte –</option>
                <?php foreach (\App\Models\Car::TRANSMISSIONS as $value) { ?>
                    <option<?= $value === $car->getTransmission() ? ' selected' : '' ?>><?= e($value) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="form-field">
            <label for="bodyType">Karoséria *</label>
            <select id="bodyType" name="bodyType" required>
                <option value="">– vyberte –</option>
                <?php foreach (\App\Models\Car::BODY_TYPES as $value) { ?>
                    <option<?= $value === $car->getBodyType() ? ' selected' : '' ?>><?= e($value) ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="form-field form-field--wide">
            <label for="description">Popis</label>
            <textarea id="description" name="description" rows="4"
                      maxlength="2000"><?= e($car->getDescription()) ?></textarea>
        </div>
        <div class="form-field form-field--wide">
            <label class="switch">
                <input type="checkbox" name="isValid" value="1"<?= $car->isValid() ? ' checked' : '' ?>>
                Ponuka je platná
            </label>
        </div>
    </div>

    <?php if (!$isNew) { ?>
        <dl class="record-info">
            <div>
                <dt>Vytvoril</dt>
                <dd><?= e($car->getCreatedBy()) ?>, <?= e(\App\Helpers\Format::date($car->getCreatedAt())) ?></dd>
            </div>
            <div>
                <dt>Naposledy zmenil</dt>
                <dd>
                    <?= $car->getUpdatedAt() === null
                        ? '–'
                        : e($car->getUpdatedBy()) . ', ' . e(\App\Helpers\Format::date($car->getUpdatedAt())) ?>
                </dd>
            </div>
        </dl>
    <?php } ?>

    <div class="form-actions">
        <button type="submit" class="btn btn--primary">Uložiť</button>
        <a class="btn" href="<?= $link->url('car.index') ?>">Späť na zoznam</a>
    </div>
</form>
