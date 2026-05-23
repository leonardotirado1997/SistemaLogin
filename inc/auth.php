<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

function user_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function current_user(): ?array
{
    if (!user_logged_in()) {
        return null;
    }
    $stmt = db()->prepare('SELECT id, nome, email FROM users WHERE id = ?');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function login_user(int $id): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $id;
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function password_meets_policy(string $senha): bool
{
    return strlen($senha) >= 8
        && preg_match('/[A-Z]/', $senha) === 1
        && preg_match('/\d/', $senha) === 1
        && preg_match('/[^A-Za-z0-9]/', $senha) === 1;
}

function find_user_by_email(string $email): ?array
{
    $email = mb_strtolower(trim($email), 'UTF-8');
    $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function register_user(string $nome, string $email, string $senha): int
{
    if (!password_meets_policy($senha)) {
        throw new InvalidArgumentException('Senha não atende aos requisitos de segurança.');
    }
    $email = mb_strtolower(trim($email), 'UTF-8');
    $hash = password_hash($senha, PASSWORD_DEFAULT);
    $stmt = db()->prepare('INSERT INTO users (nome, email, senha) VALUES (?, ?, ?)');
    $stmt->execute([$nome, $email, $hash]);
    return (int) db()->lastInsertId();
}
