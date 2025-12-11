<?php
// task7_cli.php

require_once __DIR__ . '/config_db.php';

// Получаем все уникальные номера групп
$stmt = $pdo->query("SELECT DISTINCT group_number FROM students ORDER BY group_number");
$groups = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo "Доступные номера групп:" . PHP_EOL;
foreach ($groups as $i => $group) {
    echo ($i + 1) . ". $group" . PHP_EOL;
}
echo PHP_EOL . "Введите номер группы (или нажмите Enter для всех): ";

$handle = fopen("php://stdin", "r");
$input = trim(fgets($handle));
fclose($handle);

$selectedGroup = null;
if ($input !== '') {
    if (in_array($input, $groups, true)) {
        $selectedGroup = $input;
    } else {
        fwrite(STDERR, "Ошибка: указанной группы нет в списке!" . PHP_EOL);
        exit(1);
    }
}

// Получаем данные
if ($selectedGroup) {
    $stmt = $pdo->prepare("
        SELECT group_number, direction, full_name, gender, birth_date, student_card_number
        FROM students
        WHERE group_number = ?
        ORDER BY group_number, full_name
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

if (empty($students)) {
    echo "Нет данных для отображения." . PHP_EOL;
    exit(0);
}

// Ширины колонок
$widths = [
    'group_number'        => 10,
    'direction'           => 40,
    'full_name'           => 25,
    'gender'              => 4,
    'birth_date'          => 12,
    'student_card_number' => 15
];

$headers = [
    'group_number'        => 'Группа',
    'direction'           => 'Направление',
    'full_name'           => 'ФИО',
    'gender'              => 'Пол',
    'birth_date'          => 'Дата рожд.',
    'student_card_number' => 'Студ. билет'
];

// Функция для обрезки с учётом многобайтовых символов
function mb_trim($str, $maxLen) {
    if (mb_strlen($str, 'UTF-8') > $maxLen) {
        return mb_substr($str, 0, $maxLen - 1, 'UTF-8') . '…';
    }
    return $str;
}

// Формируем линию разделитель
function makeLine($widths) {
    $parts = [];
    foreach ($widths as $w) {
        $parts[] = str_repeat('-', $w + 2);
    }
    return '+' . implode('+', $parts) . '+' . PHP_EOL;
}

// Вывод заголовка
$line = makeLine($widths);
echo $line;

// Заголовки
$headCells = [];
foreach ($widths as $field => $w) {
    $text = mb_trim($headers[$field], $w);
    $headCells[] = ' ' . str_pad($text, $w, ' ', STR_PAD_RIGHT) . ' ';
}
echo '|' . implode('|', $headCells) . '|' . PHP_EOL;
echo $line;

// Строки данных
foreach ($students as $row) {
    $cells = [];
    foreach ($widths as $field => $w) {
        $text = mb_trim($row[$field], $w);
        $cells[] = ' ' . str_pad($text, $w, ' ', STR_PAD_RIGHT) . ' ';
    }
    echo '|' . implode('|', $cells) . '|' . PHP_EOL;
}
echo $line;