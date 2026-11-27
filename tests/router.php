<?php
if (PHP_SAPI !== 'cli-server') {
    http_response_code(403);
    exit;
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/../public/index.php';
