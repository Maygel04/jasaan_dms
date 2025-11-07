<?php
// --- Database connection ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "jasaan_dms";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Folder for uploads ---
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// --- If form submitted ---
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST['fullname'] ?? '');

    if (empty($fullname)) {
        echo "<script>alert('⚠️ Applicant name is required.');</script>";
        exit;
    }

    // ✅ Check if applicant exists in users table
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE CONCAT(first_name, ' ', last_name) = ?");
    $stmt->bind_param("s", $fullname);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        echo "<script>alert('⚠️ Applicant not found. Please register first.');</script>";
        exit;
    }

    $user_id = $user['user_id'];
    $permit_type = "Building Permit";
    $submission_date = date("Y-m-d H:i:s");

    // ✅ Create new application record
    $stmt = $conn->prepare("INSERT INTO applications (user_id, date_submitted, status) VALUES (?, ?, 'Pending')");
    $stmt->bind_param("is", $user_id, $submission_date);
    $stmt->execute();
    $app_id = $conn->insert_id;
    $stmt->close();

    // ✅ Insert into permit_submissions
    $stmt = $conn->prepare("INSERT INTO permit_submissions (permit_type, submission_date, app_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $permit_type, $submission_date, $app_id);
    $stmt->execute();
    $submission_id = $conn->insert_id;
    $stmt->close();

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

    // ✅ Check all files before saving
    $allFilesUploaded = true;
    foreach ($requirements as $i => $req) {
        $fileIndex = $i + 1;
        if (!isset($_FILES["file$fileIndex"]) || $_FILES["file$fileIndex"]["error"] !== UPLOAD_ERR_OK) {
            $allFilesUploaded = false;
            break;
        }
    }

    if (!$allFilesUploaded) {
        echo "<script>alert('⚠️ Please upload all required files before submitting.'); window.history.back();</script>";
        exit;
    }

    // ✅ Save uploads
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

        $stmt = $conn->prepare("INSERT INTO building_permit_requirements (submission_id, requirement_name, remarks, file_path) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $submission_id, $req, $remarks, $filePath);
        $stmt->execute();
        $stmt->close();
    }

    echo "
    <div style='text-align:center; margin-top:50px;'>
        <div style='color:green; font-size:20px; font-weight:bold;'>
            ✔ Submitted Successfully for <u>$fullname</u>!
        </div>
        <form action='track.php' method='get' style='margin-top:20px;'>
            <button type='submit' 
                style='background-color:#007bff; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;'>
                Go to Tracking Page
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
    input[type="text"] {
      width: 100%;
      border: none;
      border-bottom: 1px solid #555;
      outline: none;
      padding: 4px;
    }
    input[type="file"] {
      width: 100%;
      border: 2px solid red; /* default red if no file */
      border-radius: 6px;
      padding: 5px;
      transition: 0.3s;
      cursor: pointer;
    }
    input[type="file"].uploaded {
      border-color: green;
      background-color: #d4edda;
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
    <form method="post" enctype="multipart/form-data" onsubmit="return checkFilesBeforeSubmit()">
      <label for="fullname"><strong>Applicant’s Full Name:</strong></label>
      <input type="text" name="fullname" id="fullname" required placeholder="Enter applicant's full name">
      <br><br>

      <table id="reqTable">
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
                  <td><input type='file' name='file$i' id='file$i' accept='.pdf,.jpg,.png,.docx,.xlsx' onchange='updateFileColor($i)'></td>
                </tr>";
        }
        ?>
      </table>

      <div class="note">(KINDLY PLACE ALL THE REQUIREMENTS IN AN EXPANDED ENVELOPE)</div>

      <button type="submit" class="submit-btn">Submit Requirements</button>
    </form>
  </div>

  <script>
    function updateFileColor(index) {
      const fileInput = document.getElementById("file" + index);
      if (fileInput.files.length > 0) {
        fileInput.classList.add("uploaded");
      } else {
        fileInput.classList.remove("uploaded");
      }
    }

    function checkFilesBeforeSubmit() {
      const inputs = document.querySelectorAll('input[type="file"]');
      for (let i = 0; i < inputs.length; i++) {
        if (inputs[i].files.length === 0) {
          alert("⚠️ Please upload all required files before submitting.");
          return false;
        }
      }
      return true;
    }
  </script>
</body>
</html>
