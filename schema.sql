CREATE TABLE tickets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL CHECK(length(trim(title)) BETWEEN 1 AND 80),
    description TEXT NOT NULL CHECK(length(trim(description)) BETWEEN 1 AND 1000),
    room TEXT NOT NULL CHECK(length(trim(room)) BETWEEN 1 AND 20),
    status TEXT NOT NULL DEFAULT 'new' CHECK(status IN ('new', 'in_progress', 'done')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO tickets (title, description, room, status) VALUES
('Не включается проектор', 'Проверить подключение и питание.', '201', 'new'),
('Не работает мышь', 'Курсор не перемещается на учебном ПК.', '202', 'in_progress'),
('Настроить экран', 'Проверка завершена, изображение выводится.', '203', 'done');
