<?php view('header', ['title' => 'Мои заявки']) ?>
<div id="rooms" class="carousel slide carousel-fade mb-4" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-inner">
        <?php foreach ($rooms as $i => $room): ?>
            <div class="carousel-item <?= $i ? '' : 'active' ?>">
                <img src="assets/img/<?= e($room['image']) ?>" alt="<?= e($room['name']) ?>">
                <div class="slide-caption">
                    <h2><?= e($room['name']) ?></h2>
                    <span>до <?= (int) $room['capacity'] ?> мест</span>
                    <a class="btn btn-sm btn-primary ms-2" href="new.php?room_id=<?= (int) $room['id'] ?>">Выбрать</a>
                </div>
            </div>
        <?php endforeach ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#rooms" data-bs-slide="prev" aria-label="Назад"><span class="carousel-control-prev-icon"></span></button>
    <button class="carousel-control-next" type="button" data-bs-target="#rooms" data-bs-slide="next" aria-label="Вперёд"><span class="carousel-control-next-icon"></span></button>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="mb-0">Мои заявки</h1>
    <a class="btn btn-primary" href="new.php">Новая заявка</a>
</div>

<?php if (!$items): ?>
    <div class="card p-4 text-center">У вас пока нет заявок. Выберите помещение и отправьте первую.</div>
<?php endif ?>

<div class="row g-3">
    <?php foreach ($items as $item): ?>
        <div class="col-12">
            <?php view('card', ['item' => $item]) ?>
                <?php if ($item['rating']): ?>
                    <div class="review"><span class="stars"><?= str_repeat('★', (int) $item['rating']) ?></span> <?= e($item['comment']) ?></div>
                <?php elseif ((int) $item['status_id'] === Application::STATUS_DONE): ?>
                    <form method="post" class="mt-2">
                        <?= csrf_field() ?>
                        <input type="hidden" name="application_id" value="<?= (int) $item['id'] ?>">
                        <select class="form-select mb-2" name="rating" aria-label="Оценка" required>
                            <option value="">Ваша оценка</option>
                            <?php for ($n = 5; $n >= 1; $n--): ?>
                                <option value="<?= $n ?>"><?= $n ?> — <?= str_repeat('★', $n) ?></option>
                            <?php endfor ?>
                        </select>
                        <textarea class="form-control mb-2" name="comment" rows="2" maxlength="1000" placeholder="Как прошло мероприятие?" aria-label="Отзыв" required></textarea>
                        <button class="btn btn-outline-primary w-100">Оставить отзыв</button>
                    </form>
                <?php else: ?>
                    <p class="small-note mt-2 mb-0">Отзыв можно оставить после завершения мероприятия.</p>
                <?php endif ?>
            </div></article>
        </div>
    <?php endforeach ?>
</div>
<?php view('footer') ?>
