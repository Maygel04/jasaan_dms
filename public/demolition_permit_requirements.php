<?php
// --- Database connection ---
$servername = "localhost";
$username = "root";
$password = ""; // change if you have a password
$dbname = "jasaan_dms"; // <-- change to your actual DB name

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Folder where uploads will be saved ---
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// --- If form is submitted ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $requirements = [
        "Working Plan (5 copies/pages)",
        "Bill of Materials (4 copies)",
        "Latest Tax Declaration (3 copies)",
        "Latest Tax Receipts (3 copies)",
        "Tax Clearance (3 copies)",
        "Construction Certificate (Punong Barangay)",
        "Fire Hazard (Fire Station)",
        "Engineer’s ID (3 copies)",
        "Technical Specs (3 copies)",
        "Forms (Building, Electrical, Sanitary, MPDO, Architectural)",
        "Structural Analysis – 2 or more storey",
        "Soft copy of Detailed Engineering Plan",
        "Email Address"
    ];

    // Create submission record (optional if you track applicants)
    $conn->query("INSERT INTO permit_submissions (permit_type, submission_date) VALUES ('Building Permit', NOW())");
    $submission_id = $conn->insert_id;

    // Loop through requirements and handle uploads
    foreach ($requirements as $index => $req) {
        $i = $index + 1;
        $remarks = $_POST["remarks$i"] ?? '';
        $filePath = '';

        if (isset($_FILES["file$i"]) && $_FILES["file$i"]["error"] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES["file$i"]["tmp_name"];
            $fileName = basename($_FILES["file$i"]["name"]);
            $filePath = $uploadDir . time() . "_" . $fileName;
            move_uploaded_file($tmpName, $filePath);
        }

        // --- Save each requirement to database ---
        $stmt = $conn->prepare("INSERT INTO building_requirements (submission_id, requirement_name, remarks, file_path) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $submission_id, $req, $remarks, $filePath);
        $stmt->execute();
    }

    // --- Success message + redirect ---
    echo "
    <div style='text-align:center; margin-top:50px;'>
        <div style='color:green; font-size:20px; font-weight:bold;'>
            ✔ Submitted Successfully!
        </div>
        <form action='architectural_permit.php' method='get' style='margin-top:20px;'>
            <button type='submit' 
                style='background-color:#28a745; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;'>
                Proceed to Architectural Permit
            </button>
        </form>
    </div>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Building Permit Requirements</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fff;
      margin: 40px;
      color: #000;
    }
    .container {
      border: 1px solid #000;
      padding: 25px;
      width: 900px;
      margin: auto;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
    h2 {
      text-align: center;
      text-decoration: underline;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      border: 1px solid #999;
      padding: 8px;
      text-align: left;
      font-size: 14px;
    }
    input[type="text"], input[type="file"] {
      width: 100%;
      border: none;
      border-bottom: 1px solid #555;
      outline: none;
      padding: 4px;
    }
    .note {
      color: red;
      text-align: center;
      font-weight: bold;
      margin-top: 20px;
    }
    .submit-btn {
      display: block;
      margin: 30px auto 0;
      background-color: #007bff;
      color: white;
      border: none;
      padding: 12px 25px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }
    .submit-btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>BUILDING PERMIT REQUIREMENTS</h2>
    <form method="post" enctype="multipart/form-data">
      <table>
        <tr><th>No.</th><th>Requirement</th><th>Remarks</th><th>Upload File</th></tr>
        <?php
        $reqs = [
          "Working Plan (5 copies/pages)",
          "Bill of Materials (4 copies)",
          "Latest Tax Declaration (3 copies)",
          "Latest Tax Receipts (3 copies)",
          "Tax Clearance (3 copies)",
          "Construction Certificate (Punong Barangay)",
          "Fire Hazard (Fire Station)",
          "Engineer’s ID (3 copies)",
          "Technical Specs (3 copies)",
          "Forms (Building, Electrical, Sanitary, MPDO, Architectural)",
          "Structural Analysis – 2 or more storey",
          "Soft copy of Detailed Engineering Plan",
          "Email Address"
        ];
        foreach ($reqs as $index => $item) {
          $i = $index + 1;
          echo "<tr>
                  <td>$i</td>
                  <td>$item</td>
                  <td><input type='text' name='remarks$i' placeholder='Enter remarks...'></td>
                  <td><input type='file' name='file$i' accept='.pdf,.jpg,.png,.docx,.xlsx'></td>
                </tr>";
        }
        ?>
      </table>

      <div class="note">(KINDLY PLACE ALL THE REQUIREMENTS IN AN EXPANDED ENVELOPE)</div>

      <button type="submit" class="submit-btn">Submit Requirements</button>
    </form>
  </div>

</body>
</html>
