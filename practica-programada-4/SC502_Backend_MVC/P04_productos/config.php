<?php
return [
    'cors' => true,
    'origins' => ['http://127.0.0.1:5500', 'http://127.0.0.1:5501', 'null'],
    'dsn' => getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=sc502_productos_p04;charset=utf8mb4',
    'user' => getenv('DB_USER') !== false ? getenv('DB_USER') : 'root',
    'password' => getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '',
];
