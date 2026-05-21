<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user']);
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: /campus_event_web/login.php');
        exit;
    }
}

function require_role(array $roles): void {
    require_login();
    $user = current_user();
    if (!in_array($user['role'], $roles, true)) {
        http_response_code(403);
        die('403 權限不足');
    }
}

function redirect_by_role(string $role): void {
    if ($role === 'admin') header('Location: admin/dashboard.php');
    elseif ($role === 'organizer') header('Location: organizer/dashboard.php');
    else header('Location: student/dashboard.php');
    exit;
}
