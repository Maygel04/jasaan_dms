<?php
session_start();
require_once __DIR__ . '/../config/config.php';

$pdo = db();
$department_role = 'menro';
$readonly = isset($_GET['readonly']) && $_GET['readonly'] == 1;

// ✅ Access Control
if (!isset($_SESSION['user'])) {
    die("❌ You must be logged in to access this page.");
}

if ($_SESSION['user']['role'] === $department_role) {
    $can_edit = true;
} elseif ($_SESSION['user']['role'] === 'admin' && $readonly) {
    $can_edit = false;
} else {
    die("❌ Access denied.");
}

// ✅ Handle new department remark (chat message)
if ($can_edit && isset($_POST['new_remark']) && isset($_POST['file_id']) && isset($_POST['app_id'])) {
    $file_id = $_POST['file_id'];
    $app_id = $_POST['app_id'];
    $message = trim($_POST['new_remark']);

    if (!empty($message)) {
        $stmt = $pdo->prepare("
            INSERT INTO remarks_history (app_id, file_id, department, sender_type, message) 
            VALUES (?, ?, ?, 'dept', ?)
        ");
        $stmt->execute([$app_id, $file_id, $department_role, $message]);
    }

    header("Location: menro_dashboard.php?success=1");
    exit;
}

// ✅ Approve or Reject file
if ($can_edit && isset($_POST['action']) && isset($_POST['file_id']) && isset($_POST['app_id'])) {
    $file_id = $_POST['file_id'];
    $app_id  = $_POST['app_id'];
    $action  = $_POST['action'];

    $status = ($action === 'approve') ? 'approved' : 'rejected';

    // Update file status
    $stmt = $pdo->prepare("UPDATE application_files SET status = ? WHERE file_id = ?");
    $stmt->execute([$status, $file_id]);

    // ✅ Update main application status also
    $stmt2 = $pdo->prepare("UPDATE applications SET status = ? WHERE app_id = ?");
    $stmt2->execute([$status, $app_id]);

    header("Location: menro_dashboard.php?success=1");
    exit;
}

// ✅ Search feature
$search = $_GET['search'] ?? '';
$searchQuery = "";
$params = [$department_role];

if (!empty($search)) {
    $searchQuery = " AND (
        a.app_id LIKE ? OR 
        a.project_name LIKE ? OR 
        u.first_name LIKE ? OR 
        u.last_name LIKE ? OR 
        u.email LIKE ?
    )";
    $params = array_merge([$department_role], array_fill(0, 5, "%$search%"));
}

