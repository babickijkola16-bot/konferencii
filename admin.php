<?php
require __DIR__ . '/src/bootstrap.php';

Auth::requireAdmin();

$filter = [
    'q'      => input('q'),
    'status' => input('status'),
    'type'   => input('type'),
    'sort'   => input('sort', 'new'),
];

if (is_post()) {
    Application::setStatus((int) input('application_id'), (int) input('new_status'));
    flash('Статус заявки №' . (int) input('application_id') . ' изменён.');
    redirect('admin.php?' . http_build_query($_GET)); // сохраняем фильтры
}

view('admin', [
    'filter'   => $filter,
    'result'   => Application::search($filter, (int) input('page', '1')),
    'statuses' => Application::statuses(),
    'counts'   => Application::countByStatus(),
    'types'    => Database::query('SELECT id, name FROM room_types ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR),
]);
