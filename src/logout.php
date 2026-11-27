<?php
require_once __DIR__ . '/security.php';
session_destroy();
header('Location: index.php');
exit();