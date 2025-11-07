<?php
session_start();
require_once __DIR__ . '/../config/config.php';

// Make sure user is logged in
if (!isset($_SESSION['user'])) {
    $_SESSION['error'] = "⚠️ Please login first.";
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file_id    = $_POST['file_id'] ?? null;
    $app_id     = $_POST['app_id'] ?? null;
    $department = $_SESSION['role'] ?? null;   // role of dept user
    $remarks    = trim($_POST['remarks'] ?? '');
    $status     = $_POST['status'] ?? null;

    if ($file_id && $app_id && $department && $status) {
        try {
            $pdo = db();

            // Insert new remark
            $stmt = $pdo->prepare("INSERT INTO remarks (app_id, file_id, department, sender_type, message, created_at) 
                                   VALUES (?, ?, ?, 'dept', ?, NOW())");
            $stmt->execute([$app_id, $file_id, $department, $remarks]);

            // Optionally, update the latest status for tracking in files table
            $stmt2 = $pdo->prepare("UPDATE files SET status = ? WHERE file_id = ?");
            $stmt2->execute([$status, $file_id]);

            $_SESSION['success'] = "✅ Your remarks and status have been submitted.";
        } catch (Exception $e) {
            $_SESSION['error'] = "❌ Database error: " . $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "❌ Missing required fields.";
    }

    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'track.php'));
    exit;
} else {
    $_SESSION['error'] = "⚠️ Invalid request.";
    header("Location: track.php");
    exit;
}
