<?php /** @var array<string, mixed> $museum */ ?>
<h1>Посетителям</h1>

<h2>Часы работы</h2>
<table class="hours">
    <tbody>
    <?php foreach ($museum['hours'] as [$days, $time]): ?>
        <tr>
            <th scope="row"><?= e($days) ?></th>
            <td><?= e($time) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php if (!empty($museum['hours_note'])): ?>
    <p class="meta"><?= e($museum['hours_note']) ?></p>
<?php endif; ?>

<h2>Адрес и контакты</h2>
<dl class="facts">
    <dt>Адрес</dt>
    <dd><?= e($museum['address']) ?></dd>
    <dt>Телефон</dt>
    <dd><?= e($museum['phone']) ?></dd>
    <dt>Электронная почта</dt>
    <dd><a href="mailto:<?= e($museum['email']) ?>"><?= e($museum['email']) ?></a></dd>
</dl>

<h2>Как добраться</h2>
<ul>
    <?php foreach ($museum['directions'] as $line): ?>
        <li><?= e($line) ?></li>
    <?php endforeach; ?>
</ul>

<p class="note">Адрес и контактные данные вымышлены и приведены для учебного проекта.</p>
