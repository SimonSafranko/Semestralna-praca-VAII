<?php

/*Pomáhalo AI*/

/** @var \App\Models\Car $car */
/** @var \App\Models\User $buyer záujemca */
/** @var \App\Models\User $seller predajca */
/** @var \App\Models\Message[] $messages správy v časovom poradí */
/** @var \App\Models\Message $draft rozpísaná správa (zobrazí sa po chybe) */
/** @var string[] $errors */
/** @var bool $canWrite */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

// Druhá strana konverzácie z pohľadu prihláseného používateľa
$other = $user->getId() === $seller->getId() ? $buyer : $seller;
?>
<nav class="breadcrumb" aria-label="Navigačná cesta">
    <ol>
        <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
        <li><a href="<?= $link->url('message.index') ?>">Správy</a></li>
        <li><?= e($car->getName()) ?></li>
    </ol>
</nav>

<div class="conversation">
    <header class="conversation__header">
        <div>
            <h1 class="conversation__title"><?= e($car->getName()) ?></h1>
            <p class="conversation__meta">
                <?= \App\Helpers\Format::number($car->getPrice()) ?> € ·
                predajca <?= e($seller->getName()) ?> · záujemca <?= e($buyer->getName()) ?>
                <?php
                if (!$car->isValid()) { ?>
                    <span class="status-badge">Neplatná ponuka</span>
                    <?php
                } ?>
            </p>
        </div>
        <a class="btn btn--small" href="<?= $link->url('message.index') ?>">← Všetky konverzácie</a>
    </header>

    <ol class="chat" aria-label="Správy"
        data-url="<?= e($link->url('message.conversation', ['carId' => $car->getId(), 'buyerId' => $buyer->getId()])
        ) ?>">
        <?php
        if (count($messages) === 0) { ?>
            <li class="chat__empty">Zatiaľ žiadne správy. Napíšte predajcovi prvú správu.</li>
            <?php
        } ?>
        <?php
        foreach ($messages as $message) { ?>
            <?php
            $isMine = $message->getSenderId() === $user->getId(); ?>
            <li class="chat__item<?= $isMine ? ' chat__item--mine' : '' ?>">
                <div class="chat__bubble">
                    <span class="chat__author"><?= $isMine ? 'Vy' : e($other->getName()) ?></span>
                    <p class="chat__text"><?= nl2br(e($message->getText())) ?></p>
                    <span class="chat__time">
                        <?= e(\App\Helpers\Format::date($message->getCreatedAt())) ?>
                        <?= $message->getUpdatedAt() !== null ? '· upravené' : '' ?>
                    </span>
                </div>
                <?php
                if ($isMine) { ?>
                    <div class="chat__actions">
                        <a href="<?= $link->url('message.edit', ['id' => $message->getId()]) ?>">Upraviť</a>
                        <form method="post" action="<?= $link->url('message.delete') ?>"
                              data-confirm="Naozaj chcete zmazať túto správu?">
                            <input type="hidden" name="id" value="<?= e($message->getId()) ?>">
                            <button type="submit" class="link-button">Zmazať</button>
                        </form>
                    </div>
                    <?php
                } ?>
            </li>
            <?php
        } ?>
    </ol>

    <?php
    if (count($errors) > 0) { ?>
        <div class="alert alert--error" role="alert">
            <?php
            foreach ($errors as $error) { ?>
                <div><?= e($error) ?></div>
                <?php
            } ?>
        </div>
        <?php
    } ?>

    <?php
    if ($canWrite) { ?>
        <form class="chat-form" method="post" action="<?= $link->url('message.save') ?>">
            <input type="hidden" name="carId" value="<?= e($car->getId()) ?>">
            <input type="hidden" name="buyerId" value="<?= e($buyer->getId()) ?>">
            <label for="text" class="visually-hidden">Správa</label>
            <textarea id="text" name="text" rows="3" required maxlength="2000"
                      placeholder="Napíšte správu pre <?= e($other->getName()) ?>…"
            ><?= e($draft->getText()) ?></textarea>
            <button type="submit" class="btn btn--primary">Odoslať</button>
        </form>
        <?php
    } else { ?>
        <p class="empty-state">Do tejto konverzácie momentálne nie je možné písať (ponuka už nie je platná).</p>
        <?php
    } ?>
</div>
