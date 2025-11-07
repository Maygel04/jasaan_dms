<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Unified Application Portal</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f8f9fa;
      margin: 0;
      padding: 0;
      text-align: center;
    }
    .container {
      margin-top: 60px;
    }
    h2 {
      color: #007bff;
      margin-bottom: 30px;
    }
    .permits {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 15px;
      margin-top: 30px;
    }
    button {
      width: 260px;
      padding: 12px 25px;
      font-size: 16px;
      font-weight: bold;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      transform: scale(1.05);
      opacity: 0.9;
    }
    .building { background-color: #007bff; }
    .electronics { background-color: #17a2b8; }
    .electrical { background-color: #ffc107; color: #000; }
    .fencing { background-color: #28a745; }
    .demolition { background-color: #dc3545; }
  </style>
</head>

<body>
  <div class="container">
    <h2>PERMITS</h2>
    <div class="permits">
      <form action="mpdo_requirements.php" method="get">
        <button type="submit" class="building">🏗 Apply for Building Permit</button>
      </form>
      <form action="electronics_permit_requirements.php" method="get">
        <button type="submit" class="electronics">⚡ Apply for Electronics Permit</button>
      </form>
      <form action="electrical_permit_requirements.php" method="get">
        <button type="submit" class="electrical">💡 Apply for Electrical Permit</button>
      </form>
      <form action="fencing_permit_requirements.php" method="get">
        <button type="submit" class="fencing">🚧 Apply for Fencing Permit</button>
      </form>
      <form action="demolition_permit_requirements.php" method="get">
        <button type="submit" class="demolition">🏚 Apply for Demolition Permit</button>
      </form>
    </div>
  </div>
</body>
</html>
