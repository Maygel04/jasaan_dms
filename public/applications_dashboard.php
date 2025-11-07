<?php
session_start();
require_once __DIR__ . '/../config/config.php';

$pdo = db(); // PDO connection

// ✅ Access Control
if (!isset($_SESSION['user'])) {
    die("❌ You must be logged in to access this page.");
}

// Step 1: Fix existing NULL or invalid statuses
$fixStatus = $pdo->prepare("
    UPDATE applications
    SET status = 'submitted'
    WHERE status IS NULL 
       OR status NOT IN ('submitted','under_review','approved','rejected')
");
$fixStatus->execute();

// Step 2: Update approved applications based on decided_at
$approveApplications = $pdo->prepare("
    UPDATE applications
    SET status = 'approved'
    WHERE decided_at IS NOT NULL
      AND status != 'approved'
");
$approveApplications->execute();

// Step 3: Fetch applications + payment info
$stmt = $pdo->query("
    SELECT 
        a.app_id,
        a.user_id,
        a.project_name,
        a.project_location,
        a.project_type,
        COALESCE(a.status,'submitted') AS app_status,
        a.created_at AS app_created_at,
        a.current_office,
        COALESCE(p.created_at,'-') AS payment_date,
        COALESCE(p.or_number,'-') AS or_number,
        COALESCE(p.amount,0) AS amount_paid,
        COALESCE(p.status,'pending') AS payment_status,
        a.stage,
        a.applicant_name,
        a.applicant_address,
        a.applicant_sex,
        a.decided_by,
        a.decided_at,
        a.current_dept
    FROM applications a
    LEFT JOIN payments p ON a.app_id = p.app_id
    ORDER BY a.created_at DESC
");

$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Application Dashboard</title>
<style>
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ccc; padding: 5px; text-align: left; }
    th { background-color: #f2f2f2; }
    .status-submitted { color: gray; font-weight: bold; }
    .status-under_review { color: orange; font-weight: bold; }
    .status-approved { color: green; font-weight: bold; }
    .status-rejected { color: red; font-weight: bold; }
</style>
</head>
<body>

<body>

<h2>Application Dashboard</h2>

<!-- 🔙 Back to Admin Dashboard Button -->
<div style="margin-bottom: 20px;">
    <a href="admin_dashboard.php" class="btn btn-secondary">⬅ Back to Dashboard</a>
</div>

<table>
<tr>
    <th>App ID</th>
    <th>User ID</th>
    <th>Project Name</th>
    <th>Location</th>
    <th>Type</th>
    <th>Application Status</th>
    <th>Payment Date</th>
    <th>OR Number</th>
    <th>Amount Paid</th>
    <th>Payment Status</th>
    <th>Stage</th>
    <th>Applicant Name</th>
    <th>Address</th>
    <th>Sex</th>
    <th>Decided By</th>
    <th>Decided At</th>
    <th>Current Dept</th>
</tr>


<?php foreach($applications as $app): ?>
<tr>
    <td><?= $app['app_id'] ?></td>
    <td><?= $app['user_id'] ?></td>
    <td><?= $app['project_name'] ?></td>
    <td><?= $app['project_location'] ?></td>
    <td><?= $app['project_type'] ?></td>
    <td class="status-<?= strtolower(str_replace(' ','_',$app['app_status'])) ?>">
        <?= $app['app_status'] ?>
    </td>
    <td><?= $app['payment_date'] ?></td>
    <td><?= $app['or_number'] ?></td>
    <td><?= number_format($app['amount_paid'],2) ?></td>
    <td><?= $app['payment_status'] ?></td>
    <td><?= $app['stage'] ?></td>
    <td><?= $app['applicant_name'] ?></td>
    <td><?= $app['applicant_address'] ?></td>
    <td><?= $app['applicant_sex'] ?></td>
    <td><?= $app['decided_by'] ?></td>
    <td><?= $app['decided_at'] ?></td>
    <td><?= $app['current_dept'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
