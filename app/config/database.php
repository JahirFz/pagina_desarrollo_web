<?php

return [
    'host' => 'localhost',
    'database' => getenv('PAPELERIA_DB_NAME') ?: 'papeleria_db',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];
