<?php
declare(strict_types=1);
namespace App\Core;

use PDO;

final class Auth
{
    public static function attempt(PDO $pdo, string $username, string $password): bool
    {
        $stmt = $pdo->prepare('SELECT id, username, password_hash, is_active FROM users WHERE username = :username OR email = :email LIMIT 1');
        $identity = trim($username);\n        $stmt->execute(['username' => $identity, 'email' => $identity]);
        $user = $stmt->fetch();
        if (!$user || !(int)$user['is_active'] || !password_verify($password, $user['password_hash'])) return false;
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$user['id'];
        $_SESSION['admin_name'] = $user['username'];
        $pdo->prepare('UPDATE users SET last_login_at = UTC_TIMESTAMP() WHERE id = ?')->execute([$user['id']]);
        return true;
    }

    public static function check(): bool { return isset($_SESSION['admin_id']) && (int)$_SESSION['admin_id'] > 0; }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: login.php', true, 302);
            exit;
        }
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }
}
