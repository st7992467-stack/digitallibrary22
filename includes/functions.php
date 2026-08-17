<?php
declare(strict_types=1);

function url(string $path = ''): string {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never {
    header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path)));
    exit;
}

function flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }
}

function auth(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!auth()) redirect('');
}

function require_role(array|string $roles): void {
    require_login();
    $roles = (array)$roles;
    if (!in_array(auth()['role'], $roles, true)) {
        http_response_code(403);
        exit('403 Forbidden');
    }
}

function login_user(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)$user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role']
    ];
}

function logout_user(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function audit(PDO $pdo, string $action, string $details = ''): void {
    if (!auth()) return;
    $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->execute([auth()['id'], $action, $details, $_SERVER['REMOTE_ADDR'] ?? 'unknown']);
}

function setting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key=? LIMIT 1");
    $stmt->execute([$key]);
    return (string)($stmt->fetchColumn() ?: $default);
}

function fine_for_loan(PDO $pdo, array $loan): float {
    if (empty($loan['due_date'])) return 0;
    $end = $loan['returned_at'] ? date('Y-m-d', strtotime($loan['returned_at'])) : date('Y-m-d');
    $due = $loan['due_date'];
    $days = max(0, (int)((strtotime($end) - strtotime($due)) / 86400));
    return $days * (float)setting($pdo, 'fine_per_day', '5');
}

function badge_status(string $status): string {
    $map = [
        'available' => 'success',
        'borrowed' => 'warning',
        'reserved' => 'info',
        'lost' => 'danger',
        'active' => 'success',
        'returned' => 'secondary',
        'overdue' => 'danger'
    ];
    $class = $map[strtolower($status)] ?? 'secondary';
    return '<span class="badge text-bg-' . $class . '">' . e(ucfirst($status)) . '</span>';
}
