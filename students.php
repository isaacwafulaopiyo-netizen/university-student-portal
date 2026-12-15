<?php
require_once 'config.php';
require_once 'functions.php';
require_admin();

$q = trim((string)($_GET['q'] ?? ''));
if ($q !== '') {
    $like = '%' . $q . '%';
    $stmt = $pdo->prepare('SELECT id, full_name, email, registration_no, programme, created_at FROM students WHERE full_name LIKE ? OR email LIKE ? OR registration_no LIKE ? OR programme LIKE ? ORDER BY created_at DESC');
    $stmt->execute([$like, $like, $like, $like]);
    $students = $stmt->fetchAll();
} else {
    $students = $pdo->query('SELECT id, full_name, email, registration_no, programme, created_at FROM students ORDER BY created_at DESC')->fetchAll();
}
page_start('Student records');
?>
<div class="page-heading"><div><p class="eyebrow">Administration</p><h1>Student records</h1><p class="muted">Search and manage student information.</p></div><a class="button" href="student_form.php">Add student</a></div>
<form class="search-form" method="get" action="students.php">
    <label class="sr-only" for="q">Search student records</label>
    <input id="q" name="q" value="<?= e($q) ?>" placeholder="Search name, email, registration number or programme">
    <button class="button" type="submit">Search</button>
    <?php if ($q !== ''): ?><a class="button button-outline" href="students.php">Clear</a><?php endif; ?>
</form>
<div class="table-wrap">
<table>
    <thead><tr><th>Name</th><th>Registration no.</th><th>Email</th><th>Programme</th><th>Actions</th></tr></thead>
    <tbody>
    <?php if (!$students): ?><tr><td colspan="5" class="empty">No student records found.</td></tr><?php endif; ?>
    <?php foreach ($students as $student): ?>
    <tr>
        <td><?= e($student['full_name']) ?></td>
        <td><?= e($student['registration_no']) ?></td>
        <td><?= e($student['email']) ?></td>
        <td><?= e($student['programme']) ?></td>
        <td class="actions-cell"><a href="student_form.php?id=<?= (int)$student['id'] ?>">Edit</a>
            <form method="post" action="delete_student.php" onsubmit="return confirm('Delete this student record? This action cannot be undone.');">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
                <button class="link-button danger-text" type="submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<p class="muted small">Records displayed: <?= count($students) ?></p>
<?php page_end(); ?>
