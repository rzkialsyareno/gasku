<?php
return [
  'name' => getenv('APP_NAME') ?: 'Gasku',
  'env' => getenv('APP_ENV') ?: 'local',
  'debug' => (getenv('APP_DEBUG') ?: 'true') === 'true',
  'url' => getenv('APP_URL') ?: 'https://gasku.whoisrzki.id/',
  'timezone' => getenv('TIMEZONE') ?: 'Asia/Jakarta',
];
