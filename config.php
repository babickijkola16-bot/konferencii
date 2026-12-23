<?php
// Настройки подключения к базе данных (значения по умолчанию подходят для XAMPP и OpenServer)
return [
    'host'     => getenv('DB_HOST') ?: 'localhost',
    'name'     => getenv('DB_NAME') ?: 'conferencii',
    'user'     => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: '',
];
