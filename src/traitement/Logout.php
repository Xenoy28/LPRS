<?php
require_once __DIR__ . '/../garde.php';
$_SESSION = [];
session_destroy();
header('Location: ../../index.php');
exit;
