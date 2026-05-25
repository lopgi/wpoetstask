<?php
// DB credentials - change if your XAMPP setup differs
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wpoets_task');

define('SITE_TITLE', 'WPoets Task');
define('BASE_URL', '/task');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', BASE_URL . '/assets/uploads/');

date_default_timezone_set('Asia/Kolkata');
