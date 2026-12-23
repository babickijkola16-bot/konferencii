<?php view('header', ['title' => 'Новая заявка']) ?>
<div class="row g-4 justify-content-center">
    <div class="col-12">
        <div class="card p-4">
            <h1>Новая заявка</h1>
            <form method="post" action="new.php" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="room_id">Помещение</label>
                    <select class="form-select<?= invalid($errors, 'room_id') ?>" id="room_id" name="room_id" required>
                        <option value="">Выберите помещение</option>
                        <?php $type = null; foreach ($rooms as $room): ?>
                            <?php if ($type !== $room['type']): ?>
                                <?= $type !== null ? '</optgroup>' : '' ?><optgroup label="<?= e($type = $room['type']) ?>">
                            <?php endif ?>
                            <option value="<?= (int) $room['id'] ?>" data-image="assets/img/<?= e($room['image']) ?>"
                                <?= $data['room_id'] === (string) $room['id'] ? 'selected' : '' ?>>
                                <?= e($room['name']) ?> (до <?= (int) $room['capacity'] ?> мест)
                            </option>
                        <?php endforeach ?>
                        </optgroup>
                    </select>
                    <?= error_text($errors, 'room_id') ?>
                </div>
                <div class="row">
                    <div class="col-7 mb-3">
                        <label class="form-label" for="date">Дата начала</label>
                        <input class="form-control<?= invalid($errors, 'date') ?>" id="date" name="date" value="<?= e($data['date']) ?>"
                               placeholder="ДД.ММ.ГГГГ" inputmode="numeric" data-mask="date" pattern="\d{2}\.\d{2}\.\d{4}" required>
                        <?= error_text($errors, 'date') ?>
                    </div>
                    <div class="col-5 mb-3">
                        <label class="form-label" for="time">Время</label>
                        <select class="form-select<?= invalid($errors, 'time') ?>" id="time" name="time" required>
                            <option value="">—</option>
                            <?php foreach (Application::TIMES as $time): ?>
                                <option <?= $data['time'] === $time ? 'selected' : '' ?>><?= $time ?></option>
                            <?php endforeach ?>
                        </select>
                        <?= error_text($errors, 'time') ?>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="payment_id">Способ оплаты</label>
                    <select class="form-select<?= invalid($errors, 'payment_id') ?>" id="payment_id" name="payment_id" required>
                        <option value="">Выберите способ оплаты</option>
                        <?php foreach ($payments as $id => $name): ?>
                            <option value="<?= (int) $id ?>" <?= $data['payment_id'] === (string) $id ? 'selected' : '' ?>><?= e($name) ?></option>
                        <?php endforeach ?>
                    </select>
                    <?= error_text($errors, 'payment_id') ?>
                </div>
                <button class="btn btn-primary w-100">Отправить</button>
            </form>
        </div>
    </div>
    <div class="col-12">
        <img id="room-preview" class="room-preview" src="assets/img/aud-1.webp" alt="Выбранное помещение">
    </div>
</div>
<?php view('footer') ?>
