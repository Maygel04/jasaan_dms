<?php
session_start();
require_once __DIR__ . '/../config/config.php';

$pdo = db();
$department_role = 'mpdo'; // for MPDO department

// ✅ Access Control
if (!isset($_SESSION['user'])) {
    die("❌ You must be logged in to access this page.");
}

$userRole = $_SESSION['user']['role'];
$can_edit = ($userRole === $department_role);
$readonly = ($userRole === 'admin'); // admin = read-only

// ✅ Save checklist progress (MPDO only)
if ($can_edit && isset($_POST['save_progress'])) {
    $app_id = $_POST['app_id'];
    $assessment_amount = isset($_POST['assessment_amount']) ? $_POST['assessment_amount'] : null;

    $fields = ['mpdo_zoning', 'mpdo_site_plan', 'mpdo_location_map', 'mpdo_lot_ownership'];
    $values = [];
    foreach ($fields as $f) {
        $values[$f] = isset($_POST[$f]) ? 1 : 0;
    }

    $stmt = $pdo->prepare("SELECT * FROM permit_progress WHERE app_id = ?");
    $stmt->execute([$app_id]);
    $exists = $stmt->fetch();

    if ($exists) {
        $sql = "UPDATE permit_progress SET 
            mpdo_zoning=?, mpdo_site_plan=?, mpdo_location_map=?, mpdo_lot_ownership=?, mpdo_assessment_amount=?
            WHERE app_id=?";
        $pdo->prepare($sql)->execute([
            $values['mpdo_zoning'],
            $values['mpdo_site_plan'],
            $values['mpdo_location_map'],
            $values['mpdo_lot_ownership'],
            $assessment_amount,
            $app_id
        ]);
    } else {
        $sql = "INSERT INTO permit_progress 
            (app_id, mpdo_zoning, mpdo_site_plan, mpdo_location_map, mpdo_lot_ownership, mpdo_assessment_amount)
            VALUES (?, ?, ?, ?, ?, ?)";
        $pdo->prepare($sql)->execute([
            $app_id,
            $values['mpdo_zoning'],
            $values['mpdo_site_plan'],
            $values['mpdo_location_map'],
            $values['mpdo_lot_ownership'],
            $assessment_amount
        ]);
    }

    // ✅ Redirect back with success message
    header("Location: mpdo_dashboard.php?success=1&amount=" . urlencode($assessment_amount));
    exit;
}

