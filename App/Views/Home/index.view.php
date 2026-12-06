<?php

/** @var \Framework\Support\LinkGenerator $link */
?>
<h1 class="page-title">Vitajte v CarSellAndCompare</h1>

<section class="placeholder" aria-label="O aplikácii">
    <div class="placeholder__block placeholder__block--wide">
        <h2>Nájdite auto, ktoré vám naozaj sedí</h2>
        <p>CarSellAndCompare je online autobazár, v ktorom nájdete ponuky áut od súkromných predajcov
            aj autopredajní. Vyberte si niekoľko áut a porovnajte ich vedľa seba podľa ceny, roku výroby,
            najazdených kilometrov, výkonu či spotreby – rozdiely a najlepšie hodnoty uvidíte na prvý pohľad.</p>
        <p class="placeholder__cta">
            <a class="btn btn--primary" href="<?= $link->url('car.index') ?>">Prezrieť ponuky áut</a>
            <a class="btn" href="<?= $link->url('car.compare') ?>">Porovnať automobily</a>
        </p>
    </div>
    <div class="placeholder__block">
        <h2>Vyhľadávanie a filtre</h2>
        <p>Hľadajte podľa značky alebo modelu, filtrujte podľa paliva a ceny a zoraďte ponuky podľa ceny,
            roku výroby alebo najazdených kilometrov. Zoznam sa mení okamžite, bez načítania stránky.</p>
    </div>
    <div class="placeholder__block">
        <h2>Priamy kontakt s predajcom</h2>
        <p>Máte otázku k autu? Napíšte predajcovi priamo cez aplikáciu. Celú komunikáciu k danému autu
            máte prehľadne na jednom mieste ako konverzáciu.</p>
    </div>
    <div class="placeholder__block">
        <h2>Predávajte jednoducho</h2>
        <p>Po <a href="<?= $link->url('auth.register') ?>">registrácii</a> môžete pridať vlastnú ponuku
            auta, kedykoľvek ju upraviť, označiť ako neplatnú alebo zmazať.</p>
    </div>
</section>