// ✅ Fetch Applications for MENRO
$stmt = $pdo->prepare("
    SELECT a.app_id, a.project_name, a.status, a.created_at,
           CONCAT(u.first_name, ' ', u.last_name) AS full_name, u.email
    FROM applications a
    JOIN users u ON a.user_id = u.user_id
    WHERE EXISTS (
        SELECT 1 FROM application_files f
        JOIN requirements r ON f.requirement_id = r.requirement_id
        WHERE f.app_id = a.app_id AND r.dept = ?
    )
    $searchQuery
    ORDER BY a.created_at DESC
");
$stmt->execute($params);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>🌳 MENRO Dashboard (Chat Remarks)</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<style>
.chat-box {
    max-height: 200px;
    overflow-y: auto;
    background: #f8f9fa;
    border: 1px solid #ddd;
    padding: 10px;
    border-radius: 5px;
}
.chat-msg {
    margin-bottom: 8px;
    padding: 6px 10px;
    border-radius: 10px;
    display: inline-block;
    max-width: 80%;
}
.chat-dept { background: #e2e3e5; float: left; clear: both; }
.chat-applicant { background: #d1e7dd; float: right; clear: both; }
.chat-time {
    display: block;
    font-size: 0.75rem;
    color: #888;
    margin-top: 3px;
}
</style>
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="text-warning">🌳 MENRO Dashboard <?= !$can_edit ? "(Read-Only)" : "" ?></h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success mt-2">✅ Action saved successfully!</div>
    <?php endif; ?>

    <?php if ($readonly): ?>
        <div class="mb-3">
            <a href="admin_dashboard.php" class="btn btn-dark">⬅ Back to Admin Dashboard</a>
        </div>
    <?php endif; ?>

    <!-- 🔍 Search Bar -->
    <form method="get" class="mb-3 d-flex gap-2">
        <input type="hidden" name="readonly" value="<?= $readonly ? 1 : 0 ?>">
        <input type="text" name="search" class="form-control" placeholder="Search by ID, name, project, or email..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary">Search</button>
        <?php if (!empty($search)): ?>
            <a href="MENRO.php<?= $readonly ? '?readonly=1' : '' ?>" class="btn btn-secondary">Reset</a>
        <?php endif; ?>
    </form>

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Application ID</th>
                <th>Applicant</th>
                <th>Project</th>
                <th>Status</th>
                <th>MENRO Files & Remarks</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($applications as $app): ?>
            <tr>
                <td><?= $app['app_id'] ?></td>
                <td><?= htmlspecialchars($app['full_name']) ?><br><small><?= htmlspecialchars($app['email']) ?></small></td>
                <td><?= htmlspecialchars($app['project_name']) ?></td>
                <td><?= strtoupper($app['status']) ?></td>
                <td>
                    <?php
                    // ✅ Files for MENRO
                    $stmtFiles = $pdo->prepare("
                        SELECT f.file_id, f.file_path, f.status, r.requirement_name
                        FROM application_files f
                        JOIN requirements r ON f.requirement_id = r.requirement_id
                        WHERE f.app_id = ? AND r.dept = ?
                    ");
                    $stmtFiles->execute([$app['app_id'], $department_role]);
                    $files = $stmtFiles->fetchAll(PDO::FETCH_ASSOC);

                    if ($files):
                        foreach ($files as $file):
                    ?>
                    <div class="mb-3 p-2 border rounded bg-white">
                        <b><a href="uploads/<?= htmlspecialchars($file['file_path']) ?>" target="_blank">
                            <?= htmlspecialchars($file['requirement_name']) ?>
                        </a></b> 
                        <span class="badge bg-secondary"><?= ucfirst($file['status']) ?></span>

                        <!-- 📝 Chat Box -->
                        <div class="chat-box mt-2 clearfix">
                            <?php
                            $stmtChat = $pdo->prepare("
                                SELECT sender_type, message, created_at 
                                FROM remarks_history
                                WHERE file_id = ?
                                ORDER BY created_at ASC
                            ");
                            $stmtChat->execute([$file['file_id']]);
                            $chats = $stmtChat->fetchAll(PDO::FETCH_ASSOC);

                            if ($chats):
                                foreach ($chats as $chat):
                                    $cls = ($chat['sender_type'] === 'dept') ? 'chat-dept' : 'chat-applicant';
                            ?>
                            <div class="chat-msg <?= $cls ?>">
                                <?= nl2br(htmlspecialchars($chat['message'])) ?>
                                <span class="chat-time"><?= date("M d, Y h:i A", strtotime($chat['created_at'])) ?></span>
                            </div>
                            <?php endforeach; else: ?>
                                <div class="text-muted">No remarks yet.</div>
                            <?php endif; ?>
                        </div>

                        <?php if ($can_edit): ?>
                        <!-- ➕ Add New Remark -->
                        <form method="post" class="mt-2 d-flex gap-2">
                            <input type="hidden" name="app_id" value="<?= $app['app_id'] ?>">
                            <input type="hidden" name="file_id" value="<?= $file['file_id'] ?>">
                            <input type="text" name="new_remark" class="form-control" placeholder="Type a remark..." required>
                            <button class="btn btn-primary btn-sm">Send</button>
                        </form>

                        <!-- ✅ Approve / ❌ Disapprove -->
                        <?php if ($file['status'] === 'pending'): ?>
                        <form method="post" class="mt-2 d-flex gap-2">
                            <input type="hidden" name="app_id" value="<?= $app['app_id'] ?>">
                            <input type="hidden" name="file_id" value="<?= $file['file_id'] ?>">
                            <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">✅ Approve</button>
                            <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">❌ Disapprove</button>
                        </form>
                        <?php else: ?>
                        <div class="mt-2">
                            <?php if ($file['status'] === 'approved'): ?>
                                <span class="badge bg-success">Already Approved</span>
                            <?php elseif ($file['status'] === 'rejected'): ?>
                                <span class="badge bg-danger">Already Disapproved</span>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <?php
                        endforeach;
                    else:
                        echo "No MENRO files.";
                    endif;
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
