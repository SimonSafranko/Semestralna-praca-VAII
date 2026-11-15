<?php

/*Pomáhalo AI*/

/** @var string $login */
/** @var string|null $error */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1 class="page-title">Prihlásenie</h1>

<?php if ($error !== null) { ?>
    <div class="alert alert--error" role="alert"><?= e($error) ?></div>
<?php } ?>

<form class="form form--narrow" method="post" action="<?= $link->url('auth.login') ?>">
    <div class="form-grid form-grid--single">
        <div class="form-field">
            <label for="login">Login</label>
            <input type="text" id="login" name="login" required maxlength="50" autocomplete="username" autofocus
                   value="<?= e($login) ?>">
        </div>
        <div class="form-field">
            <label for="password">Heslo</label>
            <input type="password" id="password" name="password" required maxlength="72"
                   autocomplete="current-password">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn--primary">Prihlásiť</button>
        <a class="btn" href="<?= $link->url('auth.register') ?>">Nemám účet – registrovať</a>
    </div>
</form>
