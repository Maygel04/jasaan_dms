<?php
require_once __DIR__ . '/../config/config.php';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'])) {
    $app_id = $_POST['app_id'];

    $stmt = $pdo->prepare("UPDATE permit_progress SET mpdo_payment_status = 'paid' WHERE app_id = ?");
    $stmt->execute([$app_id]);

    echo "OK";
}
?>
