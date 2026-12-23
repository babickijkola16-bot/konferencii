<?php
final class Room
{
    public static function all(): array
    {
        return Database::query(
            'SELECT r.*, t.name AS type FROM rooms r JOIN room_types t ON t.id = r.type_id ORDER BY t.id, r.id'
        )->fetchAll();
    }

    public static function exists(int $id): bool
    {
        return (bool) Database::query('SELECT 1 FROM rooms WHERE id = ?', [$id])->fetchColumn();
    }
}
