<?php require __DIR__ . '/../app/init.php';
// №68, участник B: смена статуса заявки.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Для изменения используйте форму в карточке.');
}
require_csrf();

$allowedStatuses = ['new', 'in_progress', 'done'];
$rawId = $_POST['id'] ?? null;
$newStatus = $_POST['status'] ?? null;

if (!is_string($rawId) || !preg_match('/^[1-9][0-9]*$/', $rawId)) {
    http_response_code(400);
    exit('Неверный идентификатор заявки. Укажите положительное целое число.');
}
if (!is_string($newStatus) || !in_array($newStatus, $allowedStatuses, true)) {
    http_response_code(400);
    exit('Недопустимый статус. Разрешены только new, in_progress и done.');
}
$ticketId = (int)$rawId;

$exists = $pdo->prepare('SELECT id FROM tickets WHERE id = :id');
$exists->execute(['id' => $ticketId]);
if ($exists->fetch() === false) {
    http_response_code(404);
    exit('Заявка не найдена.');
}

$stmt = $pdo->prepare('UPDATE tickets SET status = :status WHERE id = :id');
$stmt->execute([
    'status' => $newStatus,
    'id' => $ticketId,
]);

header('Location: ticket.php?id=' . $ticketId);
exit;
