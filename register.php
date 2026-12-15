<?php
require_once 'config.php';
require_once 'functions.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$full_name = $email = $registration_no = $programme = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $full_name = trim((string)($_POST['full_name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $registration_no = trim((string)($_POST['registration_no'] ?? ''));
    $programme = trim((string)($_POST['programme'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    if ($full_name === '' || mb_strlen($full_name) > 120) $errors[] = 'Enter a valid full name (maximum 120 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if ($registration_no === '' || mb_strlen($registration_no) > 50) $errors[] = 'Enter a valid registration number.';
    if ($programme === '' || mb_strlen($programme) > 120) $errors[] = 'Enter your academic programme.';
    if (strlen($password) < 8) $errors[] = 'Password must contain at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ? OR registration_no = ?');
        $check->execute([$email, $registration_no]);
        if ($check->fetch()) {
            $errors[] = 'That email address or registration number is already registered.';
        } else {
            try {
                $pdo->beginTransaction();
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (full_name, email, registration_no, password_hash, role) VALUES (?, ?, ?, ?, 'student')");
                $stmt->execute([$full_name, $email, $registration_no, $hash]);
                $userId = (int)$pdo->lastInsertId();
                $stmt = $pdo->prepare('INSERT INTO students (user_id, full_name, email, registration_no, programme) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$userId, $full_name, $email, $registration_no, $programme]);
                $pdo->commit();
                flash('Registration completed. You can now log in.');
                header('Location: login.php');
                exit;
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                $errors[] = 'Registration could not be completed. Please try again.';
            }
        }
    }
}

page_start('Student registration');
?>
<div class="form-card">
    <h1>Student registration</h1>
    <p class="muted">Create an account to access the student portal.</p>
    <?php if ($errors): ?><div class="notice error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" action="register.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Full name<input name="full_name" value="<?= e($full_name) ?>" required maxlength="120" autocomplete="name"></label>
        <label>Email address<input type="email" name="email" value="<?= e($email) ?>" required autocomplete="email"></label>
        <label>Registration number<input name="registration_no" value="<?= e($registration_no) ?>" required maxlength="50"></label>
        <label>Academic programme<input name="programme" value="<?= e($programme) ?>" required maxlength="120" placeholder="e.g. Bachelor of Computer Science"></label>
        <label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
        <label>Confirm password<input type="password" name="confirm_password" required minlength="8" autocomplete="new-password"></label>
        <button class="button" type="submit">Register</button>
    </form>
    <p class="form-foot">Already registered? <a href="login.php">Log in</a>.</p>
</div>
<?php page_end(); ?>
