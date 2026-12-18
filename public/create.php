<?php require __DIR__ . '/../app/init.php';
$errors = [];
$values = ['title' => '', 'description' => '', 'room' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $fields = [
        'title' => 'Тема',
        'description' => 'Описание',
        'room' => 'Кабинет',
    ];

    $stringFields = [];
    foreach ($fields as $field => $label) {
        if (!array_key_exists($field, $_POST)) {
            $errors[] = 'Заполните поле «' . $label . '».';
            continue;
        }
        $raw = $_POST[$field];
        if (!is_string($raw)) {
            $errors[] = 'Поле «' . $label . '» должно быть строкой.';
            continue;
        }
        $values[$field] = trim($raw);
        $stringFields[$field] = true;
    }

    if (isset($stringFields['title'])) {
        $titleLength = text_length($values['title']);
        if ($titleLength < 1 || $titleLength > 80) {
            $errors[] = 'Тема должна содержать от 1 до 80 символов.';
        }
    }

    if (isset($stringFields['description'])) {
        $descriptionLength = text_length($values['description']);
        if ($descriptionLength < 1 || $descriptionLength > 1000) {
            $errors[] = 'Описание должно содержать от 1 до 1000 символов.';
        }
    }

    if (isset($stringFields['room'])) {
        $roomLength = text_length($values['room']);
        if ($roomLength < 1 || $roomLength > 20) {
            $errors[] = 'Кабинет должен содержать от 1 до 20 символов.';
        }
    }

    if ($errors === []) {
        $stmt = $pdo->prepare(
            'INSERT INTO tickets (title, description, room)
             VALUES (:title, :description, :room)'
        );
        $stmt->execute([
            'title' => $values['title'],
            'description' => $values['description'],
            'room' => $values['room'],
        ]);

        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Создать заявку</title>
<link rel="stylesheet" href="style.css"></head><body><main><h1>Создать заявку</h1>
<p>Опишите неисправность: тема — до 80 символов, описание — до 1000, кабинет — до 20.</p>
<?php if ($errors !== []): ?>
<div class="errors" role="alert">
<p>Заявка не сохранена. Исправьте ошибки:</p>
<ul>
<?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
</ul>
</div>
<?php endif; ?>
<form method="post">
<?= csrf_field() ?>
<label>Тема <input name="title" maxlength="80" required value="<?= e($values['title']) ?>"></label>
<label>Кабинет <input name="room" maxlength="20" required value="<?= e($values['room']) ?>"></label>
<label>Описание <textarea name="description" maxlength="1000" required><?= e($values['description']) ?></textarea></label>
<button type="submit">Создать</button></form><a href="index.php">К списку</a></main></body></html>
