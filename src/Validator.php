<?php
/** Серверная проверка данных форм. Возвращает массив «поле => текст ошибки». */
final class Validator
{
    public static function registration(array $d): array
    {
        $errors = [];
        if (!preg_match('/^[A-Za-z0-9]{6,50}$/D', $d['login'])) {
            $errors['login'] = 'Только латиница и цифры, не менее 6 символов';
        } elseif (User::findByLogin($d['login'])) {
            $errors['login'] = 'Этот логин уже занят';
        }
        if (mb_strlen($d['password']) < 8) {
            $errors['password'] = 'Пароль должен быть не короче 8 символов';
        }
        if (!preg_match('/^[А-Яа-яЁё ]{2,150}$/uD', $d['full_name'])) {
            $errors['full_name'] = 'Только буквы кириллицы и пробелы';
        }
        if (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/D', $d['phone'])) {
            $errors['phone'] = 'Формат: 8(XXX)XXX-XX-XX';
        }
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 100) {
            $errors['email'] = 'Введите корректный адрес электронной почты';
        }
        return $errors;
    }

    /** Дата «ДД.ММ.ГГГГ» и время «ЧЧ:ММ» → объект даты или null. */
    public static function dateTime(string $date, string $time): ?DateTimeImmutable
    {
        $result = DateTimeImmutable::createFromFormat('!d.m.Y H:i', "$date $time");
        // сравнение отсекает несуществующие даты вроде 31.02
        return $result && $result->format('d.m.Y H:i') === "$date $time" ? $result : null;
    }

    public static function application(array $d): array
    {
        $errors = [];
        if (!Room::exists((int) $d['room_id'])) {
            $errors['room_id'] = 'Выберите помещение из списка';
        }
        $start = self::dateTime($d['date'], $d['time']);
        if (!in_array($d['time'], Application::TIMES, true)) {
            $errors['time'] = 'Выберите время начала';
        }
        if (!preg_match('/^\d{2}\.\d{2}\.\d{4}$/D', $d['date']) || (!isset($errors['time']) && !$start)) {
            $errors['date'] = 'Введите существующую дату в формате ДД.ММ.ГГГГ';
        } elseif ($start && ($start <= new DateTimeImmutable() || $start > new DateTimeImmutable('+1 year'))) {
            $errors['date'] = 'Дата должна быть в будущем, но не позже чем через год';
        }
        if (!Application::paymentExists((int) $d['payment_id'])) {
            $errors['payment_id'] = 'Выберите способ оплаты';
        }
        return $errors;
    }
}
