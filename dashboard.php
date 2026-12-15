<?php
require_once 'config.php';
require_once 'functions.php';
require_login();

if (($_SESSION['role'] ?? '') === 'admin') {
    $totalStudents = (int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
    $totalProgrammes = (int)$pdo->query('SELECT COUNT(DISTINCT programme) FROM students')->fetchColumn();
    page_start('Administrator dashboard');
    ?>
    <div class="page-heading"><div><p class="eyebrow">Overview</p><h1>Administrator dashboard</h1><p class="muted">Welcome, <?= e($_SESSION['full_name']) ?>.</p></div><a class="button" href="students.php">Manage student records</a></div>
    <section class="grid two stats">
        <article class="stat-card"><span>Total student records</span><strong><?= $totalStudents ?></strong></article>
        <article class="stat-card"><span>Academic programmes</span><strong><?= $totalProgrammes ?></strong></article>
    </section>
    <section class="panel"><h2>Administration</h2><p>Use the student records section to search, view, add, update and delete student records.</p><a class="text-link" href="students.php">Open student records &rarr;</a></section>
    <?php
} else {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE user_id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $student = $stmt->fetch();
    page_start('Student dashboard');
    ?>
    <div class="page-heading"><div><p class="eyebrow">Student area</p><h1>Student dashboard</h1><p class="muted">Welcome, <?= e($_SESSION['full_name']) ?>.</p></div></div>
    <section class="panel">
        <h2>Your student information</h2>
        <?php if ($student): ?>
        <div class="details-grid">
            <div><span>Full name</span><strong><?= e($student['full_name']) ?></strong></div>
            <div><span>Registration number</span><strong><?= e($student['registration_no']) ?></strong></div>
            <div><span>Email</span><strong><?= e($student['email']) ?></strong></div>
            <div><span>Programme</span><strong><?= e($student['programme']) ?></strong></div>
        </div>
        <?php else: ?><p>No student record is linked to this account. Contact the department administrator.</p><?php endif; ?>
    </section>
    <?php
}
page_end();
?>
