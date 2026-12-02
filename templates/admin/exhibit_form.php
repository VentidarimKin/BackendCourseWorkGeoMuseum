<?php
/** @var Museum\Domain\Exhibit|null $exhibit */
/** @var array<string, mixed> $values */
/** @var list<string> $errors */
/** @var string $csrf */
/** @var string|null $flash */

$isNew = $exhibit === null;
$action = $isNew ? '/admin/exhibits' : '/admin/exhibits/' . (int) $exhibit->id;
?>
<nav class="breadcrumbs" aria-label="Путь по сайту">
    <a href="/admin/exhibits">Управление экспонатами</a> <span aria-hidden="true">/</span>
    <span><?= $isNew ? 'Новый экспонат' : e($exhibit->title) ?></span>
</nav>
<h1><?= $isNew ? 'Новый экспонат' : 'Изменение экспоната' ?></h1>

<?php if ($flash !== null): ?>
    <p class="form-notice" role="status"><?= e($flash) ?></p>
<?php endif; ?>

<?php if (!$isNew && $exhibit->photos !== []): ?>
    <section class="photo-manage" aria-labelledby="photo-manage-title">
        <h2 id="photo-manage-title">Имеющиеся фотографии</h2>
        <ul class="photo-list">
            <?php foreach ($exhibit->photos as $number => $photo): ?>
                <li>
                    <img src="<?= e(public_url($photo->path)) ?>" alt="Фотография <?= (int) $number + 1 ?>" width="96" height="96">
                    <span class="meta">Фото <?= (int) $number + 1 ?></span>
                    <form method="post" action="/admin/exhibits/<?= (int) $exhibit->id ?>/photos/<?= (int) $photo->id ?>/delete"
                          onsubmit="return confirm('Удалить эту фотографию?');">
                        <?= csrf_field($csrf) ?>
                        <button class="link-button" type="submit">Удалить</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<?php if ($errors !== []): ?>
    <div class="form-error" role="alert">
        <ul>
            <?php foreach ($errors as $message): ?>
                <li><?= e($message) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form class="form" method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
    <?= csrf_field($csrf) ?>

    <div class="form-row">
        <label for="title">Название *</label>
        <input id="title" name="title" type="text" maxlength="200" required value="<?= e((string) $values['title']) ?>">
    </div>
    <div class="form-row">
        <label for="type">Тип *</label>
        <select id="type" name="type">
            <?php foreach (Museum\Domain\ExhibitData::TYPES as $type): ?>
                <option value="<?= e($type) ?>"<?= $values['type'] === $type ? ' selected' : '' ?>><?= e(Museum\Presentation\ExhibitTypeLabels::of($type)) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-row">
        <label for="description">Описание *</label>
        <textarea id="description" name="description" rows="6" required><?= e((string) $values['description']) ?></textarea>
    </div>
    <div class="form-row">
        <label for="age_period">Возраст, период</label>
        <input id="age_period" name="age_period" type="text" maxlength="200" value="<?= e((string) $values['age_period']) ?>">
    </div>
    <div class="form-row">
        <label for="find_place">Где встречается</label>
        <input id="find_place" name="find_place" type="text" maxlength="200" value="<?= e((string) $values['find_place']) ?>">
    </div>
    <div class="form-row">
        <label for="hall">Зал музея</label>
        <input id="hall" name="hall" type="text" maxlength="100" value="<?= e((string) $values['hall']) ?>">
    </div>
    <div class="form-row form-row--check">
        <input id="is_featured" name="is_featured" type="checkbox" value="1"<?= $values['is_featured'] ? ' checked' : '' ?>>
        <label for="is_featured">Показывать на главной странице</label>
    </div>

    <fieldset class="form-files">
        <legend>Фотографии</legend>
        <?php if (!$isNew && $exhibit->photos !== []): ?>
            <p class="meta">Новые фотографии добавляются после имеющихся (текущие показаны выше, там же их можно удалить).</p>
        <?php endif; ?>
        <div class="form-row">
            <label for="photos">Файлы JPG, PNG или WebP, до 5 МБ каждый</label>
            <input id="photos" name="photos[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple>
        </div>
        <div class="form-row">
            <label for="photo_credit">Автор и источник новых фотографий</label>
            <input id="photo_credit" name="photo_credit" type="text" maxlength="300" value="<?= e((string) $values['photo_credit']) ?>">
        </div>
    </fieldset>

    <fieldset class="form-files">
        <legend>3D-модель</legend>
        <?php if (!$isNew && $exhibit->hasModel()): ?>
            <p class="meta">Сейчас загружена модель в формате <?= e(strtoupper((string) $exhibit->modelFormat)) ?>.
                Новый файл заменит её.</p>
        <?php endif; ?>
        <div class="form-row">
            <label for="model">Файл GLB, FBX, OBJ или STL, до 50 МБ</label>
            <input id="model" name="model" type="file" accept=".glb,.fbx,.obj,.stl">
        </div>
        <div class="form-row">
            <label for="model_credit">Автор и лицензия модели</label>
            <input id="model_credit" name="model_credit" type="text" maxlength="300" value="<?= e((string) $values['model_credit']) ?>">
        </div>
    </fieldset>

    <p class="meta">Поля со звёздочкой обязательны.</p>
    <button class="btn btn--primary" type="submit">Сохранить</button>
    <a class="btn" href="/admin/exhibits">Отмена</a>
</form>
