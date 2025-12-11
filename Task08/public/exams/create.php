<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../helpers/functions.php';

$student_id = $_GET['student_id'] ?? 0;
if (!$student_id) redirect('../index.php');

$student = $pdo->prepare("SELECT * FROM students WHERE id = ?")->execute([$student_id]);
$student = $pdo->query("SELECT * FROM students WHERE id = $student_id")->fetch();
if (!$student) redirect('../index.php');

$subjects = getSubjectsList($pdo);
$exams = $pdo->query("SELECT id, subject_name, exam_date FROM exams ORDER BY exam_date")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exam_id = $_POST['exam_id'];
    $grade = $_POST['grade'] ?: null;

    $pdo->prepare("INSERT INTO exam_results (student_id, exam_id, grade, passed) VALUES (?, ?, ?, ?)")
        ->execute([$student_id, $exam_id, $grade, $grade >= 3]);

    redirect("list.php?student_id=$student_id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Добавить экзамен</title>
</head>
<body>
    <h2>Добавить экзамен для: <?= htmlspecialchars($student['full_name']) ?></h2>
    <form method="POST">
        <p>
            <label>Выберите экзамен:
                <select name="exam_id" required>
                    <?php foreach ($exams as $ex): ?>
                        <option value="<?= $ex['id'] ?>">
                            <?= htmlspecialchars($ex['subject_name']) ?> (<?= $ex['exam_date'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>Оценка: <input type="number" name="grade" min="2" max="5"></label>
        </p>
        <p>
            <button type="submit">Сохранить</button>
            <a href="list.php?student_id=<?= $student_id ?>">Отмена</a>
        </p>
    </form>
</body>
</html>