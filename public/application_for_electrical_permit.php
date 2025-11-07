<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = trim($_POST['first_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');

    if ($first !== '' && $last !== '') {
        // ✅ Success message and proceed button
        echo '
        <div style="text-align:center; margin-top:50px;">
            <div style="color:green; font-size:20px; font-weight:bold;">
                ✔ Submitted Successfully!
            </div>
            <form action="sanitary_plumbing_permit.php" method="get" style="margin-top:20px;">
                <button type="submit" 
                    style="background-color:#28a745; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;">
                    Proceed to Sanitary/Plumbing Permit
                </button>
            </form>
        </div>';
        exit; // ✅ Stop showing the rest of the form
    } else {
        echo "<div style='background:#f8d7da; border:1px solid #721c24; color:#721c24; padding:10px; width:90%; margin:20px auto;'>
                ⚠️ Please fill out all required fields (First Name, Last Name, )
              </div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Application for Electrical Permit </title>
  <style>
    body { font-family: Arial, sans-serif; font-size:13px; background:#f8f9fa; }
    .container { width: 95%; margin:20px auto; background:#fff; padding:20px; border:1px solid #000; }
    table { border-collapse: collapse; width: 100%; margin-bottom: 15px; }
    td, th { border: 1px solid #000; padding: 5px; vertical-align: top; }
    input[type="text"], input[type="number"], textarea { width: 98%; border:1px solid #000; padding:3px; font-size:12px; }
    .section-title { background:#ddd; font-weight:bold; text-align:center; }
    .small-input { width:22px; height:22px; text-align:center; border:1px solid #000; }
    label { margin-right:8px; 
    }
    .submit-btn { 
  background:#007bff; 
  color:#fff; 
  padding:10px 20px; 
  border:none; 
  border-radius:5px; 
  cursor:pointer; 
  font-size:14px;
}
  .submit-btn:hover { background:#0056b3; }
    .message { text-align:center; font-weight:bold; margin-bottom:15px; }
    .success { color:green; }
    .error { color:red; }

  </style>
  
</head>

<body>
<div class="container">

<form method="POST" action="">

  <!-- Republic Heading -->
  <div style="text-align:center; margin-bottom:10px; font-size:15px;">
    Republic of the Philippines <br>
    Municipality of Jasaan <br>
    Province of Misamis Oriental<br><br>
    <h4 style="font-weight:bold; margin:0;">APPLICATION FOR ELECTRICAL PERMIT</h4>
  </div>

  
<!--  Application No., Ap NO. & Date of Application Permit No. -->
<table style="width:100%; border-collapse:collapse; margin-bottom:10px;">
 <tr>
      <td>Application No. <input type="text" name="application_no"></td>
      <td>Date of Application <input type="date" name="date_application"></td>
    </tr>

</table>


  <!-- BOX 1 -->
  <table>
    <tr><td colspan="4" class="section-title">BOX 1 (TO BE ACCOMPLISHED IN PRINT BY THE APPLICANT)</td></tr>
    <tr>
      <td>Owner/Applicant (Last Name)<br><input type="text" name="last_name"></td>
      <td>First Name<br><input type="text" name="first_name"></td>
      <td>M.I.<br><input type="text" name="middle_initial"></td>
      <td>TIN<br><input type="text" name="tin"></td>
    </tr>





 <tr>
  <!-- Address Column -->
  <td colspan="3">
    <div style="border:1px solid #000; padding:5px;">
      Address: 
      <input type="text" name="street_no" placeholder="No./Street" style="width:20%; margin-left:5px; border:1px solid #000;">
      <input type="text" name="barangay" placeholder="Barangay" style="width:20%; margin-left:5px; border:1px solid #000;">
      <input type="text" name="city" placeholder="City/Municipality" style="width:25%; margin-left:5px; border:1px solid #000;">
      <input type="text" name="zip" placeholder="Zip Code" style="width:10%; margin-left:5px; border:1px solid #000;">
    </div>
  </td>


<tr>
  <td colspan="4">
    <div style="border:1px solid #000; padding:5px;">
      <b>Location of Installation:</b><br>
      No.: <input type="text" name="lot_no" style="width:20%; margin-right:8px; border:1px solid #000;">
      Street.: <input type="text" name="blk_no" style="width:20%; margin-right:8px; border:1px solid #000;">
      Brangay <input type="text" name="current_tax_dec_no" style="width:15%; margin-right:8px; border:1px solid #000;"><br><br>
      Municipality: <input type="text" name="street" style="width:20%; margin-right:8px; border:1px solid #000;">
  </td>


<tr>
  <td colspan="4">
  <br><b>Scope of Works:</b>
  <div class="checkboxes" style="
    display: grid; 
    grid-template-columns: repeat(2, 1fr); 
    gap: 5px; 
    margin-top: 5px;
  ">
    <label><input type="checkbox" name="scope[]" value="New Installation"> New Installation</label>
    <label><input type="checkbox" name="scope[]" value="Repair of Existing Installation"> Repair of Existing Installation</label>
    <label><input type="checkbox" name="scope[]" value="Additional Installation"> Additional Installation</label>
    <label><input type="checkbox" name="scope[]" value="Removal of Existing Installation"> Removal of Existing Installation</label>
    <label><input type="checkbox" name="scope[]" value="Alteration of Existing Installation"> Alteration of Existing Installation</label>
    <label><input type="checkbox" name="scope[]" value="Others"> Others</label>
  </div>
</td>





  

<table style="width:100%; border:1px solid #000; border-collapse:collapse; font-size:13px; margin-top:15px;">
  <tr>
    <td colspan="4">
      <br><b>Type of Occupancy Use:</b>
      <div class="checkboxes" style="
        display:grid; 
        grid-template-columns: repeat(3, 1fr);
        gap:5px;
        margin-top:5px;
      ">
        <label><input type="checkbox" name="scope[]" value="Residential"> Residential</label>
        <label><input type="checkbox" name="scope[]" value="Institutional"> Institutional</label>
        <label><input type="checkbox" name="scope[]" value="Marines and Boatyards"> Marines and Boatyards</label>
        <label><input type="checkbox" name="scope[]" value="Commercial"> Commercial</label>
        <label><input type="checkbox" name="scope[]" value="Agricultural"> Agricultural</label>
        <label><input type="checkbox" name="scope[]" value="Others"> Others</label>
      </div>
    </td>
  </tr>
</table>

<div style="border:1px solid #000; padding:10px; margin-top:5px; font-size:13px;">
  <b>Number of Devices & Equipments to be Installed</b>
  
  <div style="
    display:grid; 
    grid-template-columns: repeat(3, 1fr);
    gap:5px;
    margin-top:8px;
  ">
    <label><input type="checkbox" name="features[]" value="lights"> Lights</label>
    <label><input type="checkbox" name="features[]" value="range"> Electrical Range</label>
    <label><input type="checkbox" name="features[]" value="bell_system"> Bell System</label>
    <label><input type="checkbox" name="features[]" value="telephone"> Telephone Set</label>
    <label><input type="checkbox" name="features[]" value="aircon"> Aircondition Unit</label>
    <label><input type="checkbox" name="features[]" value="outlet"> Convenience Outlet</label>
    <label><input type="checkbox" name="features[]" value="switches"> Switches</label>
    <label><input type="checkbox" name="features[]" value="water_heater"> Water Heater</label>
    <label><input type="checkbox" name="features[]" value="motor"> Motor (hp.)</label>
    <label><input type="checkbox" name="features[]" value="others"> Others</label>
  </div>
</div>


<table style="width:100%; border:1px solid #000; border-collapse:collapse; font-size:13px; margin-top:10px;">
  <tr>
    <td colspan="2">
     <table style="width:100%; border:1px solid #000; border-collapse:collapse; font-size:13px; margin-top:10px;">
  <tr>
    <td colspan="2">
      <b>Date of Proposed Installation:</b> <input type="text" style="width:40%;">
    </td>
    <td colspan="2">
      <b>Approximate Cost of Electrical Installation:</b> <input type="text" style="width:40%;">
    </td>
  </tr>
  <tr>
    <td colspan="2">
      <b>Start of Installation:</b> <input type="text" style="width:40%;">
    </td>
    <td colspan="2">
      <b>Estimated by:</b> <input type="text" style="width:40%;">
    </td>
  </tr>
  <tr>
    <td colspan="4">
      <b>Expected Date of Installation:</b> <input type="text" style="width:40%;">
    </td>
  </tr>

  <!-- BOX 2 -->
  <tr>
    <td colspan="4" style="border-top:1px solid #000;"><b>Box 2 (Person who prepared Sketch for Installation up to Outlets of kw. 800v)</b></td>
  </tr>
  <tr>
    <td colspan="4" style="padding:8px 0;">
  <div style="display:flex; flex-wrap:wrap; gap:25px; font-size:15px;">
    <label style="display:flex; align-items:center; gap:6px;">
      <input type="checkbox" style="transform:scale(1.3);"> Professional EE
    </label>
    <label style="display:flex; align-items:center; gap:6px;">
      <input type="checkbox" style="transform:scale(1.3);"> Associate EE
    </label>
    <label style="display:flex; align-items:center; gap:6px;">
      <input type="checkbox" style="transform:scale(1.3);"> Asst. EE
    </label>
    <label style="display:flex; align-items:center; gap:6px;">
      <input type="checkbox" style="transform:scale(1.3);"> Master Electrician
    </label>
  </div>
</td>

  </tr>
  <tr>
    <td><b>Name:</b> <input type="text" style="width:80%;"></td>
    <td><b>Address:</b> <input type="text" style="width:80%;"></td>
    <td><b>Reg. No.:</b> <input type="text" style="width:60%;"></td>
    <td><b>PTR No.:</b> <input type="text" style="width:60%;"></td>
  </tr>
  <tr>
    <td><b>Date Issued:</b> <input type="text" style="width:70%;"></td>
    <td><b>Place Issued:</b> <input type="text" style="width:70%;"></td>
    <td><b>Date Signed:</b> <input type="text" style="width:70%;"></td>
    <td><b>TIN:</b> <input type="text" style="width:70%;"></td>
  </tr>

  <!-- BOX 3 -->
  <tr>
    <td colspan="4" style="border-top:1px solid #000;"><b>Box 3 (Person who signed Scaled Plans for Installation up to 20 Outlets of kw.<0/b></td>
  </tr>
  <tr>
    <td><b>Name:</b> <input type="text" style="width:80%;"></td>
    <td><b>Address:</b> <input type="text" style="width:80%;"></td>
    <td><b>PTR No.:</b> <input type="text" style="width:60%;"></td>
    <td><b>PEE Reg. No.:</b> <input type="text" style="width:60%;"></td>
  </tr>
  <tr>
    <td><b>Date Issued:</b> <input type="text" style="width:70%;"></td>
    <td><b>Place Issued:</b> <input type="text" style="width:70%;"></td>
    <td><b>Date Signed:</b> <input type="text" style="width:70%;"></td>
    <td><b>TIN:</b> <input type="text" style="width:70%;"></td>
  </tr>

  <!-- BOX 4 -->
  <tr>
    <td colspan="4" style="border-top:1px solid #000;"><b>Box 4 (Person In-Charge of Installation)</b></td>
  </tr>
  <tr>
    <td colspan="4">
      <label><input type="checkbox"> Professional EE</label>
      <label><input type="checkbox"> Associate EE</label>
      <label><input type="checkbox"> Asst. EE</label>
      <label><input type="checkbox"> Master Electrician</label>
    </td>
  </tr>
  <tr>
    <td><b>Name:</b> <input type="text" style="width:80%;"></td>
    <td><b>Address:</b> <input type="text" style="width:80%;"></td>
    <td><b>PTR No.:</b> <input type="text" style="width:60%;"></td>
    <td><b>Reg. No.:</b> <input type="text" style="width:60%;"></td>
  </tr>
  <tr>
    <td><b>Date Issued:</b> <input type="text" style="width:70%;"></td>
    <td><b>Date Signed:</b> <input type="text" style="width:70%;"></td>
    <td><b>Phone Issued:</b> <input type="text" style="width:70%;"></td>
    <td><b>TIN:</b> <input type="text" style="width:70%;"></td>
  </tr>

  <!-- BOX 5 -->
  <tr>
    <td colspan="4" style="border-top:1px solid #000;"><b>Box 5 (Owner)</b></td>
  </tr>
  <tr>
    <td><b>Signature:</b> <input type="text" style="width:70%;"></td>
    <td><b>Community Tax No.:</b> <input type="text" style="width:70%;"></td>
    <td><b>Date Issued:</b> <input type="text" style="width:70%;"></td>
    <td><b>Place Issued:</b> <input type="text" style="width:70%;"></td>
  </tr>
  <tr>
    <td colspan="4"><b>TIN:</b> <input type="text" style="width:40%;"></td>
  </tr>
</table>

</table>


   <!-- BOX 6 -->
<table style="width:100%; border:1px solid #000; border-collapse:collapse; font-size:13px; margin-top:15px;">
  <tr>
    <th colspan="2" style="text-align:left; padding:5px;">
      Box 6 (To be received at the Office of the Building Official)
    </th>
  </tr>
  <tr>
    <td colspan="2" style="padding:8px;">
      <b>Electrical documents to be submitted in six (6) sets each.</b><br>
      <div style="display:flex; gap:25px; margin-top:5px;">
        <label><input type="checkbox" style="transform:scale(1.2);"> Electrical Plans & Specifications</label>
        <label><input type="checkbox" style="transform:scale(1.2);"> Electrical Sketches</label>
      </div>
    </td>
  </tr>
</table>

<!-- BOX 7 -->
<table style="width:100%; border:1px solid #000; border-collapse:collapse; font-size:13px; margin-top:10px;">
  <tr>
    <th colspan="5" style="text-align:left; padding:5px;">
      Box 7 (To be Accomplished by a Duly Qualified Electrical Practitioner)
    </th>
  </tr>
  <tr>
    <td colspan="5" style="padding:5px;">
      <b>Address</b><br>
      Street <input type="text" style="width:20%;">
      Barangay <input type="text" style="width:20%;">
      Municipality <input type="text" style="width:20%;">
      Province <input type="text" style="width:20%;">
    </td>
  </tr>
  <tr>
    <td colspan="5" style="padding:5px;">
      <b>Location of Installation</b><br>
      No. <input type="text" style="width:10%;">
      Street <input type="text" style="width:20%;">
      Barangay <input type="text" style="width:20%;">
      Municipality <input type="text" style="width:20%;">
    </td>
  </tr>
</table>

<!-- BOX 8 -->
<table style="width:100%; border:1px solid #000; border-collapse:collapse; font-size:13px; margin-top:10px;">
  <tr>
    <th colspan="7" style="text-align:left; padding:5px;">
      Box 8 (To be Accomplished by Section Concerned)
    </th>
  </tr>
  <tr>
    <th style="border:1px solid #000; padding:4px;">Chief, Processing Section</th>
    <th style="border:1px solid #000; padding:4px;">NOTED</th>
    <th style="border:1px solid #000; padding:4px;">IN<br>Time / Date</th>
    <th style="border:1px solid #000; padding:4px;">OUT<br>Time / Date</th>
    <th style="border:1px solid #000; padding:4px;">Action / Remarks</th>
    <th style="border:1px solid #000; padding:4px;">Processed by</th>
  </tr>
  <tr>
    <td style="border:1px solid #000; padding:5px;">Receiving & Recording Electrical</td>
    <td style="border:1px solid #000; padding:5px;"><input type="text" style="width:100%; border:none;"></td>
    <td style="border:1px solid #000; padding:5px;">
      <input type="text" placeholder="Time" style="width:48%; border:none;"> 
      <input type="text" placeholder="Date" style="width:48%; border:none;">
    </td>
    <td style="border:1px solid #000; padding:5px;">
      <input type="text" placeholder="Time" style="width:48%; border:none;"> 
      <input type="text" placeholder="Date" style="width:48%; border:none;">
    </td>
    <td style="border:1px solid #000; padding:5px;"><input type="text" style="width:100%; border:none;"></td>
    <td style="border:1px solid #000; padding:5px;"><input type="text" style="width:100%; border:none;"></td>
  </tr>
  <tr>
    <td style="border:1px solid #000; padding:5px;">Chief, Electrical Section</td>
    <td style="border:1px solid #000; padding:5px;"><input type="text" style="width:100%; border:none;"></td>
    <td style="border:1px solid #000; padding:5px;">
      <input type="text" placeholder="Time" style="width:48%; border:none;"> 
      <input type="text" placeholder="Date" style="width:48%; border:none;">
    </td>
    <td style="border:1px solid #000; padding:5px;">
      <input type="text" placeholder="Time" style="width:48%; border:none;"> 
      <input type="text" placeholder="Date" style="width:48%; border:none;">
    </td>
    <td style="border:1px solid #000; padding:5px;"><input type="text" style="width:100%; border:none;"></td>
    <td style="border:1px solid #000; padding:5px;"><input type="text" style="width:100%; border:none;"></td>
  </tr>
</table>


<<table style="width:100%; border:1px solid #000; border-collapse:collapse; font-size:13px; margin-top:10px;">
  <tr>
    <th colspan="4" style="text-align:left;">
      Box 9 (To be Accomplished by Section Concerned)
    </th>
  </tr>
  <tr>
    <th colspan="4" style="text-align:left;">ASSESSED FEES</th>
  </tr>
  <tr>
    <td style="width:25%;">Amount Due</td>
    <td style="width:25%;"><input type="text"></td>
    <td style="width:25%;">O.R. No.</td>
    <td style="width:25%;"><input type="text"></td>
  </tr>
  <tr>
    <td>Date Paid</td>
    <td><input type="date"></td>
    <td>Assessed by</td>
    <td><input type="text"></td>
  </tr>
  <tr>
    <td colspan="4">
      <b>Reviewed Chief Processing Division:</b>
      <input type="text" style="width: 70%;">
    </td>
  </tr>
</table>


<table>
  <tr>
    <th colspan="3" style="text-align:left;">Box 10 (To be Accomplished by the Building Official)</th>
  </tr>
  <tr>
    <td colspan="3" style="text-align:center; font-weight:bold;">ACTION TAKEN</td>
  </tr>
  <tr>
    <td colspan="3" style="line-height:1.6;">
      Permit is hereby granted to install electrical wiring, devices and equipment enumerated in Box 7 subject to the following conditions:
      <ol style="margin-top:5px; margin-bottom:5px; padding-left:20px;">
        <li>That the proposed installation be in accordance with approved sketches, plans filed with this Office and in conformity with the provisions of the Philippine Electrical Code;</li>
        <li>That a duly Licensed Electrical Practitioner be in-charge of the installation/construction, see Box 4.</li>
        <li>That a Certificate of Completion duly signed by the Electrical Practitioner in-charge of the installation be submitted not later than seven (7) days after the completion of the installation.</li>
        <li>That a Certificate of Final Electrical Inspection be secured prior to the actual occupancy of the building.</li>
      </ol>
    </td>
  </tr>
  <tr>
    <td colspan="3" style="text-align:center; padding-top:10px; padding-bottom:10px;">
      <b>ENGR. VINCENT PAUL B. CABELLO</b><br>
      Building Official - OIC<br><br>
      <label>Signature: <input type="text" style="width:40%;"></label>
      &nbsp;&nbsp;
      <label>Date: <input type="date" style="width:40%;"></label>
    </td>
  </tr>
  <tr>
    <td colspan="3" style="font-weight:bold;">NOTE:</td>
  </tr>
  <tr>
    <td colspan="3" style="line-height:1.6;">
      1. Electrical Permit shall be issued within Fifteen (15) days from the payment of the required fees provided the building official is rendered with the work and the plans and specifications conform to the requirements of the Building Code and other pertinent Code regulations (see 304, National Building Code).<br><br>
      2. This Permit may be considered/replied pursuant to Section 305 and 306 of the National Building Code.
    </td>
  </tr>
</table>



<div style="text-align:center; margin-top:20px;">
      <button type="submit" class="submit-btn">Submit Form</button>
    </div>

</form>

</div>
</body>
</html>
