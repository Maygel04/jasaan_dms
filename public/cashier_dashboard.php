<?php
session_start();
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'cashier') {
    die("❌ You must be logged in as MTO to access this page.");
}

$pdo = db();

// Handle verification action
if (isset($_POST['verify_payment']) && isset($_POST['app_id'])) {
    $app_id = (int)$_POST['app_id'];
    $action = $_POST['action']; // 'approve' or 'reject'
    $remarks = trim($_POST['remarks']);

    if ($action === 'approve') {
        // Mark paid and forward to next dept (mayor)
        $stmt = $pdo->prepare("
            UPDATE applications
            SET payment_status = 'paid', status = 'approved', current_dept = 'mayor'
            WHERE app_id = ?
        ");
        $stmt->execute([$app_id]);
    } else {  // reject
        $stmt = $pdo->prepare("
            UPDATE applications
            SET payment_status = 'failed', status = 'rejected'
            WHERE app_id = ?
        ");
        $stmt->execute([$app_id]);
    }

    // Insert payment remarks into application_history (optional)
    $stmt2 = $pdo->prepare("
        INSERT INTO application_history (app_id, dept, remarks, changed_at)
        VALUES (?, 'cashier', ?, NOW())
    ");
    $stmt2->execute([$app_id, $remarks]);

    header("Location: cashier_dashboard.php?verified=1");
    exit;
}

// Fetch applications at MTO stage
$stmt = $pdo->prepare("
    SELECT a.app_id, a.project_name, a.status, a.current_dept, a.payment_status,
           a.payment_reference, a.payment_receipt, a.payment_amount,
           CONCAT(u.first_name, ' ', u.last_name) AS full_name,
           u.email
    FROM applications a
    JOIN users u ON a.user_id = u.user_id
    WHERE a.current_dept = 'cashier'
    ORDER BY a.created_at DESC
");
$stmt->execute();
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MTO Payment Verification Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="text-primary">💵 MTO – Payment Verification</h2>

  <?php if (isset($_GET['verified'])): ?>
    <div class="alert alert-success">✅ Payment verification updated!</div>
  <?php endif; ?>

  <table class="table table-bordered mt-3">
    <thead class="table-dark">
      <tr>
        <th>App ID</th>
        <th>Applicant</th>
        <th>Email</th>
        <th>Project</th>
        <th>Amount</th>
        <th>Ref #</th>
        <th>Receipt</th>
        <th>Payment Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($applications as $app): ?>
      <tr>
        <td><?= $app['app_id'] ?></td>
        <td><?= htmlspecialchars($app['full_name']) ?></td>
        <td><?= htmlspecialchars($app['email']) ?></td>
        <td><?= htmlspecialchars($app['project_name']) ?></td>
        <td><?= number_format($app['payment_amount'],2) ?></td>
        <td><?= htmlspecialchars($app['payment_reference']) ?></td>
        <td>
          <?php if ($app['payment_receipt']): ?>
            <a href="uploads/payments/<?= htmlspecialchars($app['payment_receipt']) ?>" target="_blank">View Receipt</a>
          <?php else: ?>
            — 
          <?php endif; ?>
        </td>
        <td><?= strtoupper($app['payment_status']) ?></td>
        <td>
          <?php if ($app['payment_status'] === 'pending'): ?>
            <form method="post">
              <input type="hidden" name="app_id" value="<?= $app['app_id'] ?>">
              <div class="mb-2">
                <textarea name="remarks" class="form-control form-control-sm" placeholder="Enter remarks..."></textarea>
              </div>
              <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">Approve Payment</button>
              <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject Payment</button>
              <input type="hidden" name="verify_payment" value="1">
            </form>
          <?php else: ?>
            —
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p><a href="cashier_dashboard.php" class="btn btn-secondary">Back to Dashboard</a></p>
</div>
</body>
</html>
