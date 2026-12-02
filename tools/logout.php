<?php
require_once __DIR__ . '/bootstrap.php';

session_start();
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;