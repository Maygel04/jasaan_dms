<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = trim($_POST['first_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $contact = trim($_POST['contact_no'] ?? '');

    if ($first !== '' && $last !== '' && $contact !== '') {
        // ✅ Success message and proceed button
        echo '
        <div style="text-align:center; margin-top:50px;">
            <div style="color:green; font-size:20px; font-weight:bold;">
                ✔ Submitted Successfully!
            </div>
            <form action="application_for_electrical_permit.php" method="get" style="margin-top:20px;">
                <button type="submit" 
                    style="background-color:#28a745; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;">
                    Proceed to Application for Electrical Permit
                </button>
            </form>
        </div>';
        exit; // ✅ Stop showing the rest of the form
    } else {
        echo "<div style='background:#f8d7da; border:1px solid #721c24; color:#721c24; padding:10px; width:90%; margin:20px auto;'>
                ⚠️ Please fill out all required fields (First Name, Last Name, and Contact No.)
              </div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Architectural Permit</title>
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
  <div style="text-align:center; margin-bottom:10px; font-size:14px;">
    Republic of the Philippines <br>
    Municipality of Jasaan <br>
    Province of Misamis Oriental<br><br>
    <h4 style="font-weight:bold; margin:0;">ARCHITECTURAL PERMIT</h4>
  </div>

  
<!--  Application No., Ap NO. & Building Permit No. -->
<table style="width:100%; border-collapse:collapse; margin-bottom:10px;">
  <tr>
    <!-- APPLICATION NO. -->
    <td style="width:50%; border:1px solid #000; padding:3px;">
      <b>APPLICATION NO.</b><br>
      <div style="display:flex; gap:1px; margin-top:2px; justify-content:flex-start;">
        <?php for($i=0;$i<10;$i++): ?>
          <input type="text" name="application_no[]" maxlength="1" 
                 style="width:18px; height:18px; text-align:center; border:1px solid #000; font-size:11px;">
        <?php endfor; ?>
      </div>
    </td>

    <!-- AP NO. -->
    <td style="width:50%; border:1px solid #000; padding:3px;">
      <b>AP NO.</b><br>
      <div style="display:flex; gap:1px; margin-top:2px; justify-content:flex-start;">
        <?php for($i=0;$i<10;$i++): ?>
          <input type="text" name="area_no[]" maxlength="1" 
                 style="width:18px; height:18px; text-align:center; border:1px solid #000; font-size:11px;">
        <?php endfor; ?>
      </div>
    </td>

     <!--BUILDING PERMIT NO. -->
    <td style="width:50%; border:1px solid #000; padding:3px;">
      <b>BUILDING PERMIT NO.</b><br>
      <div style="display:flex; gap:1px; margin-top:2px; justify-content:flex-start;">
        <?php for($i=0;$i<10;$i++): ?>
          <input type="text" name="area_no[]" maxlength="1" 
                 style="width:18px; height:18px; text-align:center; border:1px solid #000; font-size:11px;">
        <?php endfor; ?>
      </div>
    </td>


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
  <!-- For Construction Owned by an Enterprise -->
  <td colspan="4" style="padding:0;">
    <div style="border:0.5px solid #2705056d; padding:1px 3px; height:18px; font-size:11px; display:flex; align-items:center;">
      For Construction Owned by an Enterprise:
      <input type="text" name="enterprise" style="border:none; width:40%; outline:none; font-size:11px; margin-left:3px;">
      &nbsp;&nbsp;Form of Ownership:
      <input type="text" name="ownership" style="border:none; width:25%; outline:none; font-size:11px; margin-left:3px;">
      &nbsp;&nbsp;Use or Character of:
      <input type="text" name="building_permit" style="border:none; width:20%; outline:none; font-size:11px; margin-left:3px;">
    </div>
  </td>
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

  <!-- Contact No. Column -->
  <td>
    <div style="border:1px solid #000; padding:5px;">
      Contact No.: 
      <input type="text" name="contact_no" style="width:90%; margin-left:5px; border:1px solid #000;">
    </div>
  </td>
<tr>
  <td colspan="4">
    <div style="border:1px solid #000; padding:5px;">
      <b>Location of Construction:</b><br>
      Lot No.: <input type="text" name="lot_no" style="width:10%; margin-right:8px; border:1px solid #000;">
      Blk No.: <input type="text" name="blk_no" style="width:10%; margin-right:8px; border:1px solid #000;">
      TCT No.: <input type="text" name="tct_no" style="width:15%; margin-right:8px; border:1px solid #000;">
      Current Tax Dec. No.: <input type="text" name="current_tax_dec_no" style="width:15%; margin-right:8px; border:1px solid #000;"><br><br>
      Street: <input type="text" name="street" style="width:20%; margin-right:8px; border:1px solid #000;">
      Barangay: <input type="text" name="barangay" style="width:20%; margin-right:8px; border:1px solid #000;">
      City/Municipality of: <input type="text" name="city_municipality" style="width:25%; margin-right:8px; border:1px solid #000;">
    </div>
  </td>


<tr>
  <td colspan="4">
    <b>Scope of Work</b><br>
    <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:8px;">

      <div>
        <label><input type="checkbox" name="scope[]" value="new"> New Construction</label><br>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:95%; outline:none;">
      </div>

      <div>
        <label><input type="checkbox" name="scope[]" value="renovation"> Renovation</label><br>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:95%; outline:none;">
      </div>

      <div>
        <label><input type="checkbox" name="scope[]" value="raising"> Raising</label><br>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:95%; outline:none;">
      </div>

      <div>
        <label><input type="checkbox" name="scope[]" value="erection"> Erection</label><br>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:95%; outline:none;">
      </div>

      <div>
        <label><input type="checkbox" name="scope[]" value="conversion"> Conversion</label><br>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:95%; outline:none;">
      </div>

      <div>
        <label><input type="checkbox" name="scope[]" value="accessory"> Accessory Bldg./Structure</label><br>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:95%; outline:none;">
      </div>

      <div>
        <label><input type="checkbox" name="scope[]" value="accessory"> Addition</label><br>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:95%; outline:none;">
      </div>

      <div>
        <label><input type="checkbox" name="scope[]" value="accessory"> Repair</label><br>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:95%; outline:none;">
      </div>

      <div>
        <label><input type="checkbox" name="scope[]" value="alteration"> Alteration</label><br>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:95%; outline:none;">
      </div>

      <div>
        <label><input type="checkbox" name="scope[]" value="moving"> Moving</label><br>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:95%; outline:none;">
      </div>

      <div>
        <label><input type="checkbox" name="scope[]" value="others"> Others (specify)</label><br>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:95%; outline:none;">
      </div>

    </div>
  </td>

<!-- BOX 2 -->
<table style="width:100%; border:1px solid #000; border-collapse:collapse; font-size:13px; margin-top:15px;">
  <tr>
    <td colspan="2" style="font-weight:bold; text-align:center; padding:5px;">
      BOX 2 (FULL-TIME INSPECTOR AND SUPERVISOR OF CONSTRUCTION WORKS)
    </td>
  </tr>
</table>

<!-- 1. ARCHITECTURAL FACILITIES AND OTHER FEATURES -->
<div style="border:1px solid #000; padding:10px; margin-top:5px; font-size:12px;">
  <b>1. ARCHITECTURAL FACILITIES AND OTHER FEATURES PURSUANT TO BATAS PAMBANSA BILANG 344</b><br>
  <small>Requiring certain buildings, institutions, establishments and public utilities to install facilities and other devices:</small>

  <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:10px; margin-top:10px;">
    <!-- Column 1 -->
    <div>
      <label><input type="checkbox" name="features[]" value="stairs"> Stairs</label><br>
      <label><input type="checkbox" name="features[]" value="wash_rooms"> Wash Rooms and Toilets</label><br>
      <label><input type="checkbox" name="features[]" value="switches"> Switches, Controls, Buzzers</label><br>
      <label><input type="checkbox" name="features[]" value="drinking_fountains"> Drinking Fountains</label><br>
      <label><input type="checkbox" name="features[]" value="walkways"> Walkways</label>
    </div>

    <!-- Column 2 -->
    <div>
      <label><input type="checkbox" name="features[]" value="lifts"> Lifts / Elevators</label><br>
      <label><input type="checkbox" name="features[]" value="handrails"> Handrails</label><br>
      <label><input type="checkbox" name="features[]" value="telephones"> Public Telephones</label><br>
      <label><input type="checkbox" name="features[]" value="corridors"> Corridors</label><br>
      <label><input type="checkbox" name="features[]" value="ramps"> Ramps</label>
    </div>

    <!-- Column 3 -->
    <div>
      <label><input type="checkbox" name="features[]" value="thresholds"> Thresholds</label><br>
      <label><input type="checkbox" name="features[]" value="seating"> Seating Accommodations</label><br>
      <label><input type="checkbox" name="features[]" value="doors"> Doors, Entrances & Thresholds</label><br>
      <label><input type="checkbox" name="features[]" value="parking"> Parking Areas</label><br>
      <label><input type="checkbox" name="features[]" value="floor_finishes"> Floor Finishes</label><br>
      <label><input type="checkbox" name="features[]" value="others"> Others (Specify): <input type="text" name="features_others" style="width:120px;"></label>
    </div>
  </div>
</div>

<!-- 2. PERCENTAGE OF SITE OCCUPANCY + 3. FIRE CODE CONFORMANCE -->
<table style="width:100%; border-collapse:collapse; font-size:12px; margin-top:10px;">
  <tr>
    <!-- 2. PERCENTAGE OF SITE OCCUPANCY -->
    <td style="width:50%; vertical-align:top; border:1px solid #000; padding:5px;">
      <b>2. PERCENTAGE OF SITE OCCUPANCY</b><br><br>
      <label>Percentage of Building Footprint: 
        <input type="text" name="building_footprint" style="border:none; border-bottom:1px solid #000; width:60px; text-align:center;"> %
      </label><br><br>

      <label>Percentage of Impervious Surface Area: 
        <input type="text" name="impervious_area" style="border:none; border-bottom:1px solid #000; width:60px; text-align:center;"> %
      </label><br><br>

      <label>Percentage of Unpaved Surface Area: 
        <input type="text" name="unpaved_area" style="border:none; border-bottom:1px solid #000; width:60px; text-align:center;"> %
      </label><br><br>

      <label>Others (Specify): 
        <input type="text" name="occupancy_others" style="border:none; border-bottom:1px solid #000; width:200px;">
      </label>
    </td>

    <!-- 3. CONFORMANCE TO FIRE CODE OF THE PHILIPPINES -->
    <td style="border:1px solid #000; padding:5px; vertical-align:top;">
      <b>3. CONFORMANCE TO FIRE CODE OF THE PHILIPPINES (P.D. 1185)</b>
      <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:10px; margin-top:5px;">
        <div>
          <label><input type="checkbox" name="fire[]" value="exit_doors"> Number and Width of Exit Doors</label><br>
          <label><input type="checkbox" name="fire[]" value="fire_walls"> Fire Walls</label><br>
          <label><input type="checkbox" name="fire[]" value="corridor_width"> Width of Corridors</label><br>
          <label><input type="checkbox" name="fire[]" value="fire_fighting"> Fire Fighting & Safety Facilities</label><br>
          <label><input type="checkbox" name="fire[]" value="distance_fire_exits"> Distance to Fire Exits</label>
        </div>
        <div>
          <label><input type="checkbox" name="fire[]" value="access_public_street"> Smoke Detectors</label><br>
          <label><input type="checkbox" name="fire[]" value="access_public_street"> Access to Public Street</label><br>
          <label><input type="checkbox" name="fire[]" value="emergency_lights"> Emergency Lights</label>
        </div>
        <div>
          <label>Others (Specify): 
            <input type="text" name="fire_others" style="border:none; border-bottom:1px solid #000; width:100px;">
          </label>
        </div>
      </div>
    </td>
  </tr>
</table>





    <!-- BOX 3 to BOX 6 SECTION -->
<table style="width:100%; border-collapse:collapse; margin-top:10px; font-size:10px;">
  <tr>
    <!-- BOX 3 -->
    <td style="width:50%; vertical-align:top; border:1px solid #000; padding:3px;">
      <b>BOX 3</b><br>
      <b>DESIGN PROFESSIONAL, PLANS AND SPECIFICATIONS</b>
      <br><br>

      <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
        <label>Date:</label>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:100px;">
      </div>

      <div style="text-align:center; font-weight:bold; margin-bottom:5px;">
         <input type="text" style="border:none; border-bottom:1px solid #000; width:80%; text-align:center;"><br>
         ARCHITECT
      </div>
      <div style="text-align:center;">(Signed and Sealed Over Printed Name)</div>
      <br>

      <label>Address:</label>
      <input type="text" style="width:100%; border:none; border-bottom:1px solid #000;"><br>

      <label>PRC No.:</label>
      <input type="text" style="width:25%; border:none; border-bottom:1px solid #000;">
      <label>Validity:</label>
      <input type="text" style="width:30%; border:none; border-bottom:1px solid #000;"><br>

      <label>IAPOA No.:</label>
      <input type="text" style="width:20%; border:none; border-bottom:1px solid #000;">
      <label>O.R. No.:</label>
      <input type="text" style="width:20%; border:none; border-bottom:1px solid #000;">
      <label>Date Issued:</label>
<input type="date" style="width:25%; border:none; border-bottom:1px solid #000;">
   <br></br>

      <label>PTR No.:</label>
      <input type="text" style="width:20%; border:none; border-bottom:1px solid #000;">
      <label>Place Issued:</label>
      <input type="text" style="width:25%; border:none; border-bottom:1px solid #000;">
      <label>Date Issued:</label>

      <label>TIN:</label>
      <input type="text" style="width:60%; border:none; border-bottom:1px solid #000;">
    </td>

    <!-- BOX 4 -->
    <td style="width:50%; vertical-align:top; border:1px solid #000; padding:3px;">
      <b>BOX 4</b><br>
      <b>SUPERVISOR / IN-CHARGE OF ARCHITECTURAL WORKS</b>
      <br><br>

      <div style="display:flex; justify-content:space-between; margin-bottom:5px;">
        <label>Date:</label>
        <input type="text" style="border:none; border-bottom:1px solid #000; width:100px;">
      </div>

      <div style="text-align:center; font-weight:bold; margin-bottom:5px;">
         <input type="text" style="border:none; border-bottom:1px solid #000; width:80%; text-align:center;"><br>
         ARCHITECT
      </div>
      <div style="text-align:center;">(Signed and Sealed Over Printed Name)</div>
      <br>

      <label>Address:</label>
      <input type="text" style="width:100%; border:none; border-bottom:1px solid #000;"><br>

      <label>PRC No.:</label>
      <input type="text" style="width:25%; border:none; border-bottom:1px solid #000;">
      <label>Validity:</label>
      <input type="text" style="width:30%; border:none; border-bottom:1px solid #000;"><br>

      <label>IAPOA No.:</label>
      <input type="text" style="width:20%; border:none; border-bottom:1px solid #000;">
      <label>O.R. No.:</label>
      <input type="text" style="width:20%; border:none; border-bottom:1px solid #000;">
      <label>Date Issued:</label>
<input type="date" style="width:25%; border:none; border-bottom:1px solid #000;">
   <br></br>

      <label>PTR No.:</label>
      <input type="text" style="width:20%; border:none; border-bottom:1px solid #000;">
      <label>Place Issued:</label>
      <input type="text" style="width:25%; border:none; border-bottom:1px solid #000;">
      <label>Date Issued:</label>
<input type="date" style="width:25%; border:none; border-bottom:1px solid #000;">

      <label>TIN:</label>
      <input type="text" style="width:60%; border:none; border-bottom:1px solid #000;">
    </td>
  </tr>

  <tr>
    <!-- BOX 5 -->
    <td style="width:50%; vertical-align:top; border:1px solid #000; padding:3px;">
      <b>BOX 5</b><br>
      <b>BUILDING OWNER</b>
      <br><br>

      <div style="text-align:center; margin-bottom:5px;">
        <input type="text" style="border:none; border-bottom:1px solid #000; width:80%; text-align:center;"><br>
        (Signature Over Printed Name)
      </div>

      <label>Date:</label>
<input type="date" style="width:25%; border:none; border-bottom:1px solid #000;">
     <br></br>
      <label>Address:</label>
      <input type="text" style="width:100%; border:none; border-bottom:1px solid #000;"><br>

      <label>C.T.C. No.:</label>
      <input type="text" style="width:20%; border:none; border-bottom:1px solid #000;">
      <label>Date Issued:</label>
      <input type="text" style="width:20%; border:none; border-bottom:1px solid #000;">
      <label>Place Issued:</label>
      <input type="text" style="width:25%; border:none; border-bottom:1px solid #000;">
    </td>

    <!-- BOX 6 -->
    <td style="width:50%; vertical-align:top; border:1px solid #000; padding:3px;">
      <b>BOX 6</b><br>
      <b>WITH MY CONSENT: LOT OWNER</b>
      <br><br>

      <div style="text-align:center; margin-bottom:5px;">
        <input type="text" style="border:none; border-bottom:1px solid #000; width:80%; text-align:center;"><br>
        (Signature Over Printed Name)
      </div>

      <label>Date:</label>
<input type="date" style="width:25%; border:none; border-bottom:1px solid #000;">
     <br></br>
      <label>Address:</label>
      <input type="text" style="width:100%; border:none; border-bottom:1px solid #000;"><br>

      <label>C.T.C. No.:</label>
      <input type="text" style="width:20%; border:none; border-bottom:1px solid #000;">
      <label>Date Issued:</label>
      <input type="text" style="width:20%; border:none; border-bottom:1px solid #000;">
      <label>Place Issued:</label>
      <input type="text" style="width:25%; border:none; border-bottom:1px solid #000;">
    </td>
  </tr>
</table>


  <!-- BOX 7 AND BOX 8 SECTION -->
<table style="width:100%; border-collapse:collapse; font-size:10px; margin-top:10px;">
  <!-- BOX 7 HEADER -->
  <tr>
    <td colspan="2" style="border:1px solid #000; padding:3px;">
      <b>TO BE ACCOMPLISHED BY THE PROCESSING AND EVALUATION DIVISION</b><br>
      <b>BOX 7</b>
    </td>
  </tr>

  <!-- RECEIVED BY AND DATE -->
  <tr>
    <td style="border:1px solid #000; width:70%; padding:3px;">
      <b>RECEIVED BY:</b>
      <input type="text" style="width:85%; border:none; border-bottom:1px solid #000;">
    </td>
    <td style="border:1px solid #000; width:30%; padding:3px;">
      <b>DATE:</b>
      <input type="date" style="width:70%; border:none; border-bottom:1px solid #000;">
    </td>
  </tr>

  <!-- FIVE SETS OF ARCHITECTURAL DOCUMENTS -->
  <tr>
    <td colspan="2" style="border:1px solid #000; padding:5px;">
      <b>FIVE (5) SETS OF ARCHITECTURAL DOCUMENTS</b><br><br>
      <table style="width:100%; font-size:10px;">
        <tr>
          <!-- LEFT COLUMN -->
          <td style="vertical-align:top; width:50%;">
            <label><input type="checkbox"> 1. VICINITY MAP / LOCATION PLAN WITHIN A TWO-KILOMETER RADIUS</label><br>
            <label><input type="checkbox"> 2. SITE DEVELOPMENT PLAN</label><br>
            <label><input type="checkbox"> 3. PERSPECTIVE</label><br>
            <label><input type="checkbox"> 4. FLOOR PLANS</label><br>
            <label><input type="checkbox"> 5. ELEVATIONS, AT LEAST FOUR (4)</label><br>
            <label><input type="checkbox"> 6. SECTIONS, AT LEAST TWO (2)</label><br>
            <label><input type="checkbox"> 7. CEILING PLANS SHOWING LIGHTING FIXTURES AND DIFFUSERS</label><br>
          </td>

          <!-- RIGHT COLUMN -->
          <td style="vertical-align:top; width:50%;">
            <label><input type="checkbox"> 8. DETAILS OF RAMPS, PARKING FOR THE DISABLED, STAIRS, FIRE ESCAPES, CABINETS AND PARTITIONS</label><br>
            <label><input type="checkbox"> 9. SCHEDULE OF DOORS AND WINDOWS</label><br>
            <label><input type="checkbox"> 10. SCHEDULE OF FINISHES FOR FLOORS, CEILINGS AND WALLS</label><br>
            <label><input type="checkbox"> 11. ARCHITECTURAL INTERIOR</label><br>
            <label><input type="checkbox"> 12. SPECIFICATIONS</label><br>
            <label><input type="checkbox"> 13. COST ESTIMATE</label><br>
            <label><input type="checkbox"> 14. OTHERS (Specify)
              <input type="text" style="width:50%; border:none; border-bottom:1px solid #000;">
            </label>
          </td>
        </tr>
      </table>
    </td>
  </tr>

  <!-- BOX 8 -->
  <tr>
    <td colspan="2" style="border:1px solid #000; padding:5px;">
      <b>BOX 8</b><br>
      <b>PROGRESS FLOW</b><br><br>

      <table style="width:100%; border-collapse:collapse; font-size:10px;">
        <tr>
          <th style="border:1px solid #000; width:40%; text-align:left; padding:3px;">&nbsp;</th>
          <th colspan="2" style="border:1px solid #000; text-align:center;">IN</th>
          <th colspan="2" style="border:1px solid #000; text-align:center;">OUT</th>
          <th style="border:1px solid #000; text-align:center;">PROCESSED BY</th>
        </tr>
        <tr>
          <th style="border:1px solid #000;"></th>
          <th style="border:1px solid #000; text-align:center;">DATE</th>
          <th style="border:1px solid #000; text-align:center;">TIME</th>
          <th style="border:1px solid #000; text-align:center;">DATE</th>
          <th style="border:1px solid #000; text-align:center;">TIME</th>
          <th style="border:1px solid #000;"></th>
        </tr>

        <!-- Architectural Drawings -->
        <tr>
          <td style="border:1px solid #000; padding:3px;">ARCHITECTURAL DRAWINGS</td>
          <td style="border:1px solid #000;"><input type="date" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="time" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="date" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="time" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="text" style="width:100%; border:none;"></td>
        </tr>

        <!-- Specifications -->
        <tr>
          <td style="border:1px solid #000; padding:3px;">SPECIFICATIONS</td>
          <td style="border:1px solid #000;"><input type="date" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="time" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="date" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="time" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="text" style="width:100%; border:none;"></td>
        </tr>

        <!-- Others -->
        <tr>
          <td style="border:1px solid #000; padding:3px;">OTHERS (Specify)
            <input type="text" style="width:80%; border:none; border-bottom:1px solid #000;">
          </td>
          <td style="border:1px solid #000;"><input type="date" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="time" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="date" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="time" style="width:100%; border:none;"></td>
          <td style="border:1px solid #000;"><input type="text" style="width:100%; border:none;"></td>
        </tr>
      </table>
    </td>
  </tr>
</table>



<!-- BOX 9 SECTION -->
<table style="width:100%; border-collapse:collapse; font-size:10px; margin-top:10px;">
  <tr>
    <td colspan="2" style="border:1px solid #000; padding:5px;">
      <b>BOX 9</b><br>
      <b>ACTION TAKEN:</b><br><br>

      <b>PERMIT IS HEREBY ISSUED SUBJECT TO THE FOLLOWING:</b><br><br>

      <ol style="margin-left:15px; padding-left:10px;">
        <li>
          That under Article 1723 of the Civil Code of the Philippines, the architect (and engineer) who drew up the plans and specifications for the building/structure is responsible for damages if within fifteen (15) years from the completion of the building/structure, the same should collapse due to defect in the plans or specifications or defects in the ground. The engineer or architect who supervises the construction shall be solidarily liable with the contractor should the edifice collapse due to defect in the construction or the use of inferior materials.
        </li>
        <li>
          That the proposed architectural works shall be in accordance with the architectural plans filed with this Office and in conformity with the latest Architectural Code of the Philippines, the National Building Code and its IRR.
        </li>
        <li>
          That prior to any construction activity, a duly accomplished prescribed
          <b>“Notice of Construction”</b> shall be submitted to the Office of the Building Official.
        </li>
        <li>
          That upon completion of the construction, the licensed full-time inspector and supervisor/in-charge of construction works shall submit the entry to the logbook duly signed and sealed to the building official including as-built plans and other documents, and shall also accomplish the Certificate of Completion stating that the architectural works conform to the provision of the Architectural Code, the National Building Code and its IRR.
        </li>
        <li>
          That this permit is null and void unless accompanied by the building permit.
        </li>
      </ol>

      <br>
      <b>PERMIT ISSUED BY:</b><br><br>

      <div style="text-align:center; font-weight:bold; margin-top:25px;">
        <input type="text" placeholder="Building Official Name" 
               style="width:70%; border:none; border-bottom:1px solid #000; text-align:center;">
        <br>
        BUILDING OFFICIAL<br>
        <span style="font-weight:normal;">(Signature Over Printed Name)</span>
      </div>
      <br>
      <div style="text-align:center;">
        Date: <input type="date" style="width:30%; border:none; border-bottom:1px solid #000;">
      </div>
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
