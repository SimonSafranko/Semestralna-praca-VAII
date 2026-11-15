<?php

/*Pomáhalo AI*/

/** @var \App\Models\User $newUser */
/** @var string[] $errors */
/** @var \Framework\Support\LinkGenerator $link */
?>
<h1 class="page-title">Registrácia</h1>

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

<form class="form form--narrow" method="post" action="<?= $link->url('auth.register') ?>">
    <div class="form-grid form-grid--single">
        <div class="form-field">
            <label for="login">Login *</label>
            <input type="text" id="login" name="login" required minlength="3" maxlength="50"
                   pattern="[a-zA-Z0-9_]+" title="Len písmená bez diakritiky, číslice a podčiarnik."
                   autocomplete="username" value="<?= e($newUser->getLogin()) ?>">
        </div>
        <div class="form-field">
            <label for="name">Meno a priezvisko / názov predajcu *</label>
            <input type="text" id="name" name="name" required minlength="2" maxlength="100" pattern=".*\S.*"
                   autocomplete="name" value="<?= e($newUser->getName()) ?>">
        </div>
        <div class="form-field">
            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email" required maxlength="100"
                   autocomplete="email" value="<?= e($newUser->getEmail()) ?>">
        </div>
        <div class="form-field">
            <label for="password">Heslo * (aspoň 8 znakov)</label>
            <input type="password" id="password" name="password" required minlength="8" maxlength="72"
                   autocomplete="new-password">
        </div>
        <div class="form-field">
            <label for="password2">Heslo znova *</label>
            <input type="password" id="password2" name="password2" required minlength="8" maxlength="72"
                   autocomplete="new-password">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn--primary">Registrovať</button>
        <a class="btn" href="<?= $link->url('auth.login') ?>">Už mám účet – prihlásiť</a>
    </div>
</form>
