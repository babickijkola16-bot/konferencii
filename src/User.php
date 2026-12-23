<?php
final class User
{
    public static function findByLogin(string $login): ?array
    {
        return Database::query('SELECT * FROM users WHERE login = ?', [$login])->fetch() ?: null;
    }

    public static function find(int $id): ?array
    {
        return Database::query('SELECT * FROM users WHERE id = ?', [$id])->fetch() ?: null;
    }

    /** Возвращает id нового пользователя. */
    public static function create(array $data): int
    {
        Database::query(
            'INSERT INTO users (login, password_hash, full_name, phone, email) VALUES (?, ?, ?, ?, ?)',
            [$data['login'], password_hash($data['password'], PASSWORD_DEFAULT), $data['full_name'], $data['phone'], $data['email']]
        );
        return (int) Database::pdo()->lastInsertId();
    }
}
