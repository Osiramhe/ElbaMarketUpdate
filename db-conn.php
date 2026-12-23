<?php
// Credentials come from the environment or .env (see .env.example). Never put them in this file.
require_once __DIR__ . '/security.php';

$conn = db_connect();
$connProduce = $conn;
