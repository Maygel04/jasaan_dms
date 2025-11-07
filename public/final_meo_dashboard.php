<?php

$conn = mysqli_connect("localhost", "root", "", "jasaan_dms");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Update checklist when checkbox toggled
if (isset($_POST['update_checklist'])) {
    $id = $_POST['id'];
    $is_checked = $_POST['is_checked'] == '1' ? 1 : 0;
    $update = "UPDATE checklists SET is_checked = $is_checked WHERE id = $id";
    mysqli_query($conn, $update);
}

// Get all checklist items from all offices
$query = "
    SELECT id, checklist_name, is_checked, office_id 
    FROM checklists 
    ORDER BY office_id ASC, id ASC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Final MEO Consolidated Checklist</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f8fafc;
    margin: 40px;
}
h1 {
    text-align: center;
    color: #0d6efd;
}
.table-container {
    width: 80%;
    margin: 0 auto;
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}
th {
    background: #e9f2ff;
    color: #003366;
    text-align: left;
}
tr:nth-child(even) {
    background: #f9f9f9;
}
form {
    display: inline;
}
input[type="checkbox"] {
    transform: scale(1.3);
    cursor: pointer;
}
.office-label {
    font-weight: bold;
    color: #0d6efd;
}
.back-link {
    display: block;
    text-align: center;
    margin-top: 20px;
}
button {
    background: #007bff;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    cursor: pointer;
}
button:hover {
    background: #0056b3;
}
</style>
</head>
<body>

<h1>🏗️ Final MEO Consolidated Checklist</h1>
<div class="table-container">
<table>
<tr>
    <th>#</th>
    <th>Office</th>
    <th>Checklist Item</th>
    <th>Status</th>
</tr>

<?php 
$counter = 1;
while ($row = mysqli_fetch_assoc($result)) { 
?>
<tr>
    <td><?php echo $counter++; ?></td>
    <td class="office-label">
    <?php
        switch ($row['office_id']) {
            case 1: echo "MPDO"; break;
            case 2: echo "MEO"; break;
            case 3: echo "BFP"; break;
            case 4: echo "Final MEO"; break;
            default: echo "Unknown Office";
        }
    ?>
</td>

    <td><?php echo htmlspecialchars($row['checklist_name']); ?></td>
    <td>
        <form method="POST">
            <input type="hidden" name="update_checklist" value="1">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="hidden" name="is_checked" value="<?php echo $row['is_checked'] ? 0 : 1; ?>">
            <input type="checkbox" <?php if ($row['is_checked']) echo 'checked'; ?> onchange="this.form.submit()">
        </form>
    </td>
</tr>
<?php } ?>

</table>
</div>

<a class="back-link" href="track.php">← Back to Tracker</a>

</body>
</html>
