<?php
require_once __DIR__ . '/../../config/db.php';

$id = $_GET['id'] ?? 0;
$student_id = $_GET['student_id'] ?? 0;
if ($id && $student_id) {
    $pdo->prepare("DELETE FROM exam_results WHERE id = ?")->execute([$id]);
}
header("Location: list.php?student_id=" . $student_id);