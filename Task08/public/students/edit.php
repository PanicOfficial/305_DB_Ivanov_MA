<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../helpers/functions.php';

$id = $_GET['id'] ?? 0;
if (!$id) redirect('../index.php');

// Загрузка студента
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$student) redirect('../index.php');

$groups = getGroupsList($pdo);
$directions = getDirectionsList($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $group = trim($_POST['group_number']);
    $direction = trim($_POST['direction']);
    $full_name = trim($_POST['full_name']);
    $gender = $_POST['gender'];
    $birth_date = $_POST['birth_date'];
    $card = trim($_POST['student_card_number']);

    $stmt = $pdo->prepare("UPDATE students SET group_number=?, direction=?, full_name=?, gender=?, birth_date=?, student_card_number=? WHERE id=?");
    $stmt->execute([$group, $direction, $full_name, $gender, $birth_date, $card, $id]);
    redirect('../index.php');
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Редактировать студента</title>
</head>
<body>
    <h2>Редактировать студента</h2>
    <form method="POST">
        <p>
            <label>Номер группы:
                <select name="group_number" required>
                    <?php foreach ($groups as $g): ?>
                        <option value="<?= htmlspecialchars($g) ?>" <?= $g == $student['group_number'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($g) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>Направление:
                <select name="direction" required>
                    <?php foreach ($directions as $d): ?>
                        <option value="<?= htmlspecialchars($d) ?>" <?= $d == $student['direction'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>ФИО: <input type="text" name="full_name" value="<?= htmlspecialchars($student['full_name']) ?>" required></label>
        </p>
        <p>
            <label>Пол:
                <label><input type="radio" name="gender" value="М" <?= $student['gender'] == 'М' ? 'checked' : '' ?>> М</label>
                <label><input type="radio" name="gender" value="Ж" <?= $student['gender'] == 'Ж' ? 'checked' : '' ?>> Ж</label>
            </label>
        </p>
        <p>
            <label>Дата рождения: <input type="date" name="birth_date" value="<?= $student['birth_date'] ?>" required></label>
        </p>
        <p>
            <label>Номер студ. билета: <input type="text" name="student_card_number" value="<?= htmlspecialchars($student['student_card_number']) ?>" required></label>
        </p>
        <p>
            <button type="submit">Сохранить</button>
            <a href="../index.php">Отмена</a>
        </p>
    </form>
</body>
</html>