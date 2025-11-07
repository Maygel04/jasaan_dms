<?php 
session_start();
require_once __DIR__ . '/../config/config.php';

// ✅ Only admin can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$pdo = db();
$search = $_GET['search'] ?? '';

// ✅ Build query with search
$query = "SELECT a.*, u.first_name AS applicant_first_name, u.email, u.role 
          FROM applications a
          JOIN users u ON a.user_id = u.user_id
          WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (u.first_name LIKE ? OR u.email LIKE ? OR a.project_name LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%"];
}

$query .= " ORDER BY a.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$apps = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel - Jasaan DMS</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
    <div class="ms-auto">
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="card shadow">
    <div class="card-body">
      <h3 class="card-title mb-3">📂 Manage Applications</h3>

      <!-- 🔍 Search Bar -->
      <form method="get" class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" 
               placeholder="Search by first name, email, project..." 
               value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">🔍 Search</button>
      </form>

      <!-- 🏢 Offices Button (readonly view) -->
      <div class="mb-4">
        <button class="btn btn-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#officeList">
          🏢 View Offices (Read-Only)
        </button>
        <div id="officeList" class="collapse mt-3">
          <div class="list-group">
            <a href="meo_dashboard.php?readonly=1" class="list-group-item list-group-item-action">MEO</a>
            <a href="mpdo_dashboard.php?readonly=1" class="list-group-item list-group-item-action">MPDO</a>
            <a href="bfp_dashboard.php?readonly=1" class="list-group-item list-group-item-action">BFP</a>
            <a href="final_meo_dashboard.php?readonly=1" class="list-group-item list-group-item-action">FINAL MEO</a>
            <a href="cashier_dashboard.php?readonly=1" class="list-group-item list-group-item-action">CASHIER</a>
          </div>
        </div>
      </div>

      <!-- Results -->
      <?php if (empty($apps)): ?>
        <div class="alert alert-warning">No applications found.</div>
      <?php else: ?>
        <table class="table table-bordered table-hover">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Applicant</th>
              <th>Email</th>
              <th>Role</th>
              <th>Project</th>
              <th>Location</th>
              <th>Type</th>
              <th>Status</th>
              <th>Submitted</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($apps as $i => $app): ?>
            <tr>
              <td><?= $i+1 ?></td>
              <td><?= htmlspecialchars($app['applicant_first_name']) ?></td>
              <td><?= htmlspecialchars($app['email']) ?></td>
              <td><span class="badge bg-info"><?= strtoupper($app['role']) ?></span></td>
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
              <td><?= date("M d, Y h:i A", strtotime($app['created_at'])) ?></td>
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
