<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../helpers/functions.php';

// Обработка фильтра по группе
$group_filter = $_GET['group'] ?? null;

// Формируем запрос
$sql = "SELECT * FROM students ";
if ($group_filter) {
    $sql .= "WHERE group_number = :group ";
}
$sql .= "ORDER BY group_number, full_name";

$stmt = $pdo->prepare($sql);
if ($group_filter) {
    $stmt->bindValue(':group', $group_filter);
}
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$all_groups = getGroupsList($pdo);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Список студентов</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .actions a { margin-right: 8px; text-decoration: none; color: #007BFF; }
        .actions a.delete { color: #DC3545; }
        .filter { margin-bottom: 15px; }
        .btn { padding: 6px 10px; background: #007BFF; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Список студентов</h1>

    <!-- Фильтр по группе -->
    <div class="filter">
        <form method="GET">
            <label>Фильтр по группе:
                <select name="group" onchange="this.form.submit()">
                    <option value="">Все группы</option>
                    <?php foreach ($all_groups as $group): ?>
                        <option value="<?= htmlspecialchars($group) ?>" <?= $group_filter == $group ? 'selected' : '' ?>>
                            <?= htmlspecialchars($group) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </form>
    </div>

    <!-- Список студентов -->
    <table>
        <thead>
            <tr>
                <th>Группа</th>
                <th>ФИО</th>
                <th>Пол</th>
                <th>Дата рождения</th>
                <th>Студ. билет</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['group_number']) ?></td>
                    <td><?= htmlspecialchars($s['full_name']) ?></td>
                    <td><?= htmlspecialchars($s['gender']) ?></td>
                    <td><?= htmlspecialchars($s['birth_date']) ?></td>
                    <td><?= htmlspecialchars($s['student_card_number']) ?></td>
                    <td class="actions">
                        <a href="students/edit.php?id=<?= $s['id'] ?>">Редактировать</a>
                        <a href="students/delete.php?id=<?= $s['id'] ?>" class="delete" onclick="return confirm('Удалить студента?')">Удалить</a>
                        <a href="exams/list.php?student_id=<?= $s['id'] ?>">Результаты экзаменов</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br>
    <a href="students/create.php" class="btn">Добавить студента</a>
</body>
</html>