<?php
/** @var string|null $error */
/** @var string $csrf */
?>
<h1>Вход для сотрудников</h1>
<p class="lead">Раздел для управления содержанием сайта.</p>

<?php if ($error !== null): ?>
    <p class="form-error" role="alert"><?= e($error) ?></p>
<?php endif; ?>

<form class="form" method="post" action="/admin/login">
    <?= csrf_field($csrf) ?>
    <div class="form-row">
        <label for="login">Логин</label>
        <input id="login" name="login" type="text" maxlength="50" autocomplete="username" required autofocus>
    </div>
    <div class="form-row">
        <label for="password">Пароль</label>
        <input id="password" name="password" type="password" maxlength="72" autocomplete="current-password" required>
    </div>
    <button class="btn btn--primary" type="submit">Войти</button>
</form>
