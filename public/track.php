<?php
$conn = mysqli_connect("localhost", "root", "", "jasaan_dms");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Function to get checklist for a specific office
function getChecklist($conn, $office_id) {
    return mysqli_query($conn, "SELECT * FROM checklists WHERE office_id = $office_id");
}

// Function to check if all items are checked (for green box)
function isComplete($conn, $office_id) {
    $total = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM checklists WHERE office_id = $office_id"));
    $checked = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM checklists WHERE office_id = $office_id AND is_checked = 1"));
    return ($total > 0 && $checked == $total);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Building Permit Application Tracker</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f6f8fc;
  text-align: center;
}
h1 {
  color: #0062ff;
  margin-top: 30px;
}
p {
  color: #666;
}
.container {
  display: flex;
  justify-content: center;
  align-items: flex-start;
  gap: 40px;
  margin-top: 40px;
}
.box {
  border: 2px solid #0b5ed7;
  border-radius: 12px;
  padding: 20px;
  width: 250px;
  background: #fff;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  transition: 0.3s;
  text-align: left;
}
.box.green {
  background: #d4edda;
  border-color: #28a745;
}
.title {
  text-align: center;
  font-weight: bold;
  color: #0056b3;
  margin-bottom: 10px;
  font-size: 20px;
}
ul {
  list-style: none;
  padding-left: 10px;
}
ul li {
  margin-bottom: 6px;
}
.arrow {
  align-self: flex-start;
  font-size: 25px;
  color: #0b5ed7;
}
</style>
</head>
<body>

<h1>🏗️ Building Permit Application Tracker</h1>
<p>Monitor the current status of your building permit.</p>

<div class="container">

  <!-- MPDO -->
  <?php
  $mpdoDone = isComplete($conn, 1);
  $mpdoItems = getChecklist($conn, 1);
  ?>
  <div class="box <?php echo $mpdoDone ? 'green' : ''; ?>">
    <div class="title">MPDO</div>
    <ul>
      <?php while ($row = mysqli_fetch_assoc($mpdoItems)) { ?>
        <li>
          <input type="checkbox" disabled <?php if ($row['is_checked']) echo 'checked'; ?>>
          <?php echo htmlspecialchars($row['checklist_name']); ?>
        </li>
      <?php } ?>
    </ul>
  </div>

  <div class="arrow">➜</div>

  <!-- MEO -->
  <?php
  $meoDone = isComplete($conn, 2);
  $meoItems = getChecklist($conn, 2);
  ?>
  <div class="box <?php echo $meoDone ? 'green' : ''; ?>">
    <div class="title">MEO</div>
    <ul>
      <?php while ($row = mysqli_fetch_assoc($meoItems)) { ?>
        <li>
          <input type="checkbox" disabled <?php if ($row['is_checked']) echo 'checked'; ?>>
          <?php echo htmlspecialchars($row['checklist_name']); ?>
        </li>
      <?php } ?>
    </ul>
  </div>

  <div class="arrow">➜</div>

  <!-- BFP -->
  <?php
  $bfpDone = isComplete($conn, 3);
  $bfpItems = getChecklist($conn, 3);
  ?>
  <div class="box <?php echo $bfpDone ? 'green' : ''; ?>">
    <div class="title">BFP</div>
    <ul>
      <?php while ($row = mysqli_fetch_assoc($bfpItems)) { ?>
        <li>
          <input type="checkbox" disabled <?php if ($row['is_checked']) echo 'checked'; ?>>
          <?php echo htmlspecialchars($row['checklist_name']); ?>
        </li>
      <?php } ?>
    </ul>
  </div>

 

</div>

</body>
</html>
