<?php require __DIR__ . '/../app/init.php';
// №67: список заявок. №68, участник C: фильтр по статусу.
$statusOptions = [
    'new' => 'Новая',
    'in_progress' => 'В работе',
    'done' => 'Выполнена',
];
$statusFilter = '';

if (array_key_exists('status', $_GET)) {
    $rawStatus = $_GET['status'];
    if (!is_string($rawStatus)) {
        http_response_code(400);
        exit('Неверный статус. Выберите значение из списка.');
    }
    if ($rawStatus !== '') {
        if (!array_key_exists($rawStatus, $statusOptions)) {
            http_response_code(400);
            exit('Неизвестный статус. Допустимы new, in_progress и done.');
        }
        $statusFilter = $rawStatus;
    }
}

if ($statusFilter === '') {
    $stmt = $pdo->query('SELECT id, title, room, status FROM tickets ORDER BY id DESC');
    $tickets = $stmt->fetchAll();
} else {
    $stmt = $pdo->prepare(
        'SELECT id, title, room, status
         FROM tickets
         WHERE status = :status
         ORDER BY id DESC'
    );
    $stmt->execute(['status' => $statusFilter]);
    $tickets = $stmt->fetchAll();
}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Заявки кабинета</title>
<link rel="stylesheet" href="style.css"></head><body><main>
<h1>Заявки кабинета</h1><nav><a href="index.php">Список</a> <a href="create.php">Создать заявку</a> <a href="search.php">Поиск</a></nav>
<p>Общий список заявок сотрудников колледжа о неисправностях в кабинетах. Новые заявки показываются первыми.</p>
<form method="get" action="index.php" class="filters">
<label>Статус <select name="status">
<option value="">Все статусы</option>
<?php foreach ($statusOptions as $value => $label): ?>
<option value="<?= e($value) ?>"<?= $statusFilter === $value ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
</select></label>
<button type="submit">Показать</button>
</form>
<table><thead><tr><th>Номер</th><th>Тема</th><th>Кабинет</th><th>Статус</th></tr></thead><tbody>
<?php if ($tickets === []): ?>
<tr><td colspan="4"><?= $statusFilter === '' ? 'Заявок пока нет. Добавьте первую заявку.' : 'Заявок с выбранным статусом нет.' ?></td></tr>
<?php else: ?>
<?php foreach ($tickets as $ticket): ?>
<tr><td><?= e($ticket['id']) ?></td>
<td><a href="ticket.php?id=<?= e($ticket['id']) ?>"><?= e($ticket['title']) ?></a></td>
<td><?= e($ticket['room']) ?></td><td><span class="status status-<?= e($ticket['status']) ?>"><?= e($ticket['status']) ?></span></td></tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody></table></main></body></html>
