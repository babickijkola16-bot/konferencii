<?php
require __DIR__ . '/src/bootstrap.php';

if (Auth::user()) {
    redirect('index.php');
}

$data = [];
foreach (['login', 'password', 'full_name', 'phone', 'email'] as $field) {
    $data[$field] = is_post() ? input($field) : '';
}
$errors = [];

if (is_post()) {
    $errors = Validator::registration($data);
    if (!$errors) {
        try {
            Auth::login(User::create($data));
            flash('Регистрация прошла успешно. Добро пожаловать!');
            redirect('applications.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') {
                throw $ex;
            }
            $errors['login'] = 'Этот логин уже занят';
        }
    }
}

view('register', compact('data', 'errors'));
