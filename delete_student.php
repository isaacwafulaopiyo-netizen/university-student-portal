<?php
require_once 'config.php';
require_once 'functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: students.php');
    exit;
}
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    flash('Invalid student record.', 'error');
    header('Location: students.php');
    exit;
}
$stmt = $pdo->prepare('SELECT user_id FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();
if (!$student) {
    flash('Student record was not found.', 'error');
} else {
    $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
    $stmt->execute([$id]);
    if ($student['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
        $stmt->execute([$student['user_id']]);
    }
    flash('Student record deleted.');
}
header('Location: students.php');
exit;
