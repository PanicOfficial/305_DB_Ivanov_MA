<?php
require_once __DIR__ . '/../../config/db.php';

$id = $_GET['id'] ?? 0;
$student_id = $_GET['student_id'] ?? 0;
if (!$id || !$student_id) redirect('../index.php');

$stmt = $pdo->prepare("SELECT * FROM exam_results WHERE id = ?");
$stmt->execute([$id]);
$exam_result = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$exam_result) redirect("list.php?student_id=$student_id");

$exams = $pdo->query("SELECT id, subject_name, exam_date FROM exams ORDER BY exam_date")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $exam_id = $_POST['exam_id'];
    $grade = $_POST['grade'] ?: null;
    $passed = $grade >= 3;

    $pdo->prepare("UPDATE exam_results SET exam_id=?, grade=?, passed=? WHERE id=?")
        ->execute([$exam_id, $grade, $passed, $id]);

    redirect("list.php?student_id=$student_id");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Редактировать экзамен</title>
</head>
<body>
    <h2>Редактировать результат экзамена</h2>
    <form method="POST">
        <p>
            <label>Экзамен:
                <select name="exam_id" required>
                    <?php foreach ($exams as $ex): ?>
                        <option value="<?= $ex['id'] ?>" <?= $ex['id'] == $exam_result['exam_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($ex['subject_name']) ?> (<?= $ex['exam_date'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>Оценка: <input type="number" name="grade" min="2" max="5" value="<?= $exam_result['grade'] ?>"></label>
        </p>
        <p>
            <button type="submit">Сохранить</button>
            <a href="list.php?student_id=<?= $student_id ?>">Отмена</a>
        </p>
    </form>
</body>
</html>