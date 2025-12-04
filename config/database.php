<?php
return [
  'host' => getenv('DB_HOST') ?: '127.0.0.1',
  'port' => (int)(getenv('DB_PORT') ?: 3306),
  'database' => getenv('DB_DATABASE') ?: 'your_database',
  'username' => getenv('DB_USERNAME') ?: 'your_user',
  'password' => getenv('DB_PASSWORD') ?: 'your_password',
  'charset'  => 'utf8mb4',
  'collation' => 'utf8mb4_unicode_ci',
];
