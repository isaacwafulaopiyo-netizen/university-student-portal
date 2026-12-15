<?php
require_once 'config.php';
require_once 'functions.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$full_name = $email = $registration_no = $programme = '';
$errors = [];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
    $stmt->execute([$id]);
    $record = $stmt->fetch();
    if (!$record) { http_response_code(404); exit('Student record not found.'); }
    $full_name = $record['full_name']; $email = $record['email'];
    $registration_no = $record['registration_no']; $programme = $record['programme'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null;
    $full_name = trim((string)($_POST['full_name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $registration_no = trim((string)($_POST['registration_no'] ?? ''));
    $programme = trim((string)($_POST['programme'] ?? ''));

    if ($full_name === '' || mb_strlen($full_name) > 120) $errors[] = 'Enter a valid full name.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if ($registration_no === '' || mb_strlen($registration_no) > 50) $errors[] = 'Enter a registration number.';
    if ($programme === '' || mb_strlen($programme) > 120) $errors[] = 'Enter an academic programme.';

    $duplicate = $pdo->prepare('SELECT id FROM students WHERE (email = ? OR registration_no = ?) AND id <> ?');
    $duplicate->execute([$email, $registration_no, $id ?? 0]);
    if ($duplicate->fetch()) $errors[] = 'Email or registration number already belongs to another student.';

    if (!$errors) {
        if ($id) {
            $stmt = $pdo->prepare('UPDATE students SET full_name=?, email=?, registration_no=?, programme=? WHERE id=?');
            $stmt->execute([$full_name, $email, $registration_no, $programme, $id]);
            $stmt = $pdo->prepare('UPDATE users SET full_name=?, email=?, registration_no=? WHERE id=(SELECT user_id FROM students WHERE id=?)');
            $stmt->execute([$full_name, $email, $registration_no, $id]);
            flash('Student record updated.');
        } else {
            $stmt = $pdo->prepare('INSERT INTO students (full_name, email, registration_no, programme) VALUES (?, ?, ?, ?)');
            $stmt->execute([$full_name, $email, $registration_no, $programme]);
            flash('Student record added.');
        }
        header('Location: students.php'); exit;
    }
}
page_start($id ? 'Edit student' : 'Add student');
?>
<div class="form-card">
    <h1><?= $id ? 'Update student record' : 'Add student record' ?></h1>
    <?php if ($errors): ?><div class="notice error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" action="student_form.php<?= $id ? '?id=' . (int)$id : '' ?>">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <?php if ($id): ?><input type="hidden" name="id" value="<?= (int)$id ?>"><?php endif; ?>
        <label>Full name<input name="full_name" value="<?= e($full_name) ?>" required maxlength="120"></label>
        <label>Email address<input type="email" name="email" value="<?= e($email) ?>" required></label>
        <label>Registration number<input name="registration_no" value="<?= e($registration_no) ?>" required maxlength="50"></label>
        <label>Academic programme<input name="programme" value="<?= e($programme) ?>" required maxlength="120"></label>
        <div class="actions"><button class="button" type="submit"><?= $id ? 'Save changes' : 'Add record' ?></button><a class="button button-outline" href="students.php">Cancel</a></div>
    </form>
</div>
<?php page_end(); ?>
