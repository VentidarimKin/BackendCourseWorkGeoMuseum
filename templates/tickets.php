<?php
/** @var list<Museum\Domain\TicketType> $tickets */
/** @var array<string, mixed> $museum */
$excursions = $museum['excursions'] ?? [];
?>
<h1>Билеты</h1>
<p class="lead">Вход в музей по билетам. Билеты продаются в кассе музея.
    Часы работы и адрес указаны на странице <a href="/visit">«Посетителям»</a>.</p>

<?php if ($tickets === []): ?>
    <p>Информация о билетах пока не добавлена.</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th scope="col">Вид билета</th>
                <th scope="col">Стоимость</th>
                <th scope="col">Кому подходит</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($tickets as $ticket): ?>
                <tr>
                    <th scope="row"><?= e($ticket->name) ?></th>
                    <td class="price"><?= e(price($ticket->price)) ?></td>
                    <td><?= e($ticket->description) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<p class="meta">Льготные билеты продаются при предъявлении подтверждающего документа.</p>

<?php if ($excursions !== []): ?>
    <h2>Экскурсии</h2>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th scope="col">Вид экскурсии</th>
                <th scope="col">Стоимость</th>
                <th scope="col">Условия</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($excursions as $excursion): ?>
                <tr>
                    <th scope="row"><?= e((string) $excursion['title']) ?></th>
                    <td class="price"><?= e((string) $excursion['price']) ?></td>
                    <td><?= e((string) $excursion['note']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<p class="note">Цены и категории вымышлены и приведены для учебного проекта.</p>
