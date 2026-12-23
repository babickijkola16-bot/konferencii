<?php view('header', ['title' => 'Главная']) ?>
<section class="hero">
    <h1>Помещения для Всероссийских конференций</h1>
    <p>Аудитории, коворкинги и кинозалы. Выберите помещение, дату и способ оплаты — администратор подтвердит заявку.</p>
    <a class="btn btn-primary" href="new.php">Забронировать</a>
    <a class="btn btn-outline-light" href="#rooms">Смотреть помещения</a>
    <div class="hero-stats">
        <div><strong><?= count($rooms) ?></strong>помещений</div>
        <div><strong><?= count(array_unique(array_column($rooms, 'type'))) ?></strong>формата</div>
        <div><strong><?= array_sum(array_column($rooms, 'capacity')) ?></strong>мест в сумме</div>
    </div>
</section>
<section class="p-3 pt-4" id="rooms">
    <h2 class="section-title">Помещения</h2>
    <div class="d-flex flex-wrap gap-2 mb-3">
        <button type="button" class="chip active" data-filter="">Все</button>
        <?php foreach (array_unique(array_column($rooms, 'type')) as $type): ?>
            <button type="button" class="chip" data-filter="<?= e($type) ?>"><?= e($type) ?></button>
        <?php endforeach ?>
    </div>
    <?php foreach ($rooms as $room): ?>
        <article class="card app-card room-card mb-3" data-type="<?= e($room['type']) ?>">
            <span class="room-type"><?= e($room['type']) ?></span>
            <img class="card-img-top" src="assets/img/<?= e($room['image']) ?>" alt="" loading="lazy">
            <div class="card-body">
                <h3><?= e($room['name']) ?></h3>
                <p class="text-secondary">Вместимость: до <?= (int) $room['capacity'] ?> мест</p>
                <a class="btn btn-primary w-100" href="new.php?room_id=<?= (int) $room['id'] ?>">Выбрать</a>
            </div>
        </article>
    <?php endforeach ?>
</section>
<?php view('footer') ?>
