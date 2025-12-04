<?php

// Load .env file
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
  $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    // Skip comments
    if (strpos(trim($line), '#') === 0) continue;

    // Parse line
    if (strpos($line, '=') !== false) {
      list($name, $value) = explode('=', $line, 2);
      $name = trim($name);
      $value = trim($value, " \t\n\r\0\x0B\"'"); // Remove quotes & whitespace

      if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
        putenv(sprintf('%s=%s', $name, $value));
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
      }
    }
  }
}

return [
  'driver' => getenv('MAIL_DRIVER') ?: 'smtp',
  'host' => getenv('MAIL_HOST') ?: 'smtp.gmail.com',
  'port' => (int)(getenv('MAIL_PORT') ?: 587),
  'username' => getenv('MAIL_USERNAME') ?: '',
  'password' => getenv('MAIL_PASSWORD') ?: '',
  'from_address' => getenv('MAIL_FROM_ADDRESS') ?: 'no-reply@gasku.local',
  'from_name' => getenv('MAIL_FROM_NAME') ?: 'Gasku',
];
