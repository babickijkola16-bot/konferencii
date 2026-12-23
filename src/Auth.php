<?php
final class Auth
{
    public static function login(int $userId): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function user(): ?array
    {
        static $user = null;
        if ($user === null && isset($_SESSION['user_id'])) {
            $user = User::find((int) $_SESSION['user_id']);
        }
        return $user;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    /** Пускает на страницу только обычного пользователя. */
    public static function requireUser(): array
    {
        $user = self::user() ?? redirect('login.php');
        if (self::isAdmin()) {
            redirect('admin.php');
        }
        return $user;
    }

    public static function requireAdmin(): array
    {
        if (!self::isAdmin()) {
            redirect('login.php');
        }
        return self::user();
    }
}
