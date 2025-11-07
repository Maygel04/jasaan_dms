<?php 
require_once __DIR__ . '/../config/config.php';

$success = $error = "";

// ✅ Password strength checker
function isStrongPassword($password) {
    return preg_match('/[A-Z]/', $password) &&    // at least one uppercase
           preg_match('/[a-z]/', $password) &&    // at least one lowercase
           preg_match('/[0-9]/', $password) &&    // at least one number
           preg_match('/[\W]/', $password) &&     // at least one special char
           strlen($password) >= 8;                // minimum length 8
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $password   = $_POST['password'];
    $role       = $_POST['role'];

    if ($first_name && $last_name && $email && $password && $role) {
        if (!isStrongPassword($password)) {
            $error = "❌ Password must be at least 8 characters long, include uppercase, lowercase, number, and special character.";
        } else {
            try {
                $pdo = db();

                // ✅ Check if office role already exists (except for applicant)
                if ($role !== 'applicant') {
                    $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE role = ?");
                    $check->execute([$role]);
                    $count = $check->fetchColumn();

                    if ($count > 0) {
                        throw new Exception("❌ Only one account is allowed for role: " . strtoupper($role));
                    }
                }

                // ✅ Check if email already exists
                $checkEmail = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
                $checkEmail->execute([$email]);
                if ($checkEmail->fetchColumn() > 0) {
                    throw new Exception("❌ Email already exists. Please use another.");
                }

                // ✅ Insert new user
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (first_name,last_name,email,password_hash,role,status,created_at)
                                       VALUES (?,?,?,?,?,?,NOW())");
                $stmt->execute([$first_name, $last_name, $email, $hash, $role, 'active']);

                $success = "✅ User registered successfully as " . strtoupper($role) . "! <a href='login.php'>Go to Login</a>";

            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    } else {
        $error = "❌ All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - Jasaan MEO DMS</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <style>
    .valid { color: green; }
    .invalid { color: red; }
  </style>
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height:100vh;">

  <div class="card shadow rounded-4" style="width: 420px;">
    <div class="card-body">
      <h3 class="card-title text-center mb-4 text-success">Register User</h3>

      <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
      <?php endif; ?>
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>

      <form method="post">
        <div class="mb-3">
          <label class="form-label">First Name</label>
          <input type="text" name="first_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Last Name</label>
          <input type="text" name="last_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" id="password" name="password" class="form-control" required>
          <ul class="small mt-2">
            <li id="length" class="invalid">At least 8 characters</li>
            <li id="upper" class="invalid">At least 1 uppercase letter</li>
            <li id="lower" class="invalid">At least 1 lowercase letter</li>
            <li id="number" class="invalid">At least 1 number</li>
            <li id="special" class="invalid">At least 1 special character (!@#$%^&amp;*)</li>
          </ul>
        </div>
        <div class="mb-3">
          <label class="form-label">Role</label>
          <select name="role" class="form-select" required>
            <option value="">-- Select Role --</option>
            <option value="admin">SYSTEM ADMIN</option>
            <option value="meo">MEO (Municipal Engineering Office)</option>
            <option value="mpdo">MPDO (Municipal Planning & Dev. Office)</option>
            <option value="bfp">BFP (Bureau of Fire Protection)</option>
            <option value="final_meo">FINAL MEO (Final MEO)</option>
            <option value="cashier">CASHIER (Cashier - Payment)</option>
            <option value="applicant">APPLICANT/CITIZEN</option>
            <option value="mayor">mayor (Cashier - Payment)</option>
          </select>
        </div>
        <button type="submit" class="btn btn-success w-100">Register</button>
      </form>

      <p class="text-center mt-3 small text-muted">
        &copy; <?= date("Y") ?> Municipality of Jasaan
      </p>
    </div>
  </div>

  <script>
    const password = document.getElementById('password');
    const checks = {
      length: /.{8,}/,
      upper: /[A-Z]/,
      lower: /[a-z]/,
      number: /[0-9]/,
      special: /[\W]/
    };

    password.addEventListener('input', () => {
      for (const id in checks) {
        const el = document.getElementById(id);
        if (checks[id].test(password.value)) {
          el.classList.remove('invalid');
          el.classList.add('valid');
        } else {
          el.classList.remove('valid');
          el.classList.add('invalid');
        }
      }
    });
  </script>
</body>
</html>
