<?php view('header', ['title' => 'Регистрация']) ?>
<div class="auth-card card">
    <h1>Регистрация</h1>
    <form method="post" novalidate>
        <?= csrf_field() ?>
        <?php
        $fields = [
            'login'     => ['Логин', 'text', 'Латиница и цифры, от 6 символов', 'username', '[A-Za-z0-9]{6,50}'],
            'password'  => ['Пароль', 'password', 'Не менее 8 символов', 'new-password', '.{8,}'],
            'full_name' => ['ФИО', 'text', 'Иванов Иван Иванович', 'name', '[А-Яа-яЁё ]{2,150}'],
            'phone'     => ['Телефон', 'tel', '8(XXX)XXX-XX-XX', 'tel', '8\(\d{3}\)\d{3}-\d{2}-\d{2}'],
            'email'     => ['Электронная почта', 'email', 'name@example.ru', 'email', null],
        ];
        foreach ($fields as $name => [$label, $type, $hint, $auto, $pattern]): ?>
            <div class="mb-3">
                <label class="form-label" for="<?= $name ?>"><?= $label ?></label>
                <input class="form-control<?= invalid($errors, $name) ?>" id="<?= $name ?>" name="<?= $name ?>" type="<?= $type ?>"
                       value="<?= $type === 'password' ? '' : e($data[$name]) ?>" placeholder="<?= $hint ?>"
                       autocomplete="<?= $auto ?>" <?= $pattern ? 'pattern="' . $pattern . '"' : '' ?>
                       <?= $name === 'phone' ? 'data-mask="phone"' : '' ?> required>
                <?= error_text($errors, $name) ?>
            </div>
        <?php endforeach ?>
        <button class="btn btn-primary w-100">Зарегистрироваться</button>
    </form>
    <p class="text-center mt-3 mb-0">Уже зарегистрированы? <a href="login.php">Войти</a></p>
</div>
<?php view('footer') ?>
