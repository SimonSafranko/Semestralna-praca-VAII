<?php

/*Pomáhalo AI*/

/** @var \App\Models\Message $message */
/** @var string[] $errors */
/** @var bool $canChangeCar dá sa vybrať auto? (nie pri úprave odpovede predajcu) */
/** @var \App\Models\Car|null $car aktuálne auto správy */
/** @var \App\Models\User|null $recipient aktuálny príjemca správy */
/** @var \App\Models\Car[] $cars autá, ku ktorým je možné písať */
/** @var \Framework\Support\LinkGenerator $link */

$title = $message->getId() === null ? 'Nová správa predajcovi' : 'Úprava správy';
?>
<nav class="breadcrumb" aria-label="Navigačná cesta">
    <ol>
        <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
        <li><a href="<?= $link->url('message.index') ?>">Správy</a></li>
        <li><?= $title ?></li>
    </ol>
</nav>

<h1 class="page-title"><?= $title ?></h1>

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

<form class="form form--narrow" method="post" action="<?= $link->url('message.save') ?>">
    <input type="hidden" name="id" value="<?= e($message->getId()) ?>">

    <div class="form-grid form-grid--single">
        <?php if ($canChangeCar) { ?>
            <div class="form-field">
                <label for="carId">Ponuka auta *</label>
                <select id="carId" name="carId" required>
                    <option value="">– vyberte auto –</option>
                    <?php foreach ($cars as $option) { ?>
                        <option value="<?= $option->getId() ?>"
                            <?= $option->getId() === $message->getCarId() ? 'selected' : '' ?>>
                            <?= e($option->getName()) ?> (<?= e($option->getSeller()->getName()) ?>)
                        </option>
                    <?php } ?>
                </select>
            </div>
        <?php } else { ?>
            <dl class="record-info record-info--top">
                <div>
                    <dt>Ponuka auta</dt>
                    <dd><?= e($car->getName()) ?></dd>
                </div>
                <div>
                    <dt>Komu</dt>
                    <dd><?= e($recipient->getName()) ?></dd>
                </div>
            </dl>
        <?php } ?>
        <div class="form-field">
            <label for="text">Text správy *</label>
            <textarea id="text" name="text" rows="6" required maxlength="2000"
                      placeholder="Napr. Je auto ešte k dispozícii?"><?= e($message->getText()) ?></textarea>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn--primary"><?= $message->getId() === null ? 'Odoslať' : 'Uložiť' ?></button>
        <a class="btn" href="<?= $link->url('message.index') ?>">Späť na správy</a>
    </div>
</form>
