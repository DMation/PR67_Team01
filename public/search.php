<?php require __DIR__ . '/../app/init.php';
// №68, участник D: поиск заявок по теме.
$query = '';
if (array_key_exists('q', $_GET)) {
    $rawQuery = $_GET['q'];
    if (!is_string($rawQuery)) {
        http_response_code(400);
        exit('Неверный поисковый запрос.');
    }
    $query = trim($rawQuery);
}

if ($query === '') {
    $stmt = $pdo->query('SELECT id, title, room, status FROM tickets ORDER BY id DESC');
    $tickets = $stmt->fetchAll();
} else {
    $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $query);
    $stmt = $pdo->prepare(
        "SELECT id, title, room, status
         FROM tickets
         WHERE title LIKE :q ESCAPE '\\'
         ORDER BY id DESC"
    );
    $stmt->execute(['q' => '%' . $escaped . '%']);
    $tickets = $stmt->fetchAll();
}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Поиск заявок</title>
<link rel="stylesheet" href="style.css"></head><body><main>
<h1>Поиск заявок</h1>
<nav><a href="index.php">Список</a> <a href="create.php">Создать заявку</a> <a href="search.php">Поиск</a></nav>
<p>Введите слово из темы заявки. Пустой запрос показывает все заявки.</p>
<form method="get" action="search.php" class="filters">
<label>Тема <input name="q" type="text" value="<?= e($query) ?>" placeholder="Например, мышь"></label>
<button type="submit">Найти</button>
</form>
<table><thead><tr><th>Номер</th><th>Тема</th><th>Кабинет</th><th>Статус</th></tr></thead><tbody>
<?php if ($tickets === []): ?>
<tr><td colspan="4"><?= $query === '' ? 'Заявок пока нет. Добавьте первую заявку.' : 'По вашему запросу ничего не найдено.' ?></td></tr>
<?php else: ?>
<?php foreach ($tickets as $ticket): ?>
<tr><td><?= e($ticket['id']) ?></td>
<td><a href="ticket.php?id=<?= e($ticket['id']) ?>"><?= e($ticket['title']) ?></a></td>
<td><?= e($ticket['room']) ?></td><td><span class="status status-<?= e($ticket['status']) ?>"><?= e($ticket['status']) ?></span></td></tr>
<?php endforeach; ?>
<?php endif; ?>
</tbody></table></main></body></html>
