<?php
require __DIR__ . '/src/bootstrap.php';

$user = Auth::requireUser();

if (is_post()) {
    $saved = Application::addReview(
        (int) input('application_id'),
        (int) $user['id'],
        (int) input('rating'),
        input('comment')
    );
    flash($saved ? 'Спасибо за отзыв!' : 'Отзыв не сохранён: проверьте оценку и текст.');
    redirect('applications.php');
}

view('applications', ['items' => Application::forUser((int) $user['id']), 'rooms' => Room::all()]);
