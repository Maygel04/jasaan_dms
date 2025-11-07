<?php
$conn = mysqli_connect("localhost", "root", "", "jasaan_dms");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// When a checkbox is toggled, update the database
if (isset($_POST['update_checklist'])) {
    $id = $_POST['id'];
    $is_checked = $_POST['is_checked'] == '1' ? 1 : 0;

    $update = "UPDATE checklists SET is_checked = $is_checked WHERE id = $id";
    mysqli_query($conn, $update);
}

// Get all MPDO checklist items (office_id = 1)
$result = mysqli_query($conn, "SELECT * FROM checklists WHERE office_id = 1 ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>MPDO Office Checklist</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f7f9fb;
    margin: 40px;
}
h1 {
    text-align: center;
    color: #0056b3;
}
.table-container {
    width: 500px;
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
    background: #e7f1ff;
    color: #003366;
}
form {
    display: inline;
}
input[type="checkbox"] {
    transform: scale(1.3);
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

<h1>🏢 MPDO Office Checklist</h1>
<div class="table-container">
<table>
<tr>
    <th>#</th>
    <th>Checklist Item</th>
    <th>Status</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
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