// ✅ Fetch applications
$stmt = $pdo->query("
    SELECT a.app_id, a.project_name, a.status, a.created_at,
           CONCAT(u.first_name, ' ', u.last_name) AS full_name
    FROM applications a
    JOIN users u ON a.user_id = u.user_id
    ORDER BY a.created_at DESC
");
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>📋 MPDO Checklist Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<style>
body { background: #f8f9fa; }
.card { border-radius: 10px; }
.table thead th { background-color: #f1f1f1; }
.file-list a { text-decoration: none; color: #007bff; }
.file-list a:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="container mt-4">
    <h2 class="text-warning">📋 MPDO Checklist Dashboard</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success mt-3">
            ✅ Assessment saved successfully!<br>
            Amount: ₱<?= htmlspecialchars($_GET['amount'] ?? '') ?>
        </div>
    <?php endif; ?>

    <div class="mb-3">
        <a href="track.php" class="btn btn-dark">⬅ Back to Dashboard</a>
    </div>

    <?php foreach ($applications as $app): ?>
        <?php
        $stmt2 = $pdo->prepare("SELECT * FROM permit_progress WHERE app_id = ?");
        $stmt2->execute([$app['app_id']]);
        $progress = $stmt2->fetch(PDO::FETCH_ASSOC);

        $stmt3 = $pdo->prepare("
            SELECT b.requirement_name, b.file_path, b.remarks
            FROM building_permit_requirements b
            JOIN permit_submissions ps ON ps.id = b.submission_id
            WHERE ps.app_id = ?
        ");
        $stmt3->execute([$app['app_id']]);
        $files = $stmt3->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title text-primary">Application #<?= htmlspecialchars($app['app_id']) ?></h5>
                <p><b>Applicant:</b> <?= htmlspecialchars($app['full_name']) ?></p>
                <p><b>Project:</b> <?= htmlspecialchars($app['project_name']) ?></p>

                <form method="post" class="mpdo-form">
                    <input type="hidden" name="app_id" value="<?= $app['app_id'] ?>">

                    <table class="table table-bordered mt-3">
                        <thead class="table-secondary">
                            <tr><th>Requirement</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Zoning Clearance</td><td><input type="checkbox" name="mpdo_zoning" <?= !empty($progress['mpdo_zoning']) ? 'checked' : '' ?> <?= $readonly ? 'disabled' : '' ?>></td></tr>
                            <tr><td>Site Development Plan</td><td><input type="checkbox" name="mpdo_site_plan" <?= !empty($progress['mpdo_site_plan']) ? 'checked' : '' ?> <?= $readonly ? 'disabled' : '' ?>></td></tr>
                            <tr><td>Location Map</td><td><input type="checkbox" name="mpdo_location_map" <?= !empty($progress['mpdo_location_map']) ? 'checked' : '' ?> <?= $readonly ? 'disabled' : '' ?>></td></tr>
                            <tr><td>Lot Ownership Document</td><td><input type="checkbox" name="mpdo_lot_ownership" <?= !empty($progress['mpdo_lot_ownership']) ? 'checked' : '' ?> <?= $readonly ? 'disabled' : '' ?>></td></tr>
                        </tbody>
                    </table>

                    <?php if (!empty($progress['mpdo_assessment_amount'])): ?>
                        <p><strong>Assessment Fee:</strong> ₱<?= htmlspecialchars($progress['mpdo_assessment_amount']) ?></p>
                    <?php endif; ?>

                    <?php if ($can_edit): ?>
                        <button type="submit" name="save_progress" class="btn btn-success">💾 Save Progress</button>
                    <?php else: ?>
                        <div class="text-muted">🔒 Read-only view</div>
                    <?php endif; ?>
                </form>

                <h6 class="mt-4 text-secondary">📎 Uploaded Files</h6>
                <?php if ($files): ?>
                    <ul class="file-list">
                        <?php foreach ($files as $file): ?>
                            <li>
                                <?= htmlspecialchars($file['requirement_name']) ?> – 
                                <a href="../<?= htmlspecialchars($file['file_path']) ?>" target="_blank">View File</a>
                                <?php if (!empty($file['remarks'])): ?>
                                    <small class="text-muted">(<?= htmlspecialchars($file['remarks']) ?>)</small>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted">No files uploaded for this application.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- ✅ Bootstrap Modal for Amount Input -->
<div class="modal fade" id="assessmentModal" tabindex="-1" aria-labelledby="assessmentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="assessmentModalLabel">Enter Assessment Fee</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <label class="form-label">Total Amount (₱)</label>
        <input type="text" class="form-control" id="assessmentInput" placeholder="Enter amount" inputmode="decimal" pattern="[0-9]*[.,]?[0-9]*">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveAssessmentBtn">Save Assessment</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentForm = null;
const modal = new bootstrap.Modal(document.getElementById('assessmentModal'));
const amountInput = document.getElementById('assessmentInput');
const saveBtn = document.getElementById('saveAssessmentBtn');

document.querySelectorAll('.mpdo-form').forEach(form => {
    form.addEventListener('submit', e => {
        const checkboxes = form.querySelectorAll('input[type="checkbox"]');
        const checked = form.querySelectorAll('input[type="checkbox"]:checked');
        if (checkboxes.length === checked.length) {
            e.preventDefault();
            currentForm = form;
            amountInput.value = '';
            modal.show();
        }
    });
});

saveBtn.addEventListener('click', () => {
    const amount = amountInput.value.trim();
    if (amount === '' || isNaN(amount)) {
        alert('⚠️ Please enter a valid number.');
        return;
    }
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'assessment_amount';
    input.value = amount;
    currentForm.appendChild(input);
    modal.hide();
    currentForm.submit();
});
</script>
</body>
</html>
