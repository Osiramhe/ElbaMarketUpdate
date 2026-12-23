<?php
// Include at the very top of every admin page: only signed-in administrators get past here.
require_once __DIR__ . '/../../security.php';
start_secure_session();
if (!isset($_SESSION['AdminId'])) {
    header('Location: ../pages/login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
}
