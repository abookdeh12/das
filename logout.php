<?php
require_once __DIR__ . '/config/app_config.php';
session_destroy();
redirect(LOGIN_URL);
?>

