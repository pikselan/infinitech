<?php

declare(strict_types=1);

define('APP_NAME', 'infinitech');
define('APP_URL', rtrim(getenv('APP_URL') ?: 'https://infinitech.my.id', '/'));
define('APP_TIMEZONE', getenv('APP_TIMEZONE') ?: 'Asia/Jakarta');
define('UPLOAD_DIR', dirname(__DIR__) . '/public/uploads');
define('UPLOAD_URL', '/uploads');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);
