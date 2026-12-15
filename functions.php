<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Invalid or expired form token. Go back and try again.');
    }
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void {
    require_login();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Access denied. Administrator permission is required.');
    }
}

function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $item = $_SESSION['flash'];
        echo '<div class="notice ' . e($item['type']) . '">' . e($item['message']) . '</div>';
        unset($_SESSION['flash']);
    }
}

function page_start(string $title): void {
    $loggedIn = !empty($_SESSION['user_id']);
    $role = $_SESSION['role'] ?? '';
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . ' | University Portal</title>';
    echo '<link rel="stylesheet" href="style.css"></head><body>';
    echo '<header class="site-header"><div class="container header-inner">';
    echo '<a class="brand" href="index.php">University Portal</a>';
    echo '<button class="menu-toggle" type="button" aria-label="Toggle navigation" onclick="document.querySelector(\'.nav-links\').classList.toggle(\'open\')">Menu</button>';
    echo '<nav class="nav-links"><a href="index.php">Home</a>';
    if ($loggedIn) {
        echo '<a href="dashboard.php">Dashboard</a>';
        if ($role === 'admin') echo '<a href="students.php">Student records</a>';
        echo '<a href="logout.php">Logout</a>';
    } else {
        echo '<a href="register.php">Register</a><a href="login.php">Login</a>';
    }
    echo '</nav></div></header><main class="container main-content">';
    show_flash();
}

function page_end(): void {
    echo '</main><footer class="site-footer"><div class="container">';
    echo '&copy; ' . date('Y') . ' University Department. Student Information Management Portal.';
    echo '</div></footer></body></html>';
}
