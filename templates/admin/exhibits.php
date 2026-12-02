<?php
/** @var list<Museum\Domain\Exhibit> $exhibits */
/** @var string $csrf */
/** @var string|null $flash */
/** @var string|null $adminLogin */
?>
<div class="admin-bar">
    <h1>Управление экспонатами</h1>
    <form method="post" action="/admin/logout" class="inline-form">
        <?= csrf_field($csrf) ?>
        <span class="meta">Вы вошли как <?= e($adminLogin) ?></span>
        <button class="btn" type="submit">Выйти</button>
    </form>
</div>

<?php if ($flash !== null): ?>
    <p class="form-notice" role="status"><?= e($flash) ?></p>
<?php endif; ?>

<p><a class="btn btn--primary" href="/admin/exhibits/new">Добавить экспонат</a></p>

<?php if ($exhibits === []): ?>
    <p>Экспонатов пока нет.</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th scope="col">Название</th>
                <th scope="col">Тип</th>
                <th scope="col">Фото</th>
                <th scope="col">3D-модель</th>
                <th scope="col">Действия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($exhibits as $item): ?>
                <tr>
                    <th scope="row"><a href="/exhibits/<?= (int) $item->id ?>"><?= e($item->title) ?></a></th>
                    <td><?= e(Museum\Presentation\ExhibitTypeLabels::of($item->type)) ?></td>
                    <td><?= count($item->photos) ?></td>
                    <td><?= $item->hasModel() ? e(strtoupper((string) $item->modelFormat)) : 'нет' ?></td>
                    <td class="actions">
                        <a href="/admin/exhibits/<?= (int) $item->id ?>/edit">Изменить</a>
                        <form class="inline-form" method="post" action="/admin/exhibits/<?= (int) $item->id ?>/delete"
                              onsubmit="return confirm('Удалить экспонат вместе с его фотографиями и моделью?');">
                            <?= csrf_field($csrf) ?>
                            <button class="link-button" type="submit">Удалить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
