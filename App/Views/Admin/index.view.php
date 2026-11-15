<?php

/*Pomáhalo AI*/

/** @var \Framework\Auth\AppUser $user */
?>
<h1 class="page-title">Administrácia</h1>

<section class="placeholder" aria-label="Administrácia">
    <div class="placeholder__block placeholder__block--wide">
        <h2>Vitajte, <?= e($user->getName()) ?>!</h2>
        <p>Táto časť aplikácie je dostupná len administrátorovi. Neskôr tu bude správa používateľov a ponúk.</p>
    </div>
</section>
