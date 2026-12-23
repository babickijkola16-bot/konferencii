<?php
require __DIR__ . '/src/bootstrap.php';

$user = Auth::requireUser();

$data = [];
foreach (['room_id', 'date', 'time', 'payment_id'] as $field) {
    $data[$field] = is_post() ? input($field) : '';
}
$data['room_id'] = input('room_id'); // помещение можно передать ссылкой из карусели
$errors = [];

if (is_post()) {
    $errors = Validator::application($data);
    if (!$errors) {
        Application::create(
            (int) $user['id'],
            (int) $data['room_id'],
            Validator::dateTime($data['date'], $data['time']),
            (int) $data['payment_id']
        );
        flash('Заявка отправлена администратору на рассмотрение.');
        redirect('applications.php');
    }
}

view('new', ['data' => $data, 'errors' => $errors, 'rooms' => Room::all(), 'payments' => Application::payments()]);
