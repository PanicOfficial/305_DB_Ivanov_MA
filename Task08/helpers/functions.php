<?php
function redirect($url) {
    header("Location: $url");
    exit;
}

function getGroupsList($pdo) {
    $stmt = $pdo->query("SELECT DISTINCT group_number FROM students ORDER BY group_number");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function getDirectionsList($pdo) {
    $stmt = $pdo->query("SELECT DISTINCT direction FROM students ORDER BY direction");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function getSubjectsList($pdo, $direction = null) {
    // В реальном проекте — связь направления и дисциплин через справочник.
    // Здесь — упрощённо: выбираем все предметы.
    $sql = "SELECT DISTINCT subject_name FROM exams ORDER BY subject_name";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_COLUMN);
}