<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/config.php';


error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
