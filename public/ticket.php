<?php require __DIR__ . '/../app/init.php';
// №68, участник A: карточка заявки.
$rawId = $_GET['id'] ?? null;
if (!is_string($rawId) || !preg_match('/^[1-9][0-9]*$/', $rawId)) {
    http_response_code(400);
    exit('Неверный идентификатор заявки. Укажите положительное целое число.');
}
$ticketId = (int)$rawId;

$stmt = $pdo->prepare(
    'SELECT id, title, description, room, status, created_at
     FROM tickets
     WHERE id = :id'
);
$stmt->execute(['id' => $ticketId]);
$ticket = $stmt->fetch();

if ($ticket === false) {
    http_response_code(404);
    exit('Заявка не найдена.');
}

$statusOptions = [
    'new' => 'Новая',
    'in_progress' => 'В работе',
    'done' => 'Выполнена',
];
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Карточка заявки</title>
<link rel="stylesheet" href="style.css"></head><body><main><h1>Карточка заявки</h1>
<nav><a href="index.php">Список</a> <a href="create.php">Создать заявку</a> <a href="search.php">Поиск</a></nav>
<h2><?= e($ticket['title']) ?></h2>
<p>Номер: <?= e($ticket['id']) ?>. Кабинет: <?= e($ticket['room']) ?></p>
<p><?= e($ticket['description']) ?></p>
<p>Создано: <?= e($ticket['created_at']) ?></p>
<p>Статус: <span class="status status-<?= e($ticket['status']) ?>"><?= e($ticket['status']) ?></span></p>
<form method="post" action="status.php">
<?= csrf_field() ?><input type="hidden" name="id" value="<?= e($ticket['id']) ?>">
<label>Новый статус <select name="status">
<?php foreach ($statusOptions as $value => $label): ?>
<option value="<?= e($value) ?>"<?= $ticket['status'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
</select></label>
<button type="submit">Сохранить статус</button></form>
<a href="index.php">К списку</a></main></body></html>
