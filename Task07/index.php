<?php
// index.php

require_once __DIR__ . '/config_db.php';

// Получаем список групп
$stmt = $pdo->query("SELECT DISTINCT group_number FROM students ORDER BY group_number");
$groups = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Получаем выбранную группу (если есть)
$selectedGroup = $_GET['group'] ?? null;
if ($selectedGroup !== null && !in_array($selectedGroup, $groups)) {
    http_response_code(400);
    die('Неверный номер группы.');
}

// Получаем студентов
if ($selectedGroup) {
    $stmt = $pdo->prepare("
        SELECT group_number, direction, full_name, gender, birth_date, student_card_number
        FROM students
        WHERE group_number = ?
        ORDER BY full_name
    ");
    $stmt->execute([$selectedGroup]);
} else {
    $stmt = $pdo->query("
        SELECT group_number, direction, full_name, gender, birth_date, student_card_number
        FROM students
        ORDER BY group_number, full_name
    ");
}
$students = $stmt->fetchAll();

// Вывод HTML с использованием альтернативного синтаксиса PHP (без echo)
?><!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Список студентов</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        select, button { padding: 6px; margin-right: 10px; }
    </style>
</head>
<body>

<h1>Список студентов</h1>

<form method="get">
    <label for="group">Фильтр по группе:</label>
    <select name="group" id="group">
        <option value="">Все группы</option>
        <?php foreach ($groups as $group): ?>
            <option value="<?= htmlspecialchars($group) ?>" <?= $selectedGroup === $group ? 'selected' : '' ?>>
                <?= htmlspecialchars($group) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Применить</button>
    <?php if ($selectedGroup): ?>
        <a href="?">Сбросить</a>
    <?php endif; ?>
</form>

<?php if (!empty($students)): ?>
    <table>
        <thead>
            <tr>
                <th>Номер группы</th>
                <th>Направление подготовки</th>
                <th>ФИО</th>
                <th>Пол</th>
                <th>Дата рождения</th>
                <th>Номер студ. билета</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= htmlspecialchars($student['group_number']) ?></td>
                    <td><?= htmlspecialchars($student['direction']) ?></td>
                    <td><?= htmlspecialchars($student['full_name']) ?></td>
                    <td><?= htmlspecialchars($student['gender']) ?></td>
                    <td><?= htmlspecialchars($student['birth_date']) ?></td>
                    <td><?= htmlspecialchars($student['student_card_number']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Нет данных для отображения.</p>
<?php endif; ?>

</body>
</html>