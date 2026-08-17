<?php
declare(strict_types=1);

session_start();

define('APP_NAME', 'Digital Library 22');
define('BASE_URL', '/Digital_Library_22');

date_default_timezone_set('Asia/Kathmandu');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../includes/functions.php';
