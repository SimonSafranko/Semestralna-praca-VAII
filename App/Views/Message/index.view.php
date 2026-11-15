<?php

/*Pomáhalo AI*/

/** @var array $conversations konverzácie: auto, záujemca, druhá strana, posledná správa a počet správ */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

?>
<nav class="breadcrumb" aria-label="Navigačná cesta">
    <ol>
        <li><a href="<?= $link->url('home.index') ?>">Domov</a></li>
        <li>Správy</li>
    </ol>
</nav>

<div class="page-header">
    <h1 class="page-title">Správy <small><?= count($conversations) ?> konverzácií</small></h1>
    <a class="btn btn--primary" href="<?= $link->url('message.add') ?>">＋ Nová správa</a>
</div>

<?php if (count($conversations) === 0) { ?>
    <p class="empty-state">
        Zatiaľ žiadne konverzácie. Správu predajcovi pošlete tlačidlom „Napísať predajcovi“ pri ponuke auta.
    </p>
<?php } else { ?>
    <ul class="conversation-list">
        <?php foreach ($conversations as $conversation) { ?>
            <?php $last = $conversation['last']; ?>
            <li>
                <a class="conversation-item" href="<?= $link->url('message.conversation', [
                    'carId' => $conversation['car']->getId(),
                    'buyerId' => $conversation['buyerId'],
                ]) ?>">
                    <span class="conversation-item__head">
                        <strong><?= e($conversation['car']->getName()) ?></strong>
                        <span class="conversation-item__date">
                            <?= \App\Helpers\Format::date($last->getCreatedAt()) ?>
                        </span>
                    </span>
                    <span class="conversation-item__who">
                        <?= $conversation['iAmSeller'] ? 'Záujemca' : 'Predajca' ?>:
                        <?= e($conversation['other']->getName()) ?> · počet správ: <?= $conversation['count'] ?>
                    </span>
                    <span class="conversation-item__last">
                        <?= $last->getSenderId() === $user->getId() ? 'Vy:' : '' ?>
                        <?= e($last->getText()) ?>
                    </span>
                </a>
            </li>
        <?php } ?>
    </ul>
<?php } ?>
