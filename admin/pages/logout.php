<?php
require_once __DIR__ . '/../../security.php';
start_secure_session();
$_SESSION = array();
session_destroy();

header("Location: login.php");
exit;
