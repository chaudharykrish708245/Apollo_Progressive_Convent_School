<?php
$conn = new mysqli("localhost", "root", "", "school_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student = $_POST['student'];
    $father = $_POST['father'];
    $mother = $_POST['mother'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $school = $_POST['school'];
    $class = $_POST['class'];

    $sql = "INSERT INTO admissions 
    (student_name, father_name, mother_name, contact, address, current_school, class)
    VALUES 
    ('$student','$father','$mother','$contact','$address','$school','$class')";

    if ($conn->query($sql) === TRUE) {
        $msg = "Application submitted successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admission Form</title>
<link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- NAVBAR -->
<nav class="navbar">

    <!-- LOGO -->
    <div class="logo">
        <img src="images/logo.png" alt="">
    </div>

    <!-- CENTER MENU -->
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>

        <li class="dropdown">
            <a href="about.php">About▾</a>
            <ul class="dropdown-menu">
                <li><a href="chairman.php">Chairman</a></li>
                <li><a href="director.php">Director</a></li>
                <li><a href="principal.php">Principal</a></li>
                <li><a href="viceprincipal.php">Vice Principal</a></li>
                <li><a href="staff.php">Staff</a></li>
                <li><a href="mission.php">Our Mission</a></li>
            </ul>
        </li>

    <li class="dropdown">
    <a href="gallery.php">Gallery ▾</a>

    <ul class="dropdown-menu">
        <!-- SUB DROPDOWN -->
        <li class="sub-dropdown">
            <ul class="sub-menu">
                <li><a href="annual.php">Annual Day</a></li>
                <li><a href="sports.php">Sports Day</a></li>
                <li><a href="event.php">Events</a></li>
                <li><a href="pride.php">Our Pride</a></li>
            </ul>
        </li>
    </ul>
</li>
        <li><a href="facilities.php">Facilities</a></li>
        <li><a href="stars.php">Our Stars</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li class="dropdown">
    <a href="certificate.php">Certificates ▾</a>

    <ul class="dropdown-menu">
        <!-- SUB DROPDOWN -->
        <li class="sub-dropdown">
            <ul class="sub-menu">
                <li><a href="pdf/Registration.pdf">Registration Of Society</a></li>
                <li><a href="pdf/Recognition.pdf">Recognition Certificate</a></li>                
                <li><a href="images/affiliation.jpg">Affiliation Certificate</a></li>                
                <li><a href="pdf/Fire.pdf">Fire Safety Certificate</a></li>
                <li><a href="pdf/Building.pdf">Building Safety Certificate</a></li>
                <li><a href="pdf/Water_health.pdf">Water , Health , and Sanitation Certificates</a></li>
                <li><a href="pdf/NOC.pdf">NOC Certificate</a></li>
                <li><a href="pdf/Management.pdf">Management Committee Members</a></li>
                <li><a href="pdf/PTA.pdf">PTA Members</a></li>
                <li><a href="pdf/Self-Certification.pdf">Self Certification Proforma</a></li>
                <li><a href="pdf/Land.pdf">Land Ownership Certificate</a></li>
                <li><a href="pdf/Change-of-land.pdf">Change of Land use Certificate</a></li>
                <li><a href="pdf/DEO.pdf">Format of Certificate issued by DEO</a></li>
                <li><a href="images/infrastructure.png">Infrastructure Details</a></li>
            </ul>
        </li>
    </ul>
</li>
    </ul>

    <!-- RIGHT BUTTONS -->
    <div class="nav-buttons">
        <a href="career.php" class="btn career">Career</a>
        <a href="admission.php" class="btn admission">Admission</a>
    </div>

    <!-- MOBILE MENU -->
    <div class="menu-toggle">☰
        <div><ul class="nav-links">
        <li><a href="index.php">Home</a></li>

        <li class="dropdown">
            <a href="about.php">About▾</a>
            <ul class="dropdown-menu">
                <li><a href="chairman.php">Chairman</a></li>
                <li><a href="director.php">Director</a></li>
                <li><a href="principal.php">Principal</a></li>
                <li><a href="viceprincipal.php">Vice Principal</a></li>
                <li><a href="staff.php">Staff</a></li>
                <li><a href="mission.php">Our Mission</a></li>
            </ul>
        </li>

    <li class="dropdown">
    <a href="gallery.php">Gallery ▾</a>

    <ul class="dropdown-menu">
        <!-- SUB DROPDOWN -->
        <li class="sub-dropdown">
            <ul class="sub-menu">
                <li><a href="annual.php">Annual Day</a></li>
                <li><a href="sports.php">Sports Day</a></li>
                <li><a href="event.php">Events</a></li>
                <li><a href="competition">Competition</a></li>
                <li><a href="pride.php">Our Pride</a></li>
            </ul>
        </li>
    </ul>
</li>
<li><a href="facilities.php">Facilities</a></li>
<li><a href="admission.php">admission</a></li>
        <li><a href="stars.php">Our Stars</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="career.php">career</a></li>
    </ul></div>
    </div>

</nav>



<div class="admission-container">

    <div class="admission-box">
        <h2>School Admission Form</h2>

        <?php if($msg != "") { ?>
            <p class="success"><?php echo $msg; ?></p>
        <?php } ?>

        <form method="POST">

            <div class="input-group">
                <input type="text" name="student" required>
                <label>Student Name</label>
            </div>

            <div class="input-group">
                <input type="text" name="father" required>
                <label>Father's Name</label>
            </div>

            <div class="input-group">
                <input type="text" name="mother" required>
                <label>Mother's Name</label>
            </div>

            <div class="input-group">
                <input type="text" name="contact" required>
                <label>Contact Number</label>
            </div>

            <div class="input-group">
                <input type="text" name="address" required>
                <label>Address</label>
            </div>

            <div class="input-group">
                <input type="text" name="school" required>
                <label>Current School Name</label>
            </div>

            <div class="input-group">
                <select name="class" required>
                    <option value="" disabled selected>Select Class</option>
                    <option>1st</option>
                    <option>2nd</option>
                    <option>3rd</option>
                    <option>4th</option>
                    <option>5th</option>
                    <option>6th</option>
                    <option>7th</option>
                    <option>8th</option>
                    <option>9th</option>
                    <option>10th</option>
                    <option>11th</option>
                    <option>12th</option>
                </select>
            </div>

            <button type="submit" class="submit-btn">Apply for Admission</button>

        </form>
    </div>

</div>

<!-- FOOTER -->
<footer class="footer">

    <div class="footer-container">

      <!-- LEFT: SCHOOL INFO -->
        <div class="footer-section">
            <img src="images/logo.png" alt="School Logo">
            <p>Affilated to CBSE </p>
            <p>Affiliation No. - 532193 </p>
            <p>Runija , Palwal - Haryana </p>
            
            <div class="contact">
              <p>📞 +91 8307812581</p>
                <p>📞 +91 9350202261</p>
              </div>
            </div>

        <!-- CENTER: QUICK LINKS -->
        <div class="footer-section">
          <h2>Quick Links</h2>
          <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="contact.php">Contact Us</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="certificate.php">Certificates</a></li>
                <li><a href="career.php">Careers</a></li>
                <li><a href="contact.php">Contact Us</a></li>
            </ul>
        </div>

        <!-- RIGHT: BRANCHES -->
        <div class="footer-section">
            <h2>Our Branches</h2>

            <div class="branch">
              <p>Apollo Progressive Convent School - Adarsh Colony , Palwal</p>
              <p>Apollo Play School - Adarsh Colony , Palwal</p>
              <p></p>
            </div>
            
            <div class="branch">
                <p>📞 +91-8307812581</p>
                <p></p>
            </div>
            
        </div>

    </div>
    
    <!-- COPYRIGHT -->
    <div class="footer-bottom">
      <p>Copyright © Apollo Progressive Convent School - Runija, Palwal | Design by - Chaudhary Krish</p>
    </div>
    
</footer>

</body>
</html>

