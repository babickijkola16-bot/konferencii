<?php // Начало карточки заявки. Закрывающие теги </div></article> добавляет вызывающий шаблон. ?>
<article class="card app-card h-100">
    <img class="card-img-top" src="assets/img/<?= e($item['image']) ?>" alt="" loading="lazy">
    <div class="card-body">
        <span class="status status-<?= (int) $item['status_id'] ?>"><?= e($item['status']) ?></span>
        <h3 class="mt-2"><?= e($item['room']) ?></h3>
        <dl class="meta">
            <dt>Заявка</dt><dd>№<?= (int) $item['id'] ?></dd>
            <dt>Начало</dt><dd><?= date('d.m.Y H:i', strtotime($item['start_at'])) ?></dd>
            <dt>Оплата</dt><dd><?= e($item['payment']) ?></dd>
        </dl>
