<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Permit Renewal Portal</title>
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
      color: #28a745;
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
      width: 280px;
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
    <h2>PERMIT RENEWALS</h2>
    <div class="permits">
      <form action="renew_building_permit.php" method="get">
        <button type="submit" class="building">🏗 Renew Building Permit</button>
      </form>
      <form action="renew_electronics_permit.php" method="get">
        <button type="submit" class="electronics">⚡ Renew Electronics Permit</button>
      </form>
      <form action="renew_electrical_permit.php" method="get">
        <button type="submit" class="electrical">💡 Renew Electrical Permit</button>
      </form>
      <form action="renew_fencing_permit.php" method="get">
        <button type="submit" class="fencing">🚧 Renew Fencing Permit</button>
      </form>
      <form action="renew_demolition_permit.php" method="get">
        <button type="submit" class="demolition">🏚 Renew Demolition Permit</button>
      </form>
    </div>
  </div>
</body>
</html>
