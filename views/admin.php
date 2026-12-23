<?php view('header', ['title' => 'Панель администратора']) ?>
<h1>Панель администратора</h1>

<div class="row g-2 mb-3">
    <?php foreach ($statuses as $id => $name): ?>
        <div class="col-4">
            <a class="stat stat-<?= (int) $id ?>" href="admin.php?status=<?= (int) $id ?>">
                <strong><?= (int) ($counts[$id] ?? 0) ?></strong><span><?= e($name) ?></span>
            </a>
        </div>
    <?php endforeach ?>
</div>

<form class="card p-3 mb-3" method="get">
    <div class="row g-2">
        <div class="col-12"><input class="form-control" name="q" value="<?= e($filter['q']) ?>" placeholder="ФИО, логин или помещение" aria-label="Поиск"></div>
        <?php
        $selects = [
            'status' => ['Все статусы', $statuses],
            'type'   => ['Все помещения', $types],
            'sort'   => [null, ['new' => 'Сначала новые', 'old' => 'Сначала старые', 'date' => 'По дате начала']],
        ];
        foreach ($selects as $name => [$empty, $options]): ?>
            <div class="col-6">
                <select class="form-select" name="<?= $name ?>" aria-label="<?= $empty ?? 'Сортировка' ?>" data-autosubmit>
                    <?php if ($empty): ?><option value=""><?= $empty ?></option><?php endif ?>
                    <?php foreach ($options as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $filter[$name] === (string) $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach ?>
                </select>
            </div>
        <?php endforeach ?>
        <div class="col-6 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1">Найти</button>
            <a class="btn btn-outline-secondary" href="admin.php" aria-label="Сбросить фильтры">✕</a>
        </div>
    </div>
</form>

<p class="small-note">Найдено заявок: <?= $result['total'] ?></p>

<div class="row g-3">
    <?php foreach ($result['items'] as $item): ?>
        <div class="col-12">
            <?php view('card', ['item' => $item]) ?>
                <p class="mb-2">
                    <b><?= e($item['full_name']) ?></b><br>
                    <a href="tel:<?= e($item['phone']) ?>"><?= e($item['phone']) ?></a><br>
                    <a href="mailto:<?= e($item['email']) ?>"><?= e($item['email']) ?></a>
                </p>
                <?php if ($item['rating']): ?>
                    <div class="review mb-2"><span class="stars"><?= str_repeat('★', (int) $item['rating']) ?></span> <?= e($item['comment']) ?></div>
                <?php endif ?>
                <form method="post" class="d-flex gap-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="application_id" value="<?= (int) $item['id'] ?>">
                    <select class="form-select" name="new_status" aria-label="Статус">
                        <?php foreach ($statuses as $id => $name): ?>
                            <option value="<?= (int) $id ?>" <?= (int) $item['status_id'] === (int) $id ? 'selected' : '' ?>><?= e($name) ?></option>
                        <?php endforeach ?>
                    </select>
                    <button class="btn btn-primary">Сменить</button>
                </form>
            </div></article>
        </div>
    <?php endforeach ?>
</div>

<?php if ($result['pages'] > 1): ?>
    <nav class="mt-4" aria-label="Страницы">
        <ul class="pagination justify-content-center">
            <?php for ($n = 1; $n <= $result['pages']; $n++): ?>
                <li class="page-item <?= $n === $result['page'] ? 'active' : '' ?>">
                    <a class="page-link" href="?<?= e(http_build_query($filter + ['page' => $n])) ?>"><?= $n ?></a>
                </li>
            <?php endfor ?>
        </ul>
    </nav>
<?php endif ?>
<?php view('footer') ?>
