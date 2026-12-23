<?php
/** Заявки на бронирование. */
final class Application
{
    public const STATUS_NEW = 1;
    public const STATUS_DONE = 3;
    public const PER_PAGE = 6;
    public const TIMES = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'];

    private const SELECT = 'SELECT a.*, r.name AS room, r.image, t.name AS type, p.name AS payment,
            s.name AS status, u.full_name, u.phone, u.email, u.login, v.rating, v.comment
        FROM applications a
        JOIN rooms r ON r.id = a.room_id
        JOIN room_types t ON t.id = r.type_id
        JOIN payment_methods p ON p.id = a.payment_id
        JOIN statuses s ON s.id = a.status_id
        JOIN users u ON u.id = a.user_id
        LEFT JOIN reviews v ON v.application_id = a.id';

    public static function create(int $userId, int $roomId, DateTimeImmutable $start, int $paymentId): void
    {
        Database::query(
            'INSERT INTO applications (user_id, room_id, start_at, payment_id) VALUES (?, ?, ?, ?)',
            [$userId, $roomId, $start->format('Y-m-d H:i:s'), $paymentId]
        );
    }

    public static function forUser(int $userId): array
    {
        return Database::query(self::SELECT . ' WHERE a.user_id = ? ORDER BY a.id DESC', [$userId])->fetchAll();
    }

    /** Список для администратора: фильтры, поиск, сортировка и постраничный вывод. */
    public static function search(array $filter, int $page): array
    {
        $where = [];
        $params = [];
        if ($filter['status']) {
            $where[] = 'a.status_id = ?';
            $params[] = (int) $filter['status'];
        }
        if ($filter['type']) {
            $where[] = 'r.type_id = ?';
            $params[] = (int) $filter['type'];
        }
        if ($filter['q'] !== '') {
            $where[] = '(u.full_name LIKE ? OR u.login LIKE ? OR r.name LIKE ?)';
            $like = '%' . addcslashes($filter['q'], '%_\\') . '%';
            array_push($params, $like, $like, $like);
        }
        $condition = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $total = (int) Database::query(
            'SELECT COUNT(*) FROM applications a JOIN rooms r ON r.id = a.room_id JOIN users u ON u.id = a.user_id' . $condition,
            $params
        )->fetchColumn();

        $pages = max(1, (int) ceil($total / self::PER_PAGE));
        $page = min(max(1, $page), $pages);
        // сортировка берётся только из белого списка
        $orders = ['new' => 'a.id DESC', 'old' => 'a.id', 'date' => 'a.start_at'];
        $sql = self::SELECT . $condition . ' ORDER BY ' . ($orders[$filter['sort']] ?? $orders['new'])
            . ' LIMIT ' . self::PER_PAGE . ' OFFSET ' . ($page - 1) * self::PER_PAGE;

        return ['items' => Database::query($sql, $params)->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    /** Количество заявок по каждому статусу: [id => количество]. */
    public static function countByStatus(): array
    {
        return Database::query('SELECT status_id, COUNT(*) FROM applications GROUP BY status_id')
            ->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public static function setStatus(int $id, int $statusId): void
    {
        if (isset(self::statuses()[$statusId])) {
            Database::query('UPDATE applications SET status_id = ? WHERE id = ?', [$statusId, $id]);
        }
    }

    /** Отзыв можно оставить один раз и только по своей завершённой заявке. */
    public static function addReview(int $id, int $userId, int $rating, string $comment): bool
    {
        if ($rating < 1 || $rating > 5 || $comment === '' || mb_strlen($comment) > 1000) {
            return false;
        }
        $statement = Database::query(
            'INSERT IGNORE INTO reviews (application_id, rating, comment)
             SELECT id, ?, ? FROM applications WHERE id = ? AND user_id = ? AND status_id = ?',
            [$rating, $comment, $id, $userId, self::STATUS_DONE]
        );
        return $statement->rowCount() === 1;
    }

    public static function statuses(): array
    {
        return Database::query('SELECT id, name FROM statuses ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public static function payments(): array
    {
        return Database::query('SELECT id, name FROM payment_methods ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public static function paymentExists(int $id): bool
    {
        return isset(self::payments()[$id]);
    }
}
