<?php view('header', ['title' => 'Вход']) ?>
<div class="auth-card card">
    <h1>Вход</h1>
    <?php if (isset($errors['form'])): ?>
        <div class="alert alert-danger shake" role="alert"><?= e($errors['form']) ?></div>
    <?php endif ?>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label" for="login">Логин</label>
            <input class="form-control<?= invalid($errors, 'login') ?>" id="login" name="login" value="<?= e($login) ?>" autocomplete="username" required>
            <?= error_text($errors, 'login') ?>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Пароль</label>
            <input class="form-control<?= invalid($errors, 'password') ?>" id="password" name="password" type="password" autocomplete="current-password" required>
            <?= error_text($errors, 'password') ?>
        </div>
        <button class="btn btn-primary w-100">Войти</button>
    </form>
    <p class="text-center mt-3 mb-0">Еще не зарегистрированы? <a href="register.php">Регистрация</a></p>
</div>
<?php view('footer') ?>
