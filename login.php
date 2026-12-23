<?php
require __DIR__ . '/src/bootstrap.php';

if (Auth::user()) {
    redirect('index.php');
}

$login = is_post() ? input('login') : '';
$errors = [];

if (is_post()) {
    $password = input('password');
    if ($login === '') {
        $errors['login'] = 'Введите логин';
    }
    if ($password === '') {
        $errors['password'] = 'Введите пароль';
    }
    if (!$errors) {
        $user = User::findByLogin($login);
        if ($user && password_verify($password, $user['password_hash'])) {
            Auth::login((int) $user['id']);
            redirect($user['role'] === 'admin' ? 'admin.php' : 'applications.php');
        }
        $errors['form'] = 'Неверный логин или пароль';
    }
}

view('login', compact('login', 'errors'));
