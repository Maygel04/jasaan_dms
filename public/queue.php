<?php
session_start();
require_once __DIR__ . '/../config/config.php';

// Only staff can access (MEO, MPDO, RHU, MENRO, MTO, Mayor)
if (!isset($_SESSION['user']) || in_array($_SESSION['user']['role'], ['user','admin'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$role = strtolower($user['role']); // normalize role to lowercase
$success = $error = "";

// Handle update/forward
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['app_id'], $_POST['status'])) {
    try {
        $pdo = db();

        if ($_POST['status'] === 'forward') {
            // Workflow order
            $workflow = ['meo', 'mpdo', 'rhu', 'menro', 'mto', 'mayor'];
            $currentIndex = array_search($role, $workflow);
            $nextOffice = $workflow[$currentIndex + 1] ?? 'mayor';

            $stmt = $pdo->prepare("UPDATE applications SET current_office = ?, status = 'submitted' WHERE app_id = ?");
            $stmt->execute([$nextOffice, $_POST['app_id']]);

            $success = "📤 Application forwarded to " . strtoupper($nextOffice);
        } else {
            $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE app_id = ?");
            $stmt->execute([$_POST['status'], $_POST['app_id']]);

            $success = "✅ Application updated successfully!";
        }
    } catch (Exception $e) {
        $error = "❌ Database error: " . $e->getMessage();
    }
}

// Fetch applications assigned to this office only
try {
    $pdo = db();
    $stmt = $pdo->prepare("SELECT a.*, u.name AS applicant_name, u.email 
                           FROM applications a
                           JOIN users u ON a.user_id = u.user_id
                           WHERE a.current_office = ?
                           ORDER BY a.created_at DESC");
    $stmt->execute([$role]);
    $apps = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "❌ Database error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Application Queue - <?= strtoupper($role) ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="dashboard.php">MEO DMS - <?= strtoupper($role) ?></a>
      <div class="ms-auto">
        <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <div class="card shadow">
      <div class="card-body">
        <h3 class="card-title">📑 Application Queue (<?= strtoupper($role) ?>)</h3>

        <?php if (!empty($success)): ?>
          <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <?php if (empty($apps)): ?>
          <p class="text-muted">No applications found for <?= strtoupper($role) ?>.</p>
        <?php else: ?>
          <table class="table table-bordered table-hover">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Applicant</th>
                <th>Project</th>
                <th>Location</th>
                <th>Type</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($apps as $i => $app): ?>
              <tr>
                <td><?= $i+1 ?></td>
                <td>
                  <?= htmlspecialchars($app['applicant_name']) ?><br>
                  <small class="text-muted"><?= $app['email'] ?></small>
                </td>
                <td><?= htmlspecialchars($app['project_name']) ?></td>
                <td><?= htmlspecialchars($app['project_location']) ?></td>
                <td><?= htmlspecialchars($app['project_type']) ?></td>
                <td>
                  <span class="badge bg-<?php 
                    echo match($app['status']) {
                        'submitted' => 'secondary',
                        'under_review' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'dark'
                    };
                  ?>"><?= $app['status'] ?></span>
                </td>
                <td>
                  <form method="post" class="d-flex gap-1">
                    <input type="hidden" name="app_id" value="<?= $app['app_id'] ?>">
                    <select name="status" class="form-select form-select-sm" required>
                      <option value="">-- Select --</option>
                      <option value="under_review">Under Review</option>
                      <option value="approved">Approved</option>
                      <option value="rejected">Rejected</option>
                      <?php if ($role !== 'mayor'): ?>
                        <option value="forward">Forward to Next Office</option>
                      <?php endif; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Update</button>
                  </form>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
