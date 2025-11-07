<?php
session_start();
require_once __DIR__ . '/../config/config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['First_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($name && $email) {
        try {
            $pdo = db();

            if (!empty($password)) {
                // update with password
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, password_hash=? WHERE user_id=?");
                $stmt->execute([$name, $email, $hash, $user['id']]);
            } else {
                // update without password
                $stmt = $pdo->prepare("UPDATE users SET name=?, email=? WHERE user_id=?");
                $stmt->execute([$name, $email, $user['id']]);
            }

            // update session info
            $_SESSION['user']['name'] = $name;
            $_SESSION['user']['email'] = $email;

            $success = "✅ Profile updated successfully!";
        } catch (Exception $e) {
            $error = "❌ Error: " . $e->getMessage();
        }
    } else {
        $error = "⚠️ Name and Email are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile - Jasaan DMS</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <a class="navbar-brand" href="dashboard.php"> DMS</a>
      <div class="ms-auto">
        <a class="btn btn-light btn-sm" href="logout.php">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container mt-4">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow rounded-3">
          <div class="card-body">
            <h3 class="card-title text-center mb-4">👤 My Profile</h3>

            <?php if (!empty($success)): ?>
              <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
              <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="post">
              <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" 
                       value="<?= htmlspecialchars($user['name']) ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" 
                       value="<?= htmlspecialchars($user['email']) ?>" required>
              </div>
              <div class="mb-3">
                <label class="form-label">New Password (leave blank to keep current)</label>
                <input type="password" name="password" class="form-control">
              </div>
              <button type="submit" class="btn btn-success w-100">Update Profile</button>
            </form>

            <p class="text-center mt-3">
              <a href="dashboard.php" class="btn btn-link">⬅ Back to Dashboard</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
