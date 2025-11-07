<?php
session_start();
require_once __DIR__ . '/../config/config.php';

// ✅ Only allow applicant role
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'applicant') {
    header("Location: login.php");
    exit;
}

$pdo = db();
$user = $_SESSION['user'];
$user_id = $user['user_id'];

// ✅ Check if user already has an application
$stmt = $pdo->prepare("SELECT COUNT(*) FROM applications WHERE user_id = ?");
$stmt->execute([$user_id]);
$hasApplication = $stmt->fetchColumn() > 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Applicant Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <script>
    function showSuccessAndRedirect() {
      alert("✅ Application submitted successfully!");
      window.location.href = "track.php";
    }
  </script>
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
  <span class="navbar-brand">📝 Applicant Dashboard</span>
  <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
</nav>
<div class="container mt-4">

  <h3>Welcome, <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>!</h3>
  <p>You are logged in as <b><?= strtoupper($user['role']) ?></b>.</p>

  <div class="d-grid gap-2 mt-3">
    <?php if (isset($_GET['success'])): ?>
      <!-- ✅ Show success alert only if redirected with success -->
      <script>showSuccessAndRedirect();</script>

    <?php elseif (!$hasApplication): ?>
      <!-- ✅ If no application yet, show apply button -->
      <a href="apply.php" class="btn btn-primary">📝 Apply for Building Permit</a>
       <a href="renewal.php" class="btn btn-primary">📝 Apply for Renewal Permit</a>

    <?php else: ?>
      <!-- ✅ If already has an application, only show track button -->
      <a href="track.php" class="btn btn-info">🔍 Track Application</a>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
