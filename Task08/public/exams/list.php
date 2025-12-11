<?php
require_once __DIR__ . '/../../config/db.php';

$student_id = $_GET['student_id'] ?? 0;
if (!$student_id) {
    header("Location: ../index.php");
    exit;
}

// Данные студента
$student = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$student->execute([$student_id]);
$student = $student->fetch(PDO::FETCH_ASSOC);
if (!$student) {
    header("Location: ../index.php");
    exit;
}

// Экзамены студента
$stmt = $pdo->prepare("
    SELECT er.id, e.subject_name, e.exam_date, er.grade
    FROM exam_results er
    JOIN exams e ON er.exam_id = e.id
    WHERE er.student_id = ?
    ORDER BY e.exam_date
");
$stmt->execute([$student_id]);
$exams = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Экзамены: <?= htmlspecialchars($student['full_name']) ?></title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px; }
        .actions a { margin-right: 8px; color: #007BFF; text-decoration: none; }
        .actions a.delete { color: #DC3545; }
        .back { margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="back">
        <a href="../index.php">&larr; Назад к списку студентов</a>
        <h2>Экзамены студента: <?= htmlspecialchars($student['full_name']) ?> (гр. <?= $student['group_number'] ?>)</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th>Предмет</th>
                <th>Дата</th>
                <th>Оценка</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($exams as $e): ?>
                <tr>
                    <td><?= htmlspecialchars($e['subject_name']) ?></td>
                    <td><?= htmlspecialchars($e['exam_date']) ?></td>
                    <td><?= $e['grade'] ?? '—' ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= $e['id'] ?>&student_id=<?= $student_id ?>">Редактировать</a>
                        <a href="delete.php?id=<?= $e['id'] ?>&student_id=<?= $student_id ?>" class="delete" onclick="return confirm('Удалить результат?')">Удалить</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <br>
    <a href="create.php?student_id=<?= $student_id ?>">+ Добавить экзамен</a>
</body>
</html